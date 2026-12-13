<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\StudentClassHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminStudentHistoryDatesTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::create([
            'name' => 'Admin Pengujian',
            'email' => 'admin-history@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        return $admin;
    }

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

    private function createStudent(
        SchoolClass $class,
        string $nis
    ): Student {
        return Student::create([
            'class_id' => $class->id,
            'nis' => $nis,
            'name' => 'Siswa Pengujian',
            'gender' => 'L',
            'status' => 'aktif',
        ]);
    }

    private function createHistory(
        Student $student,
        SchoolClass $class,
        string $status = 'berlangsung'
    ): StudentClassHistory {
        return StudentClassHistory::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'grade_level' => $class->grade,
            'academic_year' => $class->academic_year,
            'status' => $status,
            'started_at' => null,
            'ended_at' => null,
        ]);
    }

    public function test_admin_can_update_student_history_dates(): void
    {
        $this->createAdmin();

        $class = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $student = $this->createStudent($class, '20260001');

        $history = $this->createHistory(
            $student,
            $class,
            'selesai'
        );

        $response = $this->put(
            route('admin.students.histories.dates.update', [
                'student' => $student->id,
                'history' => $history->id,
            ]),
            [
                'started_at' => '2026-07-13',
                'ended_at' => '2027-06-20',
            ]
        );

        $response->assertRedirect(
            route('admin.students.show', $student)
        );

        $this->assertDatabaseHas('student_class_histories', [
            'id' => $history->id,
            'started_at' => '2026-07-13 00:00:00',
            'ended_at' => '2027-06-20 00:00:00',
            'status' => 'selesai',
        ]);
    }

    public function test_admin_cannot_set_end_date_before_start_date(): void
    {
        $this->createAdmin();

        $class = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $student = $this->createStudent($class, '20260002');

        $history = $this->createHistory(
            $student,
            $class,
            'selesai'
        );

        $response = $this->from(
            route('admin.students.show', $student)
        )->put(
            route('admin.students.histories.dates.update', [
                'student' => $student->id,
                'history' => $history->id,
            ]),
            [
                'started_at' => '2027-06-20',
                'ended_at' => '2026-07-13',
            ]
        );

        $response->assertSessionHasErrors('ended_at');

        $this->assertDatabaseHas('student_class_histories', [
            'id' => $history->id,
            'started_at' => null,
            'ended_at' => null,
        ]);
    }

    public function test_admin_cannot_update_another_students_history(): void
    {
        $this->createAdmin();

        $class = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $studentOne = $this->createStudent($class, '20260003');
        $studentTwo = $this->createStudent($class, '20260004');

        $history = $this->createHistory(
            $studentTwo,
            $class,
            'selesai'
        );

        $response = $this->put(
            route('admin.students.histories.dates.update', [
                'student' => $studentOne->id,
                'history' => $history->id,
            ]),
            [
                'started_at' => '2026-07-13',
                'ended_at' => '2027-06-20',
            ]
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('student_class_histories', [
            'id' => $history->id,
            'started_at' => null,
            'ended_at' => null,
        ]);
    }

    public function test_teacher_cannot_update_student_history_dates(): void
    {
        $teacher = User::create([
            'name' => 'Guru Pengujian',
            'email' => 'guru-history@example.com',
            'password' => 'password',
            'role' => 'guru',
        ]);

        $this->actingAs($teacher);

        $class = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $student = $this->createStudent($class, '20260005');

        $history = $this->createHistory(
            $student,
            $class,
            'selesai'
        );

        $response = $this->put(
            route('admin.students.histories.dates.update', [
                'student' => $student->id,
                'history' => $history->id,
            ]),
            [
                'started_at' => '2026-07-13',
                'ended_at' => '2027-06-20',
            ]
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('student_class_histories', [
            'id' => $history->id,
            'started_at' => null,
            'ended_at' => null,
        ]);
    }
}