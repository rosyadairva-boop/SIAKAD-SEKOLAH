<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom subjects sudah dibuat pada migration create_subjects_table.
    }

    public function down(): void
    {
        // Tidak menghapus kolom milik migration create_subjects_table.
    }
};