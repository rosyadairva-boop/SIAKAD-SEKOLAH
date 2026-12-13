<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom students sudah dibuat pada migration create_students_table.
    }

    public function down(): void
    {
        // Tidak menghapus kolom karena dimiliki migration create_students_table.
    }
};