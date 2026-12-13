<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grade_finalizations', function (Blueprint $table) {
            $table->string('principal_name')->nullable();
            $table->string('principal_nip', 50)->nullable();

            $table->string('homeroom_teacher_name')->nullable();
            $table->string('homeroom_teacher_nip', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('grade_finalizations', function (Blueprint $table) {
            $table->dropColumn([
                'principal_name',
                'principal_nip',
                'homeroom_teacher_name',
                'homeroom_teacher_nip',
            ]);
        });
    }
};