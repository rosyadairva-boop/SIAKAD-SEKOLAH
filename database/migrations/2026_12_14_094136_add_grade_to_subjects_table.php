<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('grade', 3)->nullable()->after('code');
        });

        // Pastikan ketiga data lama masih tersedia.
        foreach ([1, 2, 3] as $id) {
            if (!DB::table('subjects')->where('id', $id)->exists()) {
                throw new RuntimeException(
                    "Mata pelajaran dengan ID {$id} tidak ditemukan."
                );
            }
        }

        // Menetapkan tingkat berdasarkan hasil pemeriksaan data.
        DB::table('subjects')->where('id', 1)->update([
            'grade' => 'XII',
        ]);

        DB::table('subjects')->where('id', 2)->update([
            'grade' => 'X',
        ]);

        DB::table('subjects')->where('id', 3)->update([
            'grade' => 'XII',
        ]);

        Schema::table('subjects', function (Blueprint $table) {
            $table->string('grade', 3)->nullable(false)->change();

            // Menghapus unique code yang sebelumnya berlaku global.
            $table->dropUnique('subjects_code_unique');

            // Kode harus unik dalam tingkat kelas yang sama.
            $table->unique(
                ['code', 'grade'],
                'subjects_code_grade_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropUnique('subjects_code_grade_unique');
            $table->unique('code', 'subjects_code_unique');
            $table->dropColumn('grade');
        });
    }
};