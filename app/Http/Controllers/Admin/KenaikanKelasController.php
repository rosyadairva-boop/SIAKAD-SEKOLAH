<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentClassHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KenaikanKelasController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::withCount([
            'students as active_students_count' => function ($query) {
                $query->where('status', 'aktif');
            },
        ])
            ->orderBy('academic_year')
            ->orderBy('grade')
            ->orderBy('class_name')
            ->get();

        return view('admin.kenaikan-kelas.index', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'source_class_id' => 'required|exists:classes,id',
            'destination_class_id' => [
                'required',
                'exists:classes,id',
                'different:source_class_id',
            ],
        ]);

        $movedCount = DB::transaction(function () use ($validated) {

            $source = SchoolClass::whereKey($validated['source_class_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $destination = SchoolClass::whereKey($validated['destination_class_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $nextGrade = [
                'X' => 'XI',
                'XI' => 'XII',
            ][strtoupper(trim($source->grade))] ?? null;

            if (!$nextGrade) {
                throw ValidationException::withMessages([
                    'source_class_id' => 'Kelas XII tidak dapat dinaikkan lagi. Gunakan proses kelulusan.',
                ]);
            }

            if (strtoupper(trim($destination->grade)) !== $nextGrade) {
                throw ValidationException::withMessages([
                    'destination_class_id' => "Kelas tujuan harus tingkat {$nextGrade}.",
                ]);
            }

            if ($destination->academic_year === $source->academic_year) {
                throw ValidationException::withMessages([
                    'destination_class_id' => 'Tahun ajaran kelas tujuan harus berbeda dari kelas asal.',
                ]);
            }

            $students = Student::where('class_id', $source->id)
                ->where('status', 'aktif')
                ->lockForUpdate()
                ->get();

            if ($students->isEmpty()) {
                throw ValidationException::withMessages([
                    'source_class_id' => 'Tidak ada siswa aktif di kelas asal.',
                ]);
            }

            foreach ($students as $student) {

                $history = StudentClassHistory::where('student_id', $student->id)
                    ->where('class_id', $source->id)
                    ->where('academic_year', $source->academic_year)
                    ->where('status', 'berlangsung')
                    ->lockForUpdate()
                    ->first();

                if (!$history) {
                    throw ValidationException::withMessages([
                        'source_class_id' => "Riwayat kelas siswa {$student->name} tidak ditemukan atau sudah diproses.",
                    ]);
                }

                $destinationHistoryExists = StudentClassHistory::where('student_id', $student->id)
                    ->where('class_id', $destination->id)
                    ->where('academic_year', $destination->academic_year)
                    ->exists();

                if ($destinationHistoryExists) {
                    throw ValidationException::withMessages([
                        'destination_class_id' => "Riwayat kelas tujuan siswa {$student->name} sudah tersedia.",
                    ]);
                }

                $history->update([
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
                ]);

                $student->update([
                    'class_id' => $destination->id,
                ]);
            }

            return $students->count();
        });

        return redirect()
            ->route('admin.kenaikan-kelas.index')
            ->with('success', "{$movedCount} siswa berhasil dinaikkan ke kelas tujuan.");
    }
}