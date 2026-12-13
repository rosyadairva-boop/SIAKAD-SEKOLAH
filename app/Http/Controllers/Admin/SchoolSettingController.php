<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolSettingController extends Controller
{
    /**
     * Menampilkan pengaturan kepala sekolah dan wali kelas.
     */
    public function index()
    {
        $teachers = Teacher::orderBy('name')->get();

        $classes = SchoolClass::with('homeroomTeacher')
            ->orderBy('academic_year')
            ->orderBy('grade')
            ->orderBy('class_name')
            ->get();

        $setting = SchoolSetting::with('principal')
            ->find(1);

        return view('admin.school-settings.index', compact(
            'teachers',
            'classes',
            'setting'
        ));
    }

    /**
     * Menyimpan pengaturan kepala sekolah dan wali kelas.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'principal_teacher_id' => [
                'nullable',
                'exists:teachers,id',
            ],

            'homeroom_teacher_ids' => [
                'sometimes',
                'array',
            ],

            'homeroom_teacher_ids.*' => [
                'nullable',
                'exists:teachers,id',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            SchoolSetting::updateOrCreate(
                ['id' => 1],
                [
                    'principal_teacher_id' =>
                        $validated['principal_teacher_id'] ?? null,
                ]
            );

            $homeroomTeachers =
                $validated['homeroom_teacher_ids'] ?? [];

            $classes = SchoolClass::all();

            foreach ($classes as $schoolClass) {
                if (array_key_exists(
                    $schoolClass->id,
                    $homeroomTeachers
                )) {
                    $schoolClass->update([
                        'homeroom_teacher_id' =>
                            $homeroomTeachers[$schoolClass->id] ?: null,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.school-settings.index')
            ->with('success', 'Pengaturan sekolah berhasil disimpan.');
    }
}