<?php

namespace App\Http\Controllers;

use App\Exports\GradeRecapExport;
use App\Models\Subject;
use App\Models\GradeComponent;
use App\Models\GradeDetail;
use App\Models\GradeFinalization;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\StudentSemesterGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;

class GradeController extends Controller
{
    /**
     * Mengambil data guru yang sedang login.
     */
    private function getTeacher()
    {
        $teacher = Auth::user()?->teacher;

        if (!$teacher) {
            abort(403, 'Data guru tidak ditemukan.');
        }

        return $teacher;
    }

    /**
     * Memeriksa apakah kelompok nilai sudah difinalisasi.
     */
    private function isFinalized($classId, $subjectId, $semester, $academicYear)
    {
        return GradeFinalization::where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->where('semester', $semester)
            ->where('academic_year', $academicYear)
            ->where('status', 'finalized')
            ->exists();
    }

    /**
     * Mengambil siswa yang masih aktif pada kelas tertentu.
     */
    private function getActiveStudents($classId)
    {
        return Student::where('class_id', $classId)
            ->where('status', 'aktif')
            ->orderBy('name')
            ->get();
    }

    /**
     * Menampilkan daftar mata pelajaran yang diajar guru.
     */
    public function index()
    {
        $teacher = $this->getTeacher();

        $subjects = Schedule::with('subject')
            ->where('teacher_id', $teacher->id)
            ->get()
            ->pluck('subject')
            ->filter()
            ->unique('id')
            ->values();

        return view('guru.grades.index', compact('subjects'));
    }

    /**
     * Menampilkan formulir pembuatan komponen penilaian.
     */
    public function create(Request $request)
    {
        $teacher = $this->getTeacher();

        $assignments = Schedule::with([
            'schoolClass',
            'subject',
        ])
            ->where('teacher_id', $teacher->id)
            ->get()
            ->unique(function ($schedule) {
                return $schedule->class_id . '-' . $schedule->subject_id;
            })
            ->values();

        $selectedClass = $request->query('class_id');
        $selectedSubject = $request->query('subject_id');
        $selectedSemester = $request->query('semester');
        $selectedAcademicYear = $request->query('academic_year');
        $selectedType = $request->query('type', 'tugas');

        return view('guru.grades.create', compact(
            'assignments',
            'selectedClass',
            'selectedSubject',
            'selectedSemester',
            'selectedAcademicYear',
            'selectedType'
        ));
    }

    /**
     * Membuat kelompok penilaian dan menyediakan UTS serta UAS otomatis.
     */
    public function initializeGroup(Request $request)
    {
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'academic_year' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
            ],
        ], [
            'academic_year.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ]);

        $hasAssignment = Schedule::where('teacher_id', $teacher->id)
            ->where('class_id', $validated['class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Anda tidak memiliki akses ke kelas dan mata pelajaran tersebut.');
        }

        if ($this->isFinalized(
            $validated['class_id'],
            $validated['subject_id'],
            $validated['semester'],
            $validated['academic_year']
        )) {
            return back()->withErrors([
                'group' => 'Kelompok penilaian ini sudah difinalisasi.',
            ]);
        }

        $uts = DB::transaction(function () use ($validated, $teacher) {

            $commonAttributes = [
                'class_id' => $validated['class_id'],
                'teacher_id' => $teacher->id,
                'subject_id' => $validated['subject_id'],
                'semester' => $validated['semester'],
                'academic_year' => $validated['academic_year'],
            ];

            GradeComponent::firstOrCreate(
                array_merge($commonAttributes, ['type' => 'uts']),
                [
                    'name' => 'UTS',
                    'weight' => 0,
                ]
            );

            GradeComponent::firstOrCreate(
                array_merge($commonAttributes, ['type' => 'uas']),
                [
                    'name' => 'UAS',
                    'weight' => 0,
                ]
            );

            return GradeComponent::where($commonAttributes)
                ->where('type', 'uts')
                ->firstOrFail();
        });

        return redirect()
            ->route('guru.grades.recap', $uts->id)
            ->with('success', 'Kelompok penilaian berhasil disiapkan. Komponen UTS dan UAS sudah tersedia.');
    }

    /**
     * Menampilkan daftar kelas yang diajar guru pada mata pelajaran tertentu.
     */
    public function subjectClasses($subjectId)
    {
        $teacher = $this->getTeacher();

        $hasAssignment = Schedule::where('teacher_id', $teacher->id)
            ->where('subject_id', $subjectId)
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Anda tidak memiliki akses ke mata pelajaran tersebut.');
        }

        $subject = Subject::findOrFail($subjectId);

        $schedules = Schedule::with('schoolClass')
            ->where('teacher_id', $teacher->id)
            ->where('subject_id', $subjectId)
            ->get();

        $classes = $schedules
            ->pluck('schoolClass')
            ->filter()
            ->unique('id')
            ->values();

        $classGroups = $classes->map(function ($class) use ($teacher, $subjectId) {

            $groups = GradeComponent::with('details')
                ->where('teacher_id', $teacher->id)
                ->where('class_id', $class->id)
                ->where('subject_id', $subjectId)
                ->get()
                ->groupBy(function ($component) {
                    return $component->semester . '|' . $component->academic_year;
                })
                ->map(function ($components) use ($class) {

                    $first = $components->first();

                    $finalized = $this->isFinalized(
                        $class->id,
                        $first->subject_id,
                        $first->semester,
                        $first->academic_year
                    );

                    $students = $this->getActiveStudents($class->id);

                    $isComplete = $components->isNotEmpty();

                    if (!$finalized) {
                        foreach ($students as $student) {
                            foreach ($components as $component) {

                                $detail = $component->details
                                    ->firstWhere('student_id', $student->id);

                                if (
                                    !$detail ||
                                    $detail->status === 'pending' ||
                                    (
                                        $detail->status === 'completed' &&
                                        $detail->score === null
                                    )
                                ) {
                                    $isComplete = false;
                                    break 2;
                                }
                            }
                        }
                    }

                    return (object) [
                        'semester' => $first->semester,
                        'academic_year' => $first->academic_year,
                        'components' => $components,
                        'is_complete' => $isComplete,
                        'is_finalized' => $finalized,
                    ];
                })
                ->values();

            return (object) [
                'class' => $class,
                'groups' => $groups,
                'has_components' => $groups->isNotEmpty(),
            ];
        });

        return view('guru.grades.classes', [
            'subject' => $subject,
            'classGroups' => $classGroups,
        ]);
    }

    /**
     * Menampilkan rekap nilai siswa.
     *
     * Jika sudah final, nilai akhir diambil langsung dari arsip finalisasi.
     * Jika belum final, nilai dihitung dari detail komponen penilaian.
     */
    public function recap($componentId)
    {
        $teacher = $this->getTeacher();

        $referenceComponent = GradeComponent::with([
            'schoolClass',
            'subject',
        ])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        $components = GradeComponent::with('details')
            ->where('teacher_id', $teacher->id)
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->orderBy('id')
            ->get();

        $finalization = GradeFinalization::with('studentGrades.student')
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->where('status', 'finalized')
            ->first();

        $finalized = (bool) $finalization;

        if ($finalized) {
            $students = $finalization->studentGrades
                ->pluck('student')
                ->filter()
                ->sortBy('name')
                ->values();

            // Mengambil nilai akhir resmi dari arsip.
            $finalScores = $finalization->studentGrades
                ->keyBy('student_id');
        } else {
            $students = $this->getActiveStudents(
                $referenceComponent->class_id
            );

            $finalScores = collect();
        }

        $recapRows = $students->map(function ($student) use (
            $components,
            $finalized,
            $finalScores
        ) {
            $weightedTotal = 0;
            $effectiveWeight = 0;
            $isComplete = true;

            $componentScores = [];

            foreach ($components as $component) {
                $detail = $component->details
                    ->firstWhere('student_id', $student->id);

                if (!$detail) {
                    $isComplete = false;

                    $componentScores[$component->id] = [
                        'score' => null,
                        'status' => 'Belum Dinilai',
                    ];

                    continue;
                }

                if (
                    $detail->status === 'pending' ||
                    (
                        $detail->status === 'completed' &&
                        $detail->score === null
                    )
                ) {
                    $isComplete = false;

                    $componentScores[$component->id] = [
                        'score' => null,
                        'status' => 'Belum Dinilai',
                    ];

                    continue;
                }

                $weight = (float) $component->weight;

                if ($detail->status === 'not_submitted') {
                    $score = 0;

                    $componentScores[$component->id] = [
                        'score' => 0,
                        'status' => 'Tidak Mengerjakan',
                    ];
                } elseif ($detail->status === 'completed') {
                    $score = (float) $detail->score;

                    $componentScores[$component->id] = [
                        'score' => $score,
                        'status' => 'Selesai',
                    ];
                } else {
                    $isComplete = false;

                    $componentScores[$component->id] = [
                        'score' => null,
                        'status' => 'Belum Dinilai',
                    ];

                    continue;
                }

                $weightedTotal += $score * $weight;
                $effectiveWeight += $weight;
            }

            $temporaryScore = null;
            $rowStatus = 'Belum Lengkap';

            if ($finalized) {
                // Nilai final tidak dihitung ulang dari GradeDetail.
                $archivedGrade = $finalScores->get($student->id);

                $temporaryScore = $archivedGrade
                    ? (float) $archivedGrade->final_score
                    : null;

                $isComplete = $archivedGrade !== null;

                $rowStatus = $isComplete
                    ? 'Sudah Difinalisasi'
                    : 'Arsip Nilai Tidak Ditemukan';
            } elseif ($isComplete && $effectiveWeight > 0) {
                $temporaryScore = round(
                    $weightedTotal / $effectiveWeight,
                    2
                );

                $rowStatus = 'Lengkap';
            } elseif ($isComplete && $effectiveWeight <= 0) {
                $rowStatus = 'Tidak Dapat Dihitung';
            }

            return (object) [
                'student' => $student,
                'component_scores' => $componentScores,
                'is_complete' => $isComplete,
                'temporary_score' => $temporaryScore,
                'status' => $rowStatus,
            ];
        });

        return view('guru.grades.recap', compact(
            'referenceComponent',
            'components',
            'students',
            'recapRows',
            'finalized'
        ));
    }

    /**
     * Menyimpan komponen penilaian baru.
     */
    public function store(Request $request)
    {
        $teacher = $this->getTeacher();

        $validated = $request->validate([
            'class_id' => 'required|integer|exists:classes,id',
            'subject_id' => 'required|integer|exists:subjects,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:tugas,uts,uas',
            'weight' => 'required|numeric|min:0|max:100',
            'semester' => 'required|in:Ganjil,Genap',
            'academic_year' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
            ],
        ], [
            'academic_year.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
        ]);

        $hasAssignment = Schedule::where('teacher_id', $teacher->id)
            ->where('class_id', $validated['class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if (!$hasAssignment) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola nilai kelas dan mata pelajaran tersebut.');
        }

        if ($this->isFinalized(
            $validated['class_id'],
            $validated['subject_id'],
            $validated['semester'],
            $validated['academic_year']
        )) {
            throw ValidationException::withMessages([
                'class_id' => 'Nilai kelompok ini sudah difinalisasi dan dikunci.',
            ]);
        }

        if (in_array($validated['type'], ['uts', 'uas'], true)) {

            $alreadyExists = GradeComponent::where('class_id', $validated['class_id'])
                ->where('teacher_id', $teacher->id)
                ->where('subject_id', $validated['subject_id'])
                ->where('semester', $validated['semester'])
                ->where('academic_year', $validated['academic_year'])
                ->where('type', $validated['type'])
                ->exists();

            if ($alreadyExists) {
                throw ValidationException::withMessages([
                    'type' => strtoupper($validated['type']) . ' sudah dibuat untuk kelompok penilaian ini.',
                ]);
            }
        }

        $component = GradeComponent::create([
            'class_id' => $validated['class_id'],
            'teacher_id' => $teacher->id,
            'subject_id' => $validated['subject_id'],
            'name' => $validated['name'],
            'type' => $validated['type'],
            'weight' => $validated['weight'],
            'semester' => $validated['semester'],
            'academic_year' => $validated['academic_year'],
        ]);

        return redirect()
            ->route('guru.grades.recap', $component->id)
            ->with('success', 'Komponen penilaian berhasil ditambahkan.');
    }

    /**
     * Menampilkan daftar siswa untuk satu komponen penilaian.
     */
    public function show($componentId)
    {
        $teacher = $this->getTeacher();

        $component = GradeComponent::with([
            'schoolClass',
            'subject',
            'details',
        ])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        $finalization = GradeFinalization::with('studentGrades.student')
            ->where('class_id', $component->class_id)
            ->where('subject_id', $component->subject_id)
            ->where('semester', $component->semester)
            ->where('academic_year', $component->academic_year)
            ->where('status', 'finalized')
            ->first();

        if ($finalization) {
            $students = $finalization->studentGrades
                ->pluck('student')
                ->filter()
                ->sortBy('name')
                ->values();
        } else {
            $students = $this->getActiveStudents($component->class_id);
        }

        $detailsByStudent = $component->details->keyBy('student_id');

        $finalized = (bool) $finalization;

        return view('guru.grades.show', compact(
            'component',
            'students',
            'detailsByStudent',
            'finalized'
        ));
    }

    /**
     * Menghapus komponen penilaian tugas.
     */
    public function destroy($componentId)
    {
        $teacher = $this->getTeacher();

        $component = GradeComponent::where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        if ($component->type !== 'tugas') {
            return back()->withErrors([
                'delete' => 'Komponen UTS dan UAS tidak dapat dihapus.',
            ]);
        }

        if ($this->isFinalized(
            $component->class_id,
            $component->subject_id,
            $component->semester,
            $component->academic_year
        )) {
            return back()->withErrors([
                'delete' => 'Komponen tidak dapat dihapus karena nilai sudah difinalisasi.',
            ]);
        }

        $subjectId = $component->subject_id;

        $nextComponent = GradeComponent::where('teacher_id', $teacher->id)
            ->where('class_id', $component->class_id)
            ->where('subject_id', $component->subject_id)
            ->where('semester', $component->semester)
            ->where('academic_year', $component->academic_year)
            ->where('id', '!=', $component->id)
            ->orderBy('id')
            ->first();

        DB::transaction(function () use ($component) {
            $component->details()->delete();
            $component->delete();
        });

        if ($nextComponent) {
            return redirect()
                ->route('guru.grades.recap', $nextComponent->id)
                ->with('success', 'Komponen tugas berhasil dihapus.');
        }

        return redirect()
            ->route('guru.grades.classes', $subjectId)
            ->with('success', 'Komponen tugas berhasil dihapus.');
    }

    /**
     * Menyimpan nilai dan status pengerjaan siswa.
     */
    public function updateDetails(Request $request, $componentId)
    {
        $teacher = $this->getTeacher();

        $component = GradeComponent::where('id', $componentId)
            ->where('teacher_id', $teacher->id)
            ->firstOrFail();

        if ($this->isFinalized(
            $component->class_id,
            $component->subject_id,
            $component->semester,
            $component->academic_year
        )) {
            return back()->withErrors([
                'grades' => 'Penilaian sudah difinalisasi dan tidak dapat diubah.',
            ]);
        }

        $validated = $request->validate([
            'grades' => ['required', 'array'],
            'grades.*.status' => ['required', 'in:completed,not_submitted'],
            'grades.*.score' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::transaction(function () use ($validated, $component) {

            foreach ($validated['grades'] as $studentId => $gradeData) {

                $student = Student::where('id', $studentId)
                    ->where('class_id', $component->class_id)
                    ->where('status', 'aktif')
                    ->first();

                if (!$student) {
                    throw ValidationException::withMessages([
                        'grades' => 'Terdapat siswa yang tidak aktif atau tidak sesuai dengan kelas penilaian.',
                    ]);
                }

                $status = $gradeData['status'];
                $score = $gradeData['score'] ?? null;

                if ($status === 'not_submitted') {
                    $score = 0;
                    $databaseStatus = 'not_submitted';
                } elseif ($score === null) {
                    $databaseStatus = 'pending';
                } else {
                    $databaseStatus = 'completed';
                }

                GradeDetail::updateOrCreate(
                    [
                        'grade_component_id' => $component->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'score' => $score,
                        'status' => $databaseStatus,
                    ]
                );
            }
        });

        return redirect()
            ->route('guru.grades.show', $component->id)
            ->with('success', 'Nilai siswa berhasil diperbarui.');
    }

    /**
     * Memfinalisasi rekap nilai satu kelompok kelas dan mata pelajaran.
     */
    public function finalize($componentId)
    {
        $teacher = $this->getTeacher();

        $referenceComponent = GradeComponent::where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        if ($this->isFinalized(
            $referenceComponent->class_id,
            $referenceComponent->subject_id,
            $referenceComponent->semester,
            $referenceComponent->academic_year
        )) {
            return back()->withErrors([
                'finalization' => 'Kelompok penilaian ini sudah difinalisasi.',
            ]);
        }

        $components = GradeComponent::with('details')
            ->where('teacher_id', $teacher->id)
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->get();

        $hasUts = $components->contains('type', 'uts');
        $hasUas = $components->contains('type', 'uas');

        if (!$hasUts || !$hasUas) {
            return back()->withErrors([
                'finalization' => 'Finalisasi belum dapat dilakukan. Komponen UTS dan UAS wajib tersedia.',
            ]);
        }

        $students = $this->getActiveStudents(
            $referenceComponent->class_id
        );

        if ($students->isEmpty()) {
            return back()->withErrors([
                'finalization' => 'Tidak ada siswa aktif dalam kelas ini.',
            ]);
        }

        // Pastikan semua siswa aktif sudah dinilai pada seluruh komponen.
        foreach ($components as $component) {
            foreach ($students as $student) {

                $detail = $component->details
                    ->firstWhere('student_id', $student->id);

                if (!$detail || $detail->status === 'pending') {
                    return back()->withErrors([
                        'finalization' => 'Masih terdapat siswa yang belum dinilai pada komponen '
                            . $component->name . '. Lengkapi penilaian terlebih dahulu.',
                    ]);
                }

                if (
                    $detail->status === 'completed' &&
                    $detail->score === null
                ) {
                    return back()->withErrors([
                        'finalization' => 'Masih terdapat nilai kosong pada komponen '
                            . $component->name . '.',
                    ]);
                }

                if (!in_array($detail->status, ['completed', 'not_submitted'], true)) {
                    return back()->withErrors([
                        'finalization' => 'Status penilaian belum valid pada komponen '
                            . $component->name . '.',
                    ]);
                }
            }
        }

        DB::transaction(function () use (
            $teacher,
            $referenceComponent,
            $components,
            $students
        ) {

            $schoolSetting = SchoolSetting::with('principal')->find(1);
            $principal = $schoolSetting?->principal;

            $schoolClass = SchoolClass::with('homeroomTeacher')
                ->find($referenceComponent->class_id);
            $homeroomTeacher = $schoolClass?->homeroomTeacher;    

            $finalization = GradeFinalization::updateOrCreate(
                [
                    'class_id' => $referenceComponent->class_id,
                    'subject_id' => $referenceComponent->subject_id,
                    'semester' => $referenceComponent->semester,
                    'academic_year' => $referenceComponent->academic_year,
                ],
                [
                    'teacher_id' => $teacher->id,
                    'status' => 'finalized',
                    'finalized_at' => now(),

                    'principal_name' => $principal?->name,
                    'principal_nip' => $principal?->nip,

                    'homeroom_teacher_name' => $homeroomTeacher?->name,
                    'homeroom_teacher_nip' => $homeroomTeacher?->nip,
                ]
            );

            // Hapus rekap lama jika kelompok sebelumnya pernah dibuka kembali.
            $finalization->studentGrades()->delete();

            foreach ($students as $student) {

                $weightedTotal = 0;
                $totalWeight = 0;

                foreach ($components as $component) {

                    $detail = $component->details
                        ->firstWhere('student_id', $student->id);

                    $weight = (float) $component->weight;

                    $score = $detail->status === 'not_submitted'
                        ? 0
                        : (float) $detail->score;

                    // Semua bobot masuk penyebut.
                    // Nilai tidak mengerjakan tetap dihitung sebagai 0.
                    $weightedTotal += $score * $weight;
                    $totalWeight += $weight;
                }

                if ($totalWeight <= 0) {
                    throw ValidationException::withMessages([
                        'finalization' => 'Nilai akhir siswa '
                            . $student->name
                            . ' tidak dapat dihitung karena total bobot masih 0.',
                    ]);
                }

                $finalScore = round(
                    $weightedTotal / $totalWeight,
                    2
                );

                $finalization->studentGrades()->create([
                    'student_id' => $student->id,
                    'final_score' => $finalScore,
                ]);
            }
        });

        return redirect()
            ->route('guru.grades.index')
            ->with('success', 'Rekap nilai berhasil difinalisasi dan dikunci.');
    }

    /**
     * Mengubah bobot komponen penilaian.
     */
    public function updateWeight(Request $request, $componentId)
    {
        $teacher = $this->getTeacher();

        $component = GradeComponent::where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        if ($this->isFinalized(
            $component->class_id,
            $component->subject_id,
            $component->semester,
            $component->academic_year
        )) {
            return back()->withErrors([
                'weight' => 'Bobot tidak dapat diubah karena nilai sudah difinalisasi.',
            ]);
        }

        $validated = $request->validate([
            'weight' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'weight.required' => 'Bobot wajib diisi.',
            'weight.numeric' => 'Bobot harus berupa angka.',
            'weight.min' => 'Bobot tidak boleh kurang dari 0.',
            'weight.max' => 'Bobot tidak boleh lebih dari 100.',
        ]);

        $component->update([
            'weight' => $validated['weight'],
        ]);

        return back()->with(
            'success',
            'Bobot komponen berhasil diperbarui.'
        );
    }

    /**
     * Mengekspor rekap nilai siswa ke Excel.
     *
     * Jika sudah final, gunakan daftar siswa dan nilai akhir dari arsip.
     */
    public function export($componentId)
    {
        $teacher = $this->getTeacher();

        $referenceComponent = GradeComponent::with([
            'subject',
            'schoolClass',
        ])
            ->where('teacher_id', $teacher->id)
            ->findOrFail($componentId);

        $components = GradeComponent::with('details')
            ->where('teacher_id', $teacher->id)
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->orderBy('id')
            ->get();

        $finalization = GradeFinalization::with('studentGrades.student')
            ->where('class_id', $referenceComponent->class_id)
            ->where('subject_id', $referenceComponent->subject_id)
            ->where('semester', $referenceComponent->semester)
            ->where('academic_year', $referenceComponent->academic_year)
            ->where('status', 'finalized')
            ->first();

        if ($finalization) {
            $students = $finalization->studentGrades
                ->pluck('student')
                ->filter()
                ->sortBy('name')
                ->values();

            $finalScores = $finalization->studentGrades
                ->pluck('final_score', 'student_id');
        } else {
            $students = $this->getActiveStudents(
                $referenceComponent->class_id
            );

            $finalScores = collect();
        }

        $rows = [
            ['REKAP NILAI SISWA'],
            ['Mata Pelajaran', $referenceComponent->subject->name],
            ['Kelas', $referenceComponent->schoolClass->class_name],
            ['Semester', $referenceComponent->semester],
            ['Tahun Ajaran', $referenceComponent->academic_year],
            ['Guru', Auth::user()->name],
            ['Status Nilai', $finalization ? 'Final' : 'Sementara'],
            [],
        ];

        $headings = [
            'No.',
            'NIS',
            'Nama Siswa',
        ];

        foreach ($components as $component) {
            $headings[] = $component->name;
        }

        $headings[] = 'Nilai Akhir';

        $rows[] = $headings;

        foreach ($students as $index => $student) {

            $row = [
                $index + 1,
                (string) $student->nis,
                $student->name,
            ];

            $weightedTotal = 0;
            $totalWeight = 0;
            $allComplete = true;

            foreach ($components as $component) {

                $detail = $component->details
                    ->firstWhere('student_id', $student->id);

                if (
                    !$detail ||
                    $detail->status === 'pending' ||
                    (
                        $detail->status === 'completed' &&
                        $detail->score === null
                    )
                ) {
                    $row[] = 'Belum Dinilai';
                    $allComplete = false;
                    continue;
                }

                if ($detail->status === 'not_submitted') {
                    $score = 0;
                    $row[] = 0;
                } else {
                    $score = (float) $detail->score;
                    $row[] = $score;
                }

                $weightedTotal += $score * (float) $component->weight;
                $totalWeight += (float) $component->weight;
            }

            if ($finalization) {

                $finalScore = $finalScores->get($student->id);

                $row[] = $finalScore !== null
                    ? (float) $finalScore
                    : 'Belum Tersedia';

            } elseif (!$allComplete) {

                $row[] = 'Belum Lengkap';

            } elseif ($totalWeight <= 0) {

                $row[] = 'Bobot Belum Diatur';

            } else {

                $row[] = round(
                    $weightedTotal / $totalWeight,
                    2
                );
            }

            $rows[] = $row;
        }

        $fileName = 'rekap-nilai-'
            . $referenceComponent->schoolClass->class_name
            . '-'
            . $referenceComponent->subject->name
            . '.xlsx';

        $fileName = preg_replace('/[^A-Za-z0-9._-]/', '-', $fileName);

        return Excel::download(
            new GradeRecapExport($rows),
            $fileName
        );
    }
}
