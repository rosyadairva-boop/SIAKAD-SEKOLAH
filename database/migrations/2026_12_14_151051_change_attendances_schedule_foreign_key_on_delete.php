<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign('attendances_schedule_id_foreign');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreign('schedule_id')
                  ->references('id')
                  ->on('schedules')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign('attendances_schedule_id_foreign');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreign('schedule_id')
                  ->references('id')
                  ->on('schedules')
                  ->restrictOnDelete();
        });
    }
};