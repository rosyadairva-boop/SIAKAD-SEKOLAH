<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            // user_id dan nip sudah dibuat pada migration awal.
            // name dibuat pada migration add_academic_fields_to_teachers.
        });
    }

    public function down(): void
    {
        // Tidak menghapus kolom yang dimiliki migration sebelumnya.
    }
};