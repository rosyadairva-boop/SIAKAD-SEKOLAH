<?php

namespace App\Imports;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ScheduleImport implements ToCollection, WithHeadingRow
{
    protected SchoolClass $schoolClass;

    public function __construct(SchoolClass $schoolClass)
    {
        $this->schoolClass = $schoolClass;
    }

    public function collection(Collection $rows): void
    {
        $errors = [];
        $importedRows = 0;

        DB::transaction(function () use ($rows, &$errors, &$importedRows) {
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;

                $mataPelajaran = trim((string) ($row['mata_pelajaran'] ?? ''));
                $namaGuru = trim((string) ($row['guru'] ?? ''));
                $hari = ucfirst(strtolower(trim((string) ($row['hari'] ?? ''))));
                $waktu = trim((string) ($row['waktu'] ?? ''));
                $ruangan = trim((string) ($row['ruangan'] ?? ''));

                if (
                    $mataPelajaran === '' &&
                    $namaGuru === '' &&
                    $hari === '' &&
                    $waktu === '' &&
                    $ruangan === ''
                ) {
                    continue;
                }

                $validator = Validator::make([
                    'mata_pelajaran' => $mataPelajaran,
                    'guru' => $namaGuru,
                    'hari' => $hari,
                    'waktu' => $waktu,
                ], [
                    'mata_pelajaran' => ['required', 'string'],
                    'guru' => ['required', 'string'],
                    'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
                    'waktu' => ['required', 'regex:/^\d{1,2}:\d{2}\s*[-–—]\s*\d{1,2}:\d{2}$/u'],
                ]);

                if ($validator->fails()) {
                    $errors[] = "Baris {$rowNumber}: " . implode(', ', $validator->errors()->all());
                    continue;
                }

                [$startTime, $endTime] = preg_split('/\s*[-–—]\s*/u', $waktu);

                [$startHour, $startMinute] = array_map('intval', explode(':', $startTime));
                [$endHour, $endMinute] = array_map('intval', explode(':', $endTime));

                if (
                    $startHour > 23 || $endHour > 23 ||
                    $startMinute > 59 || $endMinute > 59
                ) {
                    $errors[] = "Baris {$rowNumber}: Format jam tidak valid.";
                    continue;
                }

                $startTime = sprintf('%02d:%02d', $startHour, $startMinute);
                $endTime = sprintf('%02d:%02d', $endHour, $endMinute);

                if ($startTime >= $endTime) {
                    $errors[] = "Baris {$rowNumber}: Waktu selesai harus setelah waktu mulai.";
                    continue;
                }

                $subject = Subject::where('name', $mataPelajaran)
                    ->where('grade', $this->schoolClass->grade)
                    ->first();

                if (!$subject) {
                    $errors[] = "Baris {$rowNumber}: Mata pelajaran {$mataPelajaran} tidak ditemukan untuk tingkat {$this->schoolClass->grade}.";
                    continue;
                }

                $teacher = Teacher::where('name', $namaGuru)->first();

                if (!$teacher) {
                    $errors[] = "Baris {$rowNumber}: Guru {$namaGuru} tidak ditemukan.";
                    continue;
                }

                $bentrok = Schedule::where('day', $hari)
                    ->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime)
                    ->where(function ($query) use ($teacher) {
                        $query->where('class_id', $this->schoolClass->id)
                            ->orWhere('teacher_id', $teacher->id);
                    })
                    ->exists();

                if ($bentrok) {
                    $errors[] = "Baris {$rowNumber}: Jadwal kelas atau guru bentrok pada hari {$hari}, pukul {$waktu}.";
                    continue;
                }

                Schedule::create([
                    'class_id' => $this->schoolClass->id,
                    'subject_id' => $subject->id,
                    'teacher_id' => $teacher->id,
                    'day' => $hari,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'room' => $ruangan ?: null,
                ]);

                $importedRows++;
            }

            if (empty($rows)) {
                $errors[] = 'File Excel tidak memiliki data jadwal.';
            }

            if ($importedRows === 0 && empty($errors)) {
                $errors[] = 'Tidak ada data jadwal yang dapat diimpor.';
            }

            if (!empty($errors)) {
                throw ValidationException::withMessages([
                    'file' => $errors,
                ]);
            }
        });
    }
}