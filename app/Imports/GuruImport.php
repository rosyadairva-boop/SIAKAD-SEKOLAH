<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;

class GuruImport implements ToCollection
{
    public int $importedCount = 0;

    public function collection(Collection $rows): void
    {
        $dataGuru = [];
        $nipTerpakai = [];
        $emailTerpakai = [];
        $errors = [];

        // Lewati baris pertama karena merupakan header.
        foreach ($rows->values() as $index => $row) {

            if ((int) $index === 0) {
                continue;
            }

            $row = $row->toArray();

            // Lewati baris kosong.
            if (empty(array_filter($row, fn ($value) =>
                $value !== null && trim((string) $value) !== ''
            ))) {
                continue;
            }

            $data = [
                'nama' => trim((string) ($row[0] ?? '')),
                'nip' => trim((string) ($row[1] ?? '')),
                'email' => strtolower(trim((string) ($row[2] ?? ''))),
                'password' => (string) ($row[3] ?? ''),
            ];

            // Validasi format tanpa query database.
            $validator = Validator::make($data, [
                'nama' => ['required', 'string', 'max:255'],
                'nip' => ['required', 'string', 'max:50'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:6'],
            ], [
                'nama.required' => 'Nama guru wajib diisi.',
                'nip.required' => 'NIP wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 6 karakter.',
            ]);

            if ($validator->fails()) {
                $errors[] = 'Baris Excel ' . ($index + 1) . ': '
                    . implode(' ', $validator->errors()->all());

                continue;
            }

            // Periksa duplikasi dalam file.
            $nipKey = $data['nip'];
            $emailKey = $data['email'];

            if (isset($nipTerpakai[$nipKey])) {
                $errors[] = 'Baris Excel ' . ($index + 1)
                    . ': NIP duplikat dalam file.';
                continue;
            }

            if (isset($emailTerpakai[$emailKey])) {
                $errors[] = 'Baris Excel ' . ($index + 1)
                    . ': Email duplikat dalam file.';
                continue;
            }

            $nipTerpakai[$nipKey] = true;
            $emailTerpakai[$emailKey] = true;

            $dataGuru[] = $data;
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages([
                'file' => implode(' ', $errors),
            ]);
        }

        if (empty($dataGuru)) {
            throw ValidationException::withMessages([
                'file' => 'Tidak ditemukan data guru yang dapat diimport.',
            ]);
        }

        // Siapkan daftar NIP dan email.
        $nips = array_column($dataGuru, 'nip');
        $emails = array_column($dataGuru, 'email');

        // Periksa data yang sudah ada dengan query berkelompok.
        $nipDatabase = DB::table('teachers')
            ->whereIn('nip', $nips)
            ->pluck('nip')
            ->map(fn ($nip) => (string) $nip)
            ->all();

        $emailDatabase = DB::table('users')
            ->whereIn('email', $emails)
            ->pluck('email')
            ->map(fn ($email) => strtolower($email))
            ->all();

        $errors = [];

        foreach ($dataGuru as $data) {

            if (in_array($data['nip'], $nipDatabase, true)) {
                $errors[] = 'NIP ' . $data['nip'] . ' sudah terdaftar.';
            }

            if (in_array($data['email'], $emailDatabase, true)) {
                $errors[] = 'Email ' . $data['email'] . ' sudah terdaftar.';
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages([
                'file' => implode(' ', $errors),
            ]);
        }

        // Siapkan data akun pengguna.
        $now = now();
        $userRows = [];

        foreach ($dataGuru as $data) {
            $userRows[] = [
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'guru',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Simpan akun dan profil guru dalam satu transaksi.
        DB::transaction(function () use (
            $userRows,
            $dataGuru,
            $emails,
            $now
        ) {

            // Insert semua akun sekaligus.
            DB::table('users')->insert($userRows);

            // Ambil ID akun berdasarkan email.
            $users = DB::table('users')
                ->whereIn('email', $emails)
                ->get(['id', 'email']);

            $userIds = [];

            foreach ($users as $user) {
                $userIds[strtolower($user->email)] = $user->id;
            }

            // Siapkan seluruh profil guru.
            $teacherRows = [];

            foreach ($dataGuru as $data) {

                $teacherRows[] = [
                    'user_id' => $userIds[$data['email']],
                    'nip' => $data['nip'],
                    'name' => $data['nama'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Insert semua profil guru sekaligus.
            DB::table('teachers')->insert($teacherRows);
        });

        $this->importedCount = count($dataGuru);
    }
}