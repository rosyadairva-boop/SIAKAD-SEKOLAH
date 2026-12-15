<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use RuntimeException;

class StudentAcademicHistorySeeder extends Seeder
{
    private array $classes = [];
    private array $plans = [];

    private int $createdStudents = 0;
    private int $createdHistories = 0;
    private int $createdComponents = 0;
    private int $createdDetails = 0;
    private int $createdFinalizations = 0;
    private int $createdSemesterGrades = 0;

    public function run(): void
    {
        $this->loadClasses();

        $this->ensureActiveStudents();

        $this->createAlumniStudents();
        $this->createStoppedStudents();

        $this->prepareActiveReports();
        $this->prepareAlumniReports();
        $this->prepareStoppedReports();

        $this->processReportPlans();

        $this->command?->newLine();
        $this->command?->info('SEEDER AKADEMIK SELESAI');
        $this->command?->info("Siswa baru: {$this->createdStudents}");
        $this->command?->info("Riwayat baru: {$this->createdHistories}");
        $this->command?->info("Komponen nilai baru: {$this->createdComponents}");
        $this->command?->info("Detail nilai baru: {$this->createdDetails}");
        $this->command?->info("Finalisasi baru: {$this->createdFinalizations}");
        $this->command?->info("Arsip semester baru: {$this->createdSemesterGrades}");
    }

    private function loadClasses(): void
    {
        foreach (DB::table('classes')->get() as $class) {
            $this->classes[$class->grade][$class->class_name] = $class;
        }
    }

    private function getClass(string $grade, string $section): object
    {
        if (!isset($this->classes[$grade][$section])) {
            throw new RuntimeException("Kelas {$grade} {$section} tidak ditemukan.");
        }

        return $this->classes[$grade][$section];
    }

    private function ensureHistory(
        int $studentId,
        string $grade,
        string $section,
        string $year,
        string $status = 'selesai'
    ): void {
        $class = $this->getClass($grade, $section);

        $exists = DB::table('student_class_histories')
            ->where('student_id', $studentId)
            ->where('class_id', $class->id)
            ->where('grade_level', $grade)
            ->where('academic_year', $year)
            ->exists();

        if ($exists) {
            return;
        }

        [$startYear, $endYear] = explode('/', $year);

        DB::table('student_class_histories')->insert([
            'student_id' => $studentId,
            'class_id' => $class->id,
            'grade_level' => $grade,
            'academic_year' => $year,
            'status' => $status,
            'started_at' => "{$startYear}-07-15",
            'ended_at' => $status === 'berlangsung'
                ? null
                : "{$endYear}-06-30",
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->createdHistories++;
    }

    private function insertStudent(
        string $nis,
        string $name,
        string $gender,
        int $classId,
        string $status
    ): int {
        $existing = DB::table('students')
            ->where('nis', $nis)
            ->first();

        if ($existing) {
            return (int) $existing->id;
        }

        $id = DB::table('students')->insertGetId([
            'nis' => $nis,
            'name' => $name,
            'gender' => $gender,
            'birth_date' => $gender === 'L'
                ? '2008-05-12'
                : '2008-08-21',
            'address' => 'Banjarmasin, Kalimantan Selatan',
            'class_id' => $classId,
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->createdStudents++;

        return (int) $id;
    }

    private function ensureActiveStudents(): void
    {
        $students = DB::table('students')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->where('students.status', 'aktif')
            ->whereNull('students.deleted_at')
            ->select(
                'students.id',
                'classes.grade',
                'classes.class_name'
            )
            ->get();

        foreach ($students as $student) {
            $section = $student->class_name;

            if ($student->grade === 'XI') {
                $this->ensureHistory(
                    $student->id,
                    'X',
                    $section,
                    '2025/2026'
                );

                $this->ensureHistory(
                    $student->id,
                    'XI',
                    $section,
                    '2026/2027',
                    'berlangsung'
                );
            }

            if ($student->grade === 'XII') {
                $this->ensureHistory(
                    $student->id,
                    'X',
                    $section,
                    '2024/2025'
                );

                $this->ensureHistory(
                    $student->id,
                    'XI',
                    $section,
                    '2025/2026'
                );

                $this->ensureHistory(
                    $student->id,
                    'XII',
                    $section,
                    '2026/2027',
                    'berlangsung'
                );
            }
        }
    }

    private function createAlumniStudents(): void
    {
        $names = [
            ['Aditya Pratama Nugraha', 'L'],
            ['Aisyah Putri Ramadhani', 'P'],
            ['Ahmad Rizky Firmansyah', 'L'],
            ['Amelia Safitri Putri', 'P'],
            ['Andika Maulana Saputra', 'L'],
            ['Anindya Zahra Permata', 'P'],
            ['Arif Rahman Hakim', 'L'],
            ['Aulia Nabila Sari', 'P'],
            ['Bagas Dwi Kurniawan', 'L'],
            ['Citra Ayu Lestari', 'P'],
            ['Daffa Alfarizi', 'L'],
            ['Dinda Maharani Putri', 'P'],
            ['Fajar Ramadhan', 'L'],
            ['Farah Nadhira', 'P'],
            ['Fikri Akbar Maulana', 'L'],
            ['Intan Permatasari', 'P'],
            ['Iqbal Maulana', 'L'],
            ['Kirana Aprilia Putri', 'P'],
            ['M. Fadhil Ramadhan', 'L'],
            ['Nabila Khairunnisa', 'P'],
            ['Rangga Saputra', 'L'],
            ['Rania Azzahra', 'P'],
            ['Reza Fahlevi', 'L'],
            ['Salma Nur Azizah', 'P'],
            ['Syahrul Hidayat', 'L'],
            ['Tiara Puspita Sari', 'P'],
            ['Vina Oktaviani', 'P'],
            ['Wildan Firmansyah', 'L'],
            ['Yusuf Alamsyah', 'L'],
            ['Zahra Amelia Putri', 'P'],
        ];

        $current = DB::table('students')
            ->where('status', 'alumni')
            ->whereNull('deleted_at')
            ->count();

        $needed = max(0, 30 - $current);

        $number = 0;

        foreach ($names as $index => [$name, $gender]) {
            if ($number >= $needed) {
                break;
            }

            $section = ['A', 'B', 'C'][$index % 3];
            $class = $this->getClass('XII', $section);

            $this->insertStudent(
                'ALM2026' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                $name,
                $gender,
                $class->id,
                'alumni'
            );

            $number = DB::table('students')
                ->where('status', 'alumni')
                ->whereNull('deleted_at')
                ->count() - $current;
        }
    }

    private function createStoppedStudents(): void
    {
        $names = [
            ['Abdul Aziz', 'L'],
            ['Adelia Putri', 'P'],
            ['Agung Setiawan', 'L'],
            ['Alya Rahmawati', 'P'],
            ['Ananda Putra', 'L'],
            ['Annisa Fitri', 'P'],
            ['Bintang Prakoso', 'L'],
            ['Dewi Anggraini', 'P'],
            ['Dimas Saputra', 'L'],
            ['Fauzan Akbar', 'L'],
            ['Hana Safitri', 'P'],
            ['Ilham Maulana', 'L'],
            ['Laila Khairunnisa', 'P'],
            ['M. Farhan', 'L'],
            ['Nadia Putri', 'P'],
            ['Rafi Hidayat', 'L'],
            ['Rizka Amelia', 'P'],
            ['Siti Rahmah', 'P'],
            ['Taufik Hidayat', 'L'],
        ];

        $current = DB::table('students')
            ->where('status', 'berhenti')
            ->whereNull('deleted_at')
            ->count();

        $needed = max(0, 20 - $current);

        $number = 0;
        $index = 0;

        foreach ($names as $nameData) {
            if ($number >= $needed) {
                break;
            }

            [$name, $gender] = $nameData;

            if ($index < 5) {
                $grade = 'X';
                $section = 'A';
            } elseif ($index < 10) {
                $grade = 'X';
                $section = 'B';
            } elseif ($index < 15) {
                $grade = 'XI';
                $section = 'A';
            } else {
                $grade = 'XI';
                $section = 'B';
            }

            $class = $this->getClass($grade, $section);

            $this->insertStudent(
                'BRH2026' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                $name,
                $gender,
                $class->id,
                'berhenti'
            );

            $number = DB::table('students')
                ->where('status', 'berhenti')
                ->whereNull('deleted_at')
                ->count() - $current;

            $index++;
        }
    }

    private function addReportPlan(
        int $studentId,
        string $grade,
        string $section,
        string $year,
        string $semester
    ): void {
        $class = $this->getClass($grade, $section);

        $key = implode('|', [
            $class->id,
            $year,
            $semester,
        ]);

        if (!isset($this->plans[$key])) {
            $this->plans[$key] = [
                'class_id' => (int) $class->id,
                'grade' => $grade,
                'section' => $section,
                'year' => $year,
                'semester' => $semester,
                'student_ids' => [],
            ];
        }

        $this->plans[$key]['student_ids'][$studentId] = $studentId;
    }

    private function addStudentReport(
        int $studentId,
        string $grade,
        string $section,
        string $year,
        array $semesters
    ): void {
        foreach ($semesters as $semester) {
            $this->addReportPlan(
                $studentId,
                $grade,
                $section,
                $year,
                $semester
            );
        }
    }

    private function prepareActiveReports(): void
    {
        $students = DB::table('students')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->where('students.status', 'aktif')
            ->whereNull('students.deleted_at')
            ->select(
                'students.id',
                'classes.grade',
                'classes.class_name'
            )
            ->get();

        foreach ($students as $student) {
            $section = $student->class_name;

            if ($student->grade === 'XI') {
                $this->addStudentReport(
                    $student->id,
                    'X',
                    $section,
                    '2025/2026',
                    ['Ganjil', 'Genap']
                );
            }

            if ($student->grade === 'XII') {
                $this->addStudentReport(
                    $student->id,
                    'X',
                    $section,
                    '2024/2025',
                    ['Ganjil', 'Genap']
                );

                $this->addStudentReport(
                    $student->id,
                    'XI',
                    $section,
                    '2025/2026',
                    ['Ganjil', 'Genap']
                );
            }
        }
    }

    private function prepareAlumniReports(): void
    {
        $students = DB::table('students')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->where('students.status', 'alumni')
            ->whereNull('students.deleted_at')
            ->select(
                'students.id',
                'classes.class_name'
            )
            ->get();

        foreach ($students as $student) {
            $id = (int) $student->id;
            $section = $student->class_name;

            $this->ensureHistory($id, 'X', $section, '2023/2024');
            $this->ensureHistory($id, 'XI', $section, '2024/2025');
            $this->ensureHistory($id, 'XII', $section, '2025/2026');

            $this->addStudentReport(
                $id,
                'X',
                $section,
                '2023/2024',
                ['Ganjil', 'Genap']
            );

            $this->addStudentReport(
                $id,
                'XI',
                $section,
                '2024/2025',
                ['Ganjil', 'Genap']
            );

            $this->addStudentReport(
                $id,
                'XII',
                $section,
                '2025/2026',
                ['Ganjil', 'Genap']
            );
        }
    }

    private function prepareStoppedReports(): void
    {
        $students = DB::table('students')
            ->join('classes', 'students.class_id', '=', 'classes.id')
            ->where('students.status', 'berhenti')
            ->whereNull('students.deleted_at')
            ->select(
                'students.id',
                'classes.grade',
                'classes.class_name'
            )
            ->orderBy('students.id')
            ->get();

        foreach ($students as $index => $student) {
            $id = (int) $student->id;
            $grade = $student->grade;
            $section = $student->class_name;

            // Siswa berhenti kelas X.
            // Satu semester untuk kelompok ganjil,
            // dua semester untuk kelompok genap.
            if ($grade === 'X') {
                $this->ensureHistory(
                    $id,
                    'X',
                    $section,
                    '2024/2025',
                    'berhenti'
                );

                $semesters = $index % 2 === 0
                    ? ['Ganjil']
                    : ['Ganjil', 'Genap'];

                $this->addStudentReport(
                    $id,
                    'X',
                    $section,
                    '2024/2025',
                    $semesters
                );
            }

            // Siswa berhenti kelas XI:
            // nilai kelas X lengkap, kemudian kelas XI
            // sesuai semester terakhir.
            if ($grade === 'XI') {
                $this->ensureHistory(
                    $id,
                    'X',
                    $section,
                    '2024/2025'
                );

                $this->ensureHistory(
                    $id,
                    'XI',
                    $section,
                    '2025/2026',
                    'berhenti'
                );

                $this->addStudentReport(
                    $id,
                    'X',
                    $section,
                    '2024/2025',
                    ['Ganjil', 'Genap']
                );

                $semesters = $index % 2 === 0
                    ? ['Ganjil']
                    : ['Ganjil', 'Genap'];

                $this->addStudentReport(
                    $id,
                    'XI',
                    $section,
                    '2025/2026',
                    $semesters
                );
            }
        }
    }

    private function processReportPlans(): void
    {
        $total = count($this->plans);
        $number = 0;

        foreach ($this->plans as $plan) {
            $number++;

            $this->command?->line(
                "Memproses kelompok rapor {$number}/{$total}: "
                . "{$plan['grade']} {$plan['section']} "
                . "{$plan['semester']} {$plan['year']}"
            );

            DB::transaction(function () use ($plan) {
                $this->processOneReportPlan($plan);
            });
        }
    }

    private function processOneReportPlan(array $plan): void
    {
        $class = $this->getClass(
            $plan['grade'],
            $plan['section']
        );

        $students = array_values($plan['student_ids']);

        if (empty($students)) {
            return;
        }

        $settings = DB::table('school_settings')->find(1);

        $principal = $settings && $settings->principal_teacher_id
            ? DB::table('teachers')->find($settings->principal_teacher_id)
            : null;

        $homeroom = $class->homeroom_teacher_id
            ? DB::table('teachers')->find($class->homeroom_teacher_id)
            : null;

        $subjects = DB::table('subjects')
            ->where('grade', $plan['grade'])
            ->orderBy('id')
            ->get();

        foreach ($subjects as $subject) {
            $schedule = DB::table('schedules')
                ->where('class_id', $class->id)
                ->where('subject_id', $subject->id)
                ->first();

            if (!$schedule) {
                continue;
            }

            DB::table('grade_finalizations')->insertOrIgnore([
                'class_id' => $class->id,
                'teacher_id' => $schedule->teacher_id,
                'subject_id' => $subject->id,
                'semester' => $plan['semester'],
                'academic_year' => $plan['year'],
                'status' => 'finalized',
                'finalized_at' => $this->finalizedDate(
                    $plan['year'],
                    $plan['semester']
                ),
                'principal_name' => $principal->name ?? null,
                'principal_nip' => $principal->nip ?? null,
                'homeroom_teacher_name' => $homeroom->name ?? null,
                'homeroom_teacher_nip' => $homeroom->nip ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $finalization = DB::table('grade_finalizations')
                ->where('class_id', $class->id)
                ->where('subject_id', $subject->id)
                ->where('semester', $plan['semester'])
                ->where('academic_year', $plan['year'])
                ->first();

            if (!$finalization || $finalization->status !== 'finalized') {
                continue;
            }

            if ($finalization->teacher_id != $schedule->teacher_id) {
                throw new RuntimeException(
                    "Guru finalisasi tidak sesuai jadwal mata pelajaran {$subject->name}."
                );
            }

            if (
                !$finalization->principal_name
                || !$finalization->homeroom_teacher_name
            ) {
                throw new RuntimeException(
                    "Snapshot tanda tangan belum lengkap pada kelas {$plan['grade']} {$plan['section']}."
                );
            }

            $componentIds = [];
            $weights = [
                'tugas' => 30,
                'uts' => 30,
                'uas' => 40,
            ];

            foreach ($weights as $type => $weight) {
                $component = DB::table('grade_components')
                    ->where('class_id', $class->id)
                    ->where('teacher_id', $schedule->teacher_id)
                    ->where('subject_id', $subject->id)
                    ->where('type', $type)
                    ->where('semester', $plan['semester'])
                    ->where('academic_year', $plan['year'])
                    ->first();

                if (!$component) {
                    $componentId = DB::table('grade_components')->insertGetId([
                        'class_id' => $class->id,
                        'teacher_id' => $schedule->teacher_id,
                        'subject_id' => $subject->id,
                        'name' => $type === 'tugas' ? 'Tugas' : strtoupper($type),
                        'type' => $type,
                        'weight' => $weight,
                        'semester' => $plan['semester'],
                        'academic_year' => $plan['year'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $this->createdComponents++;

                    $component = DB::table('grade_components')
                        ->where('id', $componentId)
                        ->first();
                }

                $componentIds[$type] = (int) $component->id;
            }

            $existingDetails = DB::table('grade_details')
                ->whereIn('grade_component_id', array_values($componentIds))
                ->whereIn('student_id', $students)
                ->get()
                ->keyBy(fn ($row) => $row->grade_component_id . '|' . $row->student_id);

            $detailRows = [];
            $semesterRows = [];

            foreach ($students as $studentId) {
                $weightedTotal = 0;
                $totalWeight = 0;

                foreach ($weights as $type => $weight) {
                    $componentId = $componentIds[$type];
                    $key = $componentId . '|' . $studentId;

                    $score = $this->generatedScore(
                        $studentId,
                        $subject->id,
                        $plan['semester'],
                        $type
                    );

                    if (isset($existingDetails[$key])) {
                        $existing = $existingDetails[$key];

                        if ($existing->score !== null) {
                            $score = (float) $existing->score;
                        }
                    } else {
                        $detailRows[] = [
                            'grade_component_id' => $componentId,
                            'student_id' => $studentId,
                            'score' => $score,
                            'status' => 'completed',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    $weightedTotal += $score * $weight;
                    $totalWeight += $weight;
                }

                if ($totalWeight > 0) {
                    $semesterRows[] = [
                        'grade_finalization_id' => $finalization->id,
                        'student_id' => $studentId,
                        'final_score' => round(
                            $weightedTotal / $totalWeight,
                            2
                        ),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            foreach (array_chunk($detailRows, 300) as $chunk) {
                $finalizationBefore = DB::table('grade_finalizations')
                    ->where('class_id', $class->id)
                    ->where('subject_id', $subject->id)
                    ->where('semester', $plan['semester'])
                    ->where('academic_year', $plan['year'])
                    ->exists();

                DB::table('grade_details')->insertOrIgnore($chunk);
                $this->createdDetails += count($chunk);

                if (!$finalizationBefore) {
                    $this->createdFinalizations++;
                }
            }

            foreach (array_chunk($semesterRows, 300) as $chunk) {
                DB::table('student_semester_grades')->insertOrIgnore($chunk);
                $this->createdSemesterGrades += count($chunk);
            }

        }
    }

    private function generatedScore(
        int $studentId,
        int $subjectId,
        string $semester,
        string $type
    ): float {
        $seed = crc32(
            "{$studentId}-{$subjectId}-{$semester}-{$type}"
        );

        return round(65 + (($seed % 3501) / 100), 2);
    }

    private function finalizedDate(
        string $year,
        string $semester
    ): string {
        [$startYear, $endYear] = explode('/', $year);

        return $semester === 'Ganjil'
            ? "{$startYear}-12-20 10:00:00"
            : "{$endYear}-06-20 10:00:00";
    }
}