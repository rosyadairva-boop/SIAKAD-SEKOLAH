<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;

class GuruImport implements ToCollection
{
    public function collection(Collection $rows): void
    {
        DB::transaction(function () use ($rows) {

            $nipTerpakai = [];
            $emailTerpakai = [];

            foreach ($rows as $index => $row) {

                // Lewati baris pertama karena merupakan header.
                if ($index === 0) {
                    continue;
                }

                $row = $row->toArray();

                // Lewati baris yang seluruh kolomnya kosong.
                if (empty(array_filter($row, fn ($value) =>
                    $value !== null && trim((string) $value) !== ''
                ))) {
                    continue;
                }

                // Membaca data berdasarkan urutan kolom template.
                $data = [
                    'nama' => trim((string) ($row[0] ?? '')),
                    'nip' => trim((string) ($row[1] ?? '')),
                    'email' => trim((string) ($row[2] ?? '')),
                    'password' => (string) ($row[3] ?? ''),
                ];

                $validator = Validator::make($data, [
                    'nama' => ['required', 'string', 'max:255'],
                    'nip' => [
                        'required',
                        'string',
                        'max:50',
                        Rule::unique('teachers', 'nip'),
                    ],
                    'email' => [
                        'required',
                        'email',
                        'max:255',
                        Rule::unique('users', 'email'),
                    ],
                    'password' => ['required', 'string', 'min:6'],
                ], [
                    'nama.required' => 'Nama guru wajib diisi.',
                    'nip.required' => 'NIP wajib diisi.',
                    'nip.unique' => 'NIP sudah terdaftar.',
                    'email.required' => 'Email wajib diisi.',
                    'email.email' => 'Format email tidak valid.',
                    'email.unique' => 'Email sudah terdaftar.',
                    'password.required' => 'Password wajib diisi.',
                    'password.min' => 'Password minimal 6 karakter.',
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file' => 'Baris Excel ' . ($index + 1) . ': '
                            . implode(' ', $validator->errors()->all()),
                    ]);
                }

                // Cek duplikasi antarbaris dalam file yang sama.
                $nipKey = $data['nip'];
                $emailKey = strtolower($data['email']);

                if (isset($nipTerpakai[$nipKey])) {
                    throw ValidationException::withMessages([
                        'file' => 'Baris Excel ' . ($index + 1)
                            . ': NIP duplikat dalam file.',
                    ]);
                }

                if (isset($emailTerpakai[$emailKey])) {
                    throw ValidationException::withMessages([
                        'file' => 'Baris Excel ' . ($index + 1)
                            . ': Email duplikat dalam file.',
                    ]);
                }

                $nipTerpakai[$nipKey] = true;
                $emailTerpakai[$emailKey] = true;

                // Membuat akun pengguna.
                $user = User::create([
                    'name' => $data['nama'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role' => 'guru',
                ]);

                // Membuat profil guru.
                Teacher::create([
                    'user_id' => $user->id,
                    'nip' => $data['nip'],
                    'name' => $data['nama'],
                ]);
            }
        });
    }
}