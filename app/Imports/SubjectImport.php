<?php

namespace App\Imports;

use App\Models\Subject;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SubjectImport implements ToCollection, WithHeadingRow
{
    protected string $grade;

    public function __construct(string $grade)
    {
        $this->grade = strtoupper($grade);
    }

    public function collection(Collection $collection): void
    {
        $subjects = [];
        $errors = [];
        $usedCodes = [];

        foreach ($collection as $index => $row) {
            $row = $row->toArray();
            $rowNumber = $index + 2;

            // Lewati baris yang benar-benar kosong.
            if (count(array_filter(
                $row,
                fn ($value) => $value !== null && $value !== ''
            )) === 0) {
                continue;
            }

            $code = strtoupper(trim((string) ($row['kode'] ?? '')));
            $name = trim((string) ($row['nama_mata_pelajaran'] ?? ''));
            $description = trim((string) ($row['deskripsi'] ?? ''));

            $data = [
                'code' => $code,
                'name' => $name,
                'description' => $description !== '' ? $description : null,
            ];

            $validator = Validator::make($data, [
                'code' => ['required', 'string', 'max:20'],
                'name' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string', 'max:1000'],
            ], [
                'code.required' => 'Kode mata pelajaran wajib diisi.',
                'name.required' => 'Nama mata pelajaran wajib diisi.',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $errors[] = "Baris {$rowNumber}: {$message}";
                }

                continue;
            }

            // Cegah kode yang sama muncul dua kali dalam file.
            if (isset($usedCodes[$code])) {
                $errors[] = "Baris {$rowNumber}: Kode {$code} muncul lebih dari sekali dalam file.";
                continue;
            }

            $usedCodes[$code] = true;

            // Cegah kode yang sudah terdaftar pada tingkatan yang sama.
            if (Subject::where('code', $code)
                ->where('grade', $this->grade)
                ->exists()) {
                $errors[] = "Baris {$rowNumber}: Kode {$code} sudah terdaftar pada kelas {$this->grade}.";
                continue;
            }

            $subjects[] = [
                'code' => $code,
                'name' => $name,
                'grade' => $this->grade,
                'description' => $description !== '' ? $description : null,
            ];
        }

        // Jika ada kesalahan, batalkan seluruh proses import.
        if (!empty($errors)) {
            throw ValidationException::withMessages([
                'file' => $errors,
            ]);
        }

        if (empty($subjects)) {
            throw ValidationException::withMessages([
                'file' => ['Tidak ada data mata pelajaran yang dapat diimpor.'],
            ]);
        }

        DB::transaction(function () use ($subjects) {
            foreach ($subjects as $subject) {
                Subject::create($subject);
            }
        });
    }
}