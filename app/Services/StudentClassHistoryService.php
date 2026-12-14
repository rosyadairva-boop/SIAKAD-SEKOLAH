<?php

namespace App\Services;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentClassHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentClassHistoryService
{
    /**
     * Membuat riwayat kelas awal siswa.
     * Tanggal akademik ditentukan oleh Admin.
     */
    public function createInitialHistory(Student $student): void
    {
        DB::transaction(function () use ($student) {
            $student = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $class = SchoolClass::whereKey($student->class_id)
                ->firstOrFail();

            $existing = StudentClassHistory::where('student_id', $student->id)
                ->where('class_id', $class->id)
                ->where('academic_year', $class->academic_year)
                ->first();

            if ($existing) {
                return;
            }

            $activeHistory = StudentClassHistory::where('student_id', $student->id)
                ->where('status', 'berlangsung')
                ->lockForUpdate()
                ->first();

            if ($activeHistory) {
                throw ValidationException::withMessages([
                    'class_id' => 'Siswa sudah memiliki riwayat kelas yang sedang berlangsung.',
                ]);
            }

            $historyStatus = match ($student->status) {
                'berhenti' => 'berhenti',
                'alumni' => 'selesai',
                default => 'berlangsung',
            };

            StudentClassHistory::create([
                'student_id' => $student->id,
                'class_id' => $class->id,
                'grade_level' => strtoupper(trim($class->grade)),
                'academic_year' => $class->academic_year,
                'status' => $historyStatus,
                'started_at' => null,
                'ended_at' => null,
            ]);
        });
    }

    /**
     * Memindahkan siswa aktif ke kelas lain.
     * Tanggal riwayat ditentukan oleh Admin.
     */
    public function moveStudent(
        Student $student,
        SchoolClass $destination
    ): void {
        DB::transaction(function () use ($student, $destination) {
            $student = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $destination = SchoolClass::whereKey($destination->id)
                ->firstOrFail();

            if ($student->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'class_id' => 'Hanya siswa aktif yang dapat dipindahkan kelas.',
                ]);
            }

            if ((int) $student->class_id === (int) $destination->id) {
                return;
            }

            $source = SchoolClass::whereKey($student->class_id)
                ->firstOrFail();

            $currentHistory = StudentClassHistory::where('student_id', $student->id)
                ->where('class_id', $source->id)
                ->where('academic_year', $source->academic_year)
                ->where('status', 'berlangsung')
                ->lockForUpdate()
                ->first();

            if (!$currentHistory) {
                throw ValidationException::withMessages([
                    'class_id' => 'Riwayat kelas asal tidak ditemukan. Periksa riwayat siswa terlebih dahulu.',
                ]);
            }

            $destinationHistoryExists = StudentClassHistory::where('student_id', $student->id)
                ->where('class_id', $destination->id)
                ->where('academic_year', $destination->academic_year)
                ->exists();

            if ($destinationHistoryExists) {
                throw ValidationException::withMessages([
                    'class_id' => 'Riwayat siswa pada kelas tujuan sudah tersedia.',
                ]);
            }

            // Hanya status yang diubah.
            // ended_at akan diisi oleh Admin.
            $currentHistory->update([
                'status' => 'selesai',
            ]);

            StudentClassHistory::create([
                'student_id' => $student->id,
                'class_id' => $destination->id,
                'grade_level' => strtoupper(trim($destination->grade)),
                'academic_year' => $destination->academic_year,
                'status' => 'berlangsung',
                'started_at' => null,
                'ended_at' => null,
            ]);

            $student->update([
                'class_id' => $destination->id,
            ]);
        });
    }

    /**
     * Mengaktifkan kembali siswa yang sebelumnya berhenti.
     * Riwayat kelas lama tetap dipertahankan.
     */
    public function reactivateStudent(
        Student $student,
        SchoolClass $destination
    ): void {
        DB::transaction(function () use ($student, $destination) {
            $student = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            $destination = SchoolClass::whereKey($destination->id)
                ->firstOrFail();

            if ($student->status !== 'berhenti') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya siswa berstatus berhenti yang dapat diaktifkan kembali melalui proses ini.',
                ]);
            }

            $activeHistory = StudentClassHistory::where(
                'student_id',
                $student->id
            )
                ->where('status', 'berlangsung')
                ->lockForUpdate()
                ->exists();

            if ($activeHistory) {
                throw ValidationException::withMessages([
                    'class_id' => 'Siswa masih memiliki riwayat kelas yang berlangsung.',
                ]);
            }

            $existingHistory = StudentClassHistory::where(
                'student_id',
                $student->id
            )
                ->where('class_id', $destination->id)
                ->where('academic_year', $destination->academic_year)
                ->exists();

            if ($existingHistory) {
                throw ValidationException::withMessages([
                    'class_id' => 'Riwayat siswa pada kelas dan tahun ajaran tujuan sudah tersedia.',
                ]);
            }

            StudentClassHistory::create([
                'student_id' => $student->id,
                'class_id' => $destination->id,
                'grade_level' => strtoupper(trim($destination->grade)),
                'academic_year' => $destination->academic_year,
                'status' => 'berlangsung',
                'started_at' => null,
                'ended_at' => null,
            ]);

            $student->update([
                'class_id' => $destination->id,
                'status' => 'aktif',
            ]);
        });
    }

    /**
     * Menyinkronkan status siswa dengan riwayat kelas.
     * Tanggal selesai ditentukan oleh Admin.
     */
    public function synchronizeStatus(
        Student $student,
        string $newStatus
    ): void {
        DB::transaction(function () use ($student, $newStatus) {
            $student = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($student->status === $newStatus) {
                return;
            }

            if ($student->status !== 'aktif' && $newStatus === 'aktif') {
                throw ValidationException::withMessages([
                    'status' => 'Siswa yang sudah berhenti atau alumni memerlukan proses pendaftaran kembali.',
                ]);
            }

            if ($student->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'status' => 'Status siswa yang sudah tidak aktif tidak dapat diubah melalui form edit.',
                ]);
            }

            $class = SchoolClass::findOrFail($student->class_id);

            $history = StudentClassHistory::where('student_id', $student->id)
                ->where('class_id', $class->id)
                ->where('academic_year', $class->academic_year)
                ->where('status', 'berlangsung')
                ->lockForUpdate()
                ->first();

            if (!$history) {
                throw ValidationException::withMessages([
                    'status' => 'Riwayat kelas aktif tidak ditemukan. Periksa riwayat siswa terlebih dahulu.',
                ]);
            }

            $history->update([
                'status' => $newStatus === 'berhenti'
                    ? 'berhenti'
                    : 'selesai',
            ]);
        });
    }

    /**
     * Membuat riwayat kelas awal beberapa siswa sekaligus.
     * Digunakan khusus untuk mempercepat proses import.
     */
    public function createInitialHistories(array $students): void
    {
        if (empty($students)) {
            return;
        }

        $studentIds = collect($students)
            ->pluck('id')
            ->filter()
            ->unique()
            ->values();

        if ($studentIds->isEmpty()) {
            return;
        }

        $classIds = collect($students)
            ->pluck('class_id')
            ->unique();

        if ($classIds->count() !== 1) {
            throw new \InvalidArgumentException(
                'Semua siswa harus berada pada kelas yang sama.'
            );
        }

        $class = SchoolClass::findOrFail($classIds->first());

        $existingIds = StudentClassHistory::whereIn(
            'student_id',
            $studentIds
        )
            ->where('class_id', $class->id)
            ->where('academic_year', $class->academic_year)
            ->pluck('student_id')
            ->all();

        $activeIds = StudentClassHistory::whereIn(
            'student_id',
            $studentIds
        )
            ->where('status', 'berlangsung')
            ->pluck('student_id')
            ->all();

        $rows = [];
        $timestamp = now();

        foreach ($students as $student) {
            if (
                in_array($student->id, $existingIds) ||
                in_array($student->id, $activeIds)
            ) {
                continue;
            }

            $historyStatus = match ($student->status) {
                'berhenti' => 'berhenti',
                'alumni' => 'selesai',
                default => 'berlangsung',
            };

            $rows[] = [
                'student_id' => $student->id,
                'class_id' => $class->id,
                'grade_level' => strtoupper(trim($class->grade)),
                'academic_year' => $class->academic_year,
                'status' => $historyStatus,
                'started_at' => null,
                'ended_at' => null,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        if (!empty($rows)) {
            StudentClassHistory::insert($rows);
        }
    }
}