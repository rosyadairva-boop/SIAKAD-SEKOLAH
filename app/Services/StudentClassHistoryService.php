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
                'started_at' => now()->toDateString(),
                'ended_at' => $historyStatus === 'berlangsung'
                    ? null
                    : now()->toDateString(),
            ]);
        });
    }

    /**
     * Memindahkan siswa aktif ke kelas lain sekaligus mencatat riwayat.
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

            $currentHistory->update([
                'status' => 'selesai',
                'ended_at' => now()->toDateString(),
            ]);

            StudentClassHistory::create([
                'student_id' => $student->id,
                'class_id' => $destination->id,
                'grade_level' => strtoupper(trim($destination->grade)),
                'academic_year' => $destination->academic_year,
                'status' => 'berlangsung',
                'started_at' => now()->toDateString(),
                'ended_at' => null,
            ]);

            $student->update([
                'class_id' => $destination->id,
            ]);
        });
    }

    public function synchronizeStatus(Student $student, string $newStatus): void
    {
        DB::transaction(function () use ($student, $newStatus) {
            $student = Student::whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($student->status === $newStatus) {
                return;
            }

            // Siswa yang sudah berhenti atau alumni tidak dapat
            // diaktifkan kembali melalui form edit biasa.
            if ($student->status !== 'aktif' && $newStatus === 'aktif') {
                throw ValidationException::withMessages([
                    'status' => 'Siswa yang sudah berhenti atau alumni memerlukan proses pendaftaran kembali.',
                ]);
            }

            // Perubahan status antara berhenti dan alumni
            // tidak dilakukan melalui form edit biasa.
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
                'ended_at' => now()->toDateString(),
            ]);
        });
    }
}