<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Exports\ScheduleTemplateExport;
use App\Exports\ScheduleByClassExport;
use App\Imports\ScheduleImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ScheduleController extends Controller
{
    /**
     * Halaman utama pilihan tingkat kelas.
     */
    public function index()
    {
        $classCounts = SchoolClass::selectRaw('grade, COUNT(*) as total')
            ->groupBy('grade')
            ->pluck('total', 'grade');

        return view('admin.schedules.index', compact('classCounts'));
    }

    /**
     * Halaman pilihan rombongan belajar berdasarkan tingkat.
     */
    public function showGrade(string $grade)
    {
        $grade = strtoupper($grade);

        if (!in_array($grade, ['X', 'XI', 'XII'])) {
            abort(404);
        }

        $gradeLabel = $this->gradeLabel($grade);

        $classes = SchoolClass::where('grade', $grade)
            ->withCount('schedules')
            ->orderBy('class_name')
            ->get();

        return view('admin.schedules.grade', compact(
            'grade',
            'gradeLabel',
            'classes'
        ));
    }

    /**
     * Halaman detail jadwal satu rombongan belajar.
     */
    public function showClass(string $grade, SchoolClass $schoolClass)
    {
        $grade = strtoupper($grade);

        if (
            !in_array($grade, ['X', 'XI', 'XII']) ||
            $schoolClass->grade !== $grade
        ) {
            abort(404);
        }

        $gradeLabel = $this->gradeLabel($grade);

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis'];

        $schedules = Schedule::with([
                'schoolClass',
                'subject',
                'teacher',
            ])
            ->where('class_id', $schoolClass->id)
            ->whereIn('day', $days)
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis')")
            ->orderBy('start_time')
            ->get();

        $schedulesByDay = $schedules->groupBy('day');

        return view('admin.schedules.class', compact(
            'grade',
            'gradeLabel',
            'schoolClass',
            'days',
            'schedules',
            'schedulesByDay'
        ));
    }

    /**
     * Form tambah jadwal.
     */
    public function create(Request $request)
    {
        $classes = SchoolClass::orderBy('grade')
            ->orderBy('class_name')
            ->get();

        $selectedClass = $request->filled('class_id')
            ? SchoolClass::find($request->class_id)
            : null;

        $subjects = Subject::orderBy('grade')
            ->orderBy('name')
            ->get();

        $teachers = Teacher::orderBy('name')->get();

        return view('admin.schedules.create', compact(
            'classes',
            'subjects',
            'teachers',
            'selectedClass'
        ));
    }

    /**
     * Simpan jadwal baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        if ($this->hasScheduleConflict($validated)) {
            return back()
                ->withInput()
                ->withErrors([
                    'schedule' => 'Jadwal kelas atau guru bertabrakan dengan jadwal lain.',
                ]);
        }

        Schedule::create($validated);

        return $this->redirectToClass($validated['class_id'])
            ->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    /**
     * Detail satu jadwal.
     */
    public function show(Schedule $schedule)
    {
        $schedule->load([
            'schoolClass',
            'subject',
            'teacher',
        ]);

        return view('admin.schedules.show', compact('schedule'));
    }

    /**
     * Form edit jadwal.
     */
    public function edit(Schedule $schedule)
    {
        $classes = SchoolClass::orderBy('grade')
            ->orderBy('class_name')
            ->get();

        $subjects = Subject::orderBy('grade')
            ->orderBy('name')
            ->get();

        $teachers = Teacher::orderBy('name')->get();

        $selectedClass = SchoolClass::find($schedule->class_id);

        return view('admin.schedules.edit', compact(
            'schedule',
            'classes',
            'subjects',
            'teachers',
            'selectedClass'
        ));
    }

    /**
     * Perbarui jadwal.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:50',
        ]);

        $class = SchoolClass::findOrFail($validated['class_id']);

        $subjectSesuai = Subject::where('id', $validated['subject_id'])
            ->where('grade', $class->grade)
            ->exists();

        if (!$subjectSesuai) {
            return back()
                ->withInput()
                ->withErrors([
                    'subject_id' => 'Mata pelajaran tidak sesuai dengan tingkat kelas yang dipilih.',
                ]);
        }
        
        $subjectSesuai = Subject::where('id', $validated['subject_id'])
            ->where('grade', $class->grade)
            ->exists();

        if (!$subjectSesuai) {
            return back()
                ->withInput()
                ->withErrors([
                    'subject_id' => 'Mata pelajaran tidak sesuai dengan tingkat kelas yang dipilih.',
                ]);
}

        if ($this->hasScheduleConflict($validated, $schedule->id)) {
            return back()
                ->withInput()
                ->withErrors([
                    'schedule' => 'Jadwal kelas atau guru bertabrakan dengan jadwal lain.',
                ]);
        }

        $schedule->update($validated);

        return $this->redirectToClass($validated['class_id'])
            ->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    /**
     * Hapus jadwal.
     */
    public function destroy(Schedule $schedule)
    {
        $classId = $schedule->class_id;

        DB::transaction(function () use ($schedule) {
            $schedule->delete();
        });

        return $this->redirectToClass($classId)
            ->with('success', 'Jadwal pelajaran dan seluruh data absensi terkait berhasil dihapus.');
    }

    /**
     * Download template Excel untuk satu kelas.
     */
    public function downloadTemplate(string $grade, SchoolClass $schoolClass)
    {
        $this->validateClassRoute($grade, $schoolClass);

        return Excel::download(
            new ScheduleTemplateExport(),
            'template_jadwal_' . $grade . '_' . $schoolClass->class_name . '.xlsx'
        );
    }

    /**
     * Import Excel untuk satu kelas.
     */
    public function import(Request $request, string $grade, SchoolClass $schoolClass)
    {
        $this->validateClassRoute($grade, $schoolClass);

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'max:5120',
            ],
        ], [
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat XLSX atau XLS.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            Excel::import(
                new ScheduleImport($schoolClass),
                $request->file('file')
            );

            return back()->with(
                'success',
                'Jadwal kelas ' . $schoolClass->class_name . ' berhasil diimpor.'
            );

        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Import jadwal gagal. Periksa kembali format dan isi file Excel.'
            );
        }
    }

    /**
     * Export jadwal satu kelas.
     */
    public function export(string $grade, SchoolClass $schoolClass)
    {
        $this->validateClassRoute($grade, $schoolClass);

        return Excel::download(
            new ScheduleByClassExport($schoolClass),
            'jadwal_' . $grade . '_' . $schoolClass->class_name . '.xlsx'
        );
    }

    /**
     * Validasi tingkat dan rombongan belajar pada URL.
     */
    private function validateClassRoute(string $grade, SchoolClass $schoolClass): void
    {
        $grade = strtoupper($grade);

        if (
            !in_array($grade, ['X', 'XI', 'XII']) ||
            $schoolClass->grade !== $grade
        ) {
            abort(404);
        }
    }

    /**
     * Label tingkat kelas.
     */
    private function gradeLabel(string $grade): string
    {
        return [
            'X' => 'Kelas 10',
            'XI' => 'Kelas 11',
            'XII' => 'Kelas 12',
        ][$grade] ?? $grade;
    }

    /**
     * Redirect kembali ke halaman detail kelas.
     */
    private function redirectToClass($classId)
    {
        $schoolClass = SchoolClass::find($classId);

        if (!$schoolClass) {
            return redirect()->route('admin.schedules.index');
        }

        return redirect()->route('admin.schedules.class', [
            'grade' => $schoolClass->grade,
            'schoolClass' => $schoolClass->id,
        ]);
    }

    /**
     * Memeriksa bentrok jadwal kelas atau guru.
     */
    private function hasScheduleConflict($data, $ignoreId = null)
    {
        $query = Schedule::where('day', $data['day'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        $classConflict = (clone $query)
            ->where('class_id', $data['class_id'])
            ->exists();

        $teacherConflict = (clone $query)
            ->where('teacher_id', $data['teacher_id'])
            ->exists();

        return $classConflict || $teacherConflict;
    }
}