<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentSemesterGrade;
use App\Models\SchoolSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StudentReportController extends Controller
{
    /**
     * Mengunduh rapor PDF berdasarkan arsip nilai yang sudah difinalisasi.
     */
    public function download(Request $request, Student $student)
    {
        // Validasi semester dan tahun ajaran.
        $validated = $request->validate([
            'semester' => ['required', 'in:Ganjil,Genap'],
            'academic_year' => [
                'required',
                'regex:/^\d{4}\/\d{4}$/',
            ],
        ]);

        $semester = $validated['semester'];
        $academicYear = $validated['academic_year'];

        // Ambil hanya arsip nilai yang sudah difinalisasi.
        $grades = StudentSemesterGrade::query()
            ->where('student_id', $student->id)
            ->whereHas('finalization', function ($query) use (
                $semester,
                $academicYear
            ) {
                $query->where('status', 'finalized')
                    ->where('semester', $semester)
                    ->where('academic_year', $academicYear);
            })
            ->with([
                'finalization.schoolClass.homeroomTeacher',
                'finalization.subject',
                'finalization.teacher',
            ])
            ->get()
            ->sortBy(function ($grade) {
                return $grade->finalization?->subject?->name ?? '';
            })
            ->values();

        // Jangan membuat rapor kosong.
        if ($grades->isEmpty()) {
            return redirect()
                ->route('admin.students.show', $student->id)
                ->with(
                    'error',
                    'Belum ada arsip nilai yang difinalisasi untuk semester tersebut.'
                );
        }

        // Ambil informasi kelas dari arsip finalisasi.
        $schoolClass = $grades->first()
            ->finalization
            ?->schoolClass;

        // Ambil wali kelas berdasarkan kelas tersebut.
        $homeroomTeacher = $schoolClass?->homeroomTeacher;

        // Ambil data kepala sekolah dari pengaturan sekolah.
        $schoolSetting = SchoolSetting::with('principal')->find(1);

        $principal = $schoolSetting?->principal;

        // Buat dokumen PDF.
        $pdf = Pdf::loadView('admin.students.report-pdf', [
            'student' => $student,
            'grades' => $grades,
            'semester' => $semester,
            'academicYear' => $academicYear,
            'schoolClass' => $schoolClass,
            'homeroomTeacher' => $homeroomTeacher,
            'principal' => $principal,
        ])->setPaper('a4', 'portrait');

        $fileName = 'Rapor-' .
            $student->nis . '-' .
            $semester . '-' .
            str_replace('/', '-', $academicYear) .
            '.pdf';

        return $pdf->download($fileName);
    }
}