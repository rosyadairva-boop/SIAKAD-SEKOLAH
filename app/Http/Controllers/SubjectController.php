<?php

namespace App\Http\Controllers;

use App\Exports\SubjectExport;
use App\Exports\SubjectTemplateExport;
use App\Imports\SubjectImport;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class SubjectController extends Controller
{
    private const GRADES = ['X', 'XI', 'XII'];

    private function validateGrade(string $grade): string
    {
        $grade = strtoupper($grade);

        abort_unless(in_array($grade, self::GRADES, true), 404);

        return $grade;
    }

    // Halaman utama dan daftar mata pelajaran per tingkat.
    public function index(Request $request)
    {
        $grade = strtoupper((string) $request->query('grade', ''));

        if ($grade !== '' && !in_array($grade, self::GRADES, true)) {
            abort(404);
        }

        if ($grade === '') {
            $gradeCounts = Subject::query()
                ->selectRaw('grade, COUNT(*) as total')
                ->groupBy('grade')
                ->pluck('total', 'grade');

            return view('admin.subjects.index', compact('gradeCounts'));
        }

        $subjects = Subject::where('grade', $grade)
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.subjects.grade', compact('subjects', 'grade'));
    }

    // Form tambah.
    public function create(Request $request)
    {
        $grade = $this->validateGrade(
            (string) $request->query('grade', '')
        );

        return view('admin.subjects.create', compact('grade'));
    }

    // Simpan mata pelajaran.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'grade' => ['required', Rule::in(self::GRADES)],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('subjects', 'code')
                    ->where('grade', $request->grade),
            ],
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['code'] = strtoupper($validated['code']);

        Subject::create($validated);

        return redirect()
            ->route('admin.subjects.index', [
                'grade' => $validated['grade'],
            ])
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    // Import Excel sesuai tingkat kelas.
    public function import(Request $request, string $grade)
    {
        $grade = $this->validateGrade($grade);

        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
                'max:5120',
            ],
        ], [
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        Excel::import(
            new SubjectImport($grade),
            $request->file('file')
        );

        return redirect()
            ->route('admin.subjects.index', ['grade' => $grade])
            ->with('success', "Data mata pelajaran kelas {$grade} berhasil diimpor.");
    }

    // Export Excel sesuai tingkat kelas.
    public function export(string $grade)
    {
        $grade = $this->validateGrade($grade);

        return Excel::download(
            new SubjectExport($grade),
            'data_mata_pelajaran_kelas_' . $grade . '.xlsx'
        );
    }

    // Unduh template import sesuai tingkat kelas.
    public function downloadTemplate(string $grade)
    {
        $grade = $this->validateGrade($grade);

        return Excel::download(
            new SubjectTemplateExport(),
            'template_mata_pelajaran_kelas_' . $grade . '.xlsx'
        );
    }

    // Detail mata pelajaran.
    public function show($id)
    {
        $subject = Subject::with('schedules.schoolClass', 'schedules.teacher')
            ->findOrFail($id);

        return view('admin.subjects.show', compact('subject'));
    }

    // Form edit.
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);

        return view('admin.subjects.edit', compact('subject'));
    }

    // Perbarui mata pelajaran.
    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('subjects', 'code')
                    ->where('grade', $subject->grade)
                    ->ignore($subject->id),
            ],
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['code'] = strtoupper($validated['code']);

        $subject->update($validated);

        return redirect()
            ->route('admin.subjects.index', [
                'grade' => $subject->grade,
            ])
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    // Hapus mata pelajaran.
    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);

        if (
            $subject->schedules()->exists() ||
            $subject->gradeComponents()->exists() ||
            $subject->gradeFinalizations()->exists() ||
            $subject->grades()->exists()
        ) {
            return redirect()
                ->route('admin.subjects.index', [
                    'grade' => $subject->grade,
                ])
                ->with('error', 'Mata pelajaran tidak dapat dihapus karena masih digunakan dalam jadwal atau penilaian.');
        }

        $grade = $subject->grade;
        $subject->delete();

        return redirect()
            ->route('admin.subjects.index', ['grade' => $grade])
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}