<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\Subject;
use App\Models\GradeComponent;
use App\Models\GradeDetail;
use App\Models\GradeFinalization;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GradeFinalizationSnapshotTest extends TestCase
{
    use RefreshDatabase;

    public function test_signatory_identity_is_saved_as_snapshot_when_grades_are_finalized(): void
    {
        // 1. Buat akun dan data guru pengampu
        $subjectTeacherUser = User::create([
            'name' => 'Guru Pengampu',
            'email' => 'pengampu@example.com',
            'password' => 'password',
            'role' => 'guru',
        ]);

        $subjectTeacher = Teacher::create([
            'user_id' => $subjectTeacherUser->id,
            'nip' => '198001010001',
            'name' => 'Guru Pengampu',
        ]);

        // 2. Buat kepala sekolah
        $principalUser = User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepala@example.com',
            'password' => 'password',
            'role' => 'guru',
        ]);

        $principal = Teacher::create([
            'user_id' => $principalUser->id,
            'nip' => '197001010001',
            'name' => 'Dr. Kepala Sekolah',
        ]);

        // 3. Buat wali kelas
        $homeroomUser = User::create([
            'name' => 'Wali Kelas',
            'email' => 'walikelas@example.com',
            'password' => 'password',
            'role' => 'guru',
        ]);

        $homeroomTeacher = Teacher::create([
            'user_id' => $homeroomUser->id,
            'nip' => '198501010001',
            'name' => 'Guru Wali Kelas',
        ]);

        // 4. Simpan pengaturan kepala sekolah
        SchoolSetting::create([
            'principal_teacher_id' => $principal->id,
        ]);

        // 5. Buat kelas.
        // Kolom name dan grade_level berasal dari migration awal.
        $classId = DB::table('classes')->insertGetId([
            'name' => 'X-A',
            'grade_level' => 'X',
            'class_name' => 'X-A',
            'grade' => 'X',
            'academic_year' => '2026/2027',
            'homeroom_teacher_id' => $homeroomTeacher->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $schoolClass = SchoolClass::findOrFail($classId);

        // 6. Buat mata pelajaran
        $subject = Subject::create([
            'name' => 'Matematika',
            'code' => 'MTK',
            'description' => 'Mata pelajaran Matematika',
        ]);

        // 7. Buat siswa aktif
        $student = Student::create([
            'class_id' => $schoolClass->id,
            'nis' => '20260001',
            'name' => 'Siswa Pengujian',
            'status' => 'aktif',
        ]);

        // 8. Buat komponen UTS dan UAS
        $uts = GradeComponent::create([
            'class_id' => $schoolClass->id,
            'teacher_id' => $subjectTeacher->id,
            'subject_id' => $subject->id,
            'name' => 'Ujian Tengah Semester',
            'type' => 'uts',
            'weight' => 40,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
        ]);

        $uas = GradeComponent::create([
            'class_id' => $schoolClass->id,
            'teacher_id' => $subjectTeacher->id,
            'subject_id' => $subject->id,
            'name' => 'Ujian Akhir Semester',
            'type' => 'uas',
            'weight' => 60,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
        ]);

        // 9. Masukkan nilai siswa
        GradeDetail::create([
            'grade_component_id' => $uts->id,
            'student_id' => $student->id,
            'score' => 80,
            'status' => 'completed',
        ]);

        GradeDetail::create([
            'grade_component_id' => $uas->id,
            'student_id' => $student->id,
            'score' => 90,
            'status' => 'completed',
        ]);

        // 10. Jalankan finalisasi sebagai guru pengampu
        $response = $this->actingAs($subjectTeacherUser)
            ->post(route('guru.grades.finalize', $uts->id));

        $response->assertRedirect(route('guru.grades.index'));

        // 11. Pastikan snapshot identitas tersimpan
        $finalization = GradeFinalization::where([
            'class_id' => $schoolClass->id,
            'subject_id' => $subject->id,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
        ])->firstOrFail();

        $this->assertSame(
            'Dr. Kepala Sekolah',
            $finalization->principal_name
        );

        $this->assertSame(
            '197001010001',
            $finalization->principal_nip
        );

        $this->assertSame(
            'Guru Wali Kelas',
            $finalization->homeroom_teacher_name
        );

        $this->assertSame(
            '198501010001',
            $finalization->homeroom_teacher_nip
        );

        // 12. Pastikan nilai akhir siswa berhasil dihitung.
        $semesterGrade = $finalization->studentGrades()
            ->where('student_id', $student->id)
            ->firstOrFail();

        $this->assertEquals(86.00, (float) $semesterGrade->final_score);

        // 13. Ubah data kepala sekolah dan wali kelas.
        $principal->update([
            'name' => 'Kepala Sekolah Baru',
            'nip' => '197001010099',
        ]);

        $homeroomTeacher->update([
            'name' => 'Wali Kelas Baru',
            'nip' => '198501010099',
        ]);

        // 14. Pastikan snapshot arsip tidak ikut berubah.
        $finalization->refresh();

        $this->assertSame(
            'Dr. Kepala Sekolah',
            $finalization->principal_name
        );

        $this->assertSame(
            '197001010001',
            $finalization->principal_nip
        );

        $this->assertSame(
            'Guru Wali Kelas',
            $finalization->homeroom_teacher_name
        );

        $this->assertSame(
            '198501010001',
            $finalization->homeroom_teacher_nip
        );
    }
}