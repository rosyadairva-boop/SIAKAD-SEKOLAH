<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentClassHistory;
use App\Services\StudentClassHistoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentClassHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function createSchoolClass(
        string $name,
        string $grade,
        string $academicYear
    ): SchoolClass {
        $id = DB::table('classes')->insertGetId([
            'name' => $name,
            'grade_level' => $grade,
            'class_name' => $name,
            'grade' => $grade,
            'academic_year' => $academicYear,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return SchoolClass::findOrFail($id);
    }

    private function createStudent(SchoolClass $class): Student
    {
        return Student::create([
            'class_id' => $class->id,
            'nis' => '20260001',
            'name' => 'Siswa Pengujian',
            'gender' => 'L',
            'status' => 'aktif',
        ]);
    }

    public function test_initial_history_is_created_for_new_student(): void
    {
        $class = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $student = $this->createStudent($class);

        app(StudentClassHistoryService::class)
            ->createInitialHistory($student);

        $this->assertDatabaseHas('student_class_histories', [
            'student_id' => $student->id,
            'class_id' => $class->id,
            'grade_level' => 'X',
            'academic_year' => '2026/2027',
            'status' => 'berlangsung',
            'ended_at' => null,
        ]);

        $this->assertDatabaseCount('student_class_histories', 1);
    }

    public function test_moving_student_closes_old_history_and_creates_new_history(): void
    {
        $source = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $destination = $this->createSchoolClass(
            'XI-A',
            'XI',
            '2027/2028'
        );

        $student = $this->createStudent($source);

        $service = app(StudentClassHistoryService::class);

        $service->createInitialHistory($student);
        $service->moveStudent($student, $destination);

        $this->assertDatabaseHas('student_class_histories', [
            'student_id' => $student->id,
            'class_id' => $source->id,
            'status' => 'selesai',
        ]);

        $this->assertDatabaseHas('student_class_histories', [
            'student_id' => $student->id,
            'class_id' => $destination->id,
            'grade_level' => 'XI',
            'academic_year' => '2027/2028',
            'status' => 'berlangsung',
            'ended_at' => null,
        ]);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'class_id' => $destination->id,
        ]);

        $this->assertDatabaseCount('student_class_histories', 2);
    }

    public function test_changing_student_status_to_stopped_closes_active_history(): void
    {
        $class = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $student = $this->createStudent($class);

        $service = app(StudentClassHistoryService::class);

        $service->createInitialHistory($student);

        $service->synchronizeStatus($student, 'berhenti');

        $student->update([
            'status' => 'berhenti',
        ]);

        $this->assertDatabaseHas('student_class_histories', [
            'student_id' => $student->id,
            'class_id' => $class->id,
            'status' => 'berhenti',
        ]);

        $this->assertDatabaseMissing('student_class_histories', [
            'student_id' => $student->id,
            'status' => 'berlangsung',
        ]);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'status' => 'berhenti',
        ]);
    }
}