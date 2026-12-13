<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\StudentClassHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminStudentUpdateTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $admin = User::create([
            'name' => 'Admin Pengujian',
            'email' => 'admin-test@example.com',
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

    private function createStudent(SchoolClass $class): Student
    {
        $student = Student::create([
            'class_id' => $class->id,
            'nis' => '20260001',
            'name' => 'Siswa Pengujian',
            'gender' => 'L',
            'status' => 'aktif',
        ]);

        StudentClassHistory::create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'grade_level' => $class->grade,
            'academic_year' => $class->academic_year,
            'status' => 'berlangsung',
            'started_at' => now()->toDateString(),
        ]);

        return $student;
    }

    private function studentUpdateData(
        Student $student,
        SchoolClass $class,
        string $status = 'aktif'
    ): array {
        return [
            'nis' => $student->nis,
            'name' => $student->name,
            'gender' => $student->gender,
            'birth_date' => null,
            'address' => null,
            'class_id' => $class->id,
            'status' => $status,
        ];
    }

    public function test_admin_can_move_active_student_through_edit_form(): void
    {
        $this->createAdmin();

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

        $response = $this->put(
            route('admin.students.update', $student),
            $this->studentUpdateData($student, $destination)
        );

        $response->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'class_id' => $destination->id,
        ]);

        $this->assertDatabaseHas('student_class_histories', [
            'student_id' => $student->id,
            'class_id' => $source->id,
            'status' => 'selesai',
        ]);

        $this->assertDatabaseHas('student_class_histories', [
            'student_id' => $student->id,
            'class_id' => $destination->id,
            'status' => 'berlangsung',
        ]);
    }

    public function test_admin_can_change_active_student_status_to_stopped(): void
    {
        $this->createAdmin();

        $class = $this->createSchoolClass(
            'X-A',
            'X',
            '2026/2027'
        );

        $student = $this->createStudent($class);

        $data = $this->studentUpdateData(
            $student,
            $class,
            'berhenti'
        );

        $response = $this->put(
            route('admin.students.update', $student),
            $data
        );

        $response->assertRedirect(route('admin.students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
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
    }

    public function test_admin_cannot_move_inactive_student_through_edit_form(): void
    {
        $this->createAdmin();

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

        $student->update([
            'status' => 'berhenti',
        ]);

        StudentClassHistory::where('student_id', $student->id)
            ->update([
                'status' => 'berhenti',
                'ended_at' => now()->toDateString(),
            ]);

        $response = $this->put(
            route('admin.students.update', $student),
            $this->studentUpdateData($student, $destination, 'berhenti')
        );

        $response->assertSessionHasErrors('class_id');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'class_id' => $source->id,
            'status' => 'berhenti',
        ]);

        $this->assertDatabaseMissing('student_class_histories', [
            'student_id' => $student->id,
            'class_id' => $destination->id,
        ]);
    }
}