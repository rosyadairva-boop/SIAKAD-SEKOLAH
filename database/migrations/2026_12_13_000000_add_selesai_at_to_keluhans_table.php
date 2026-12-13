<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('keluhans') && ! Schema::hasColumn('keluhans', 'selesai_at')) {
            Schema::table('keluhans', function (Blueprint $table) {
                // Kosong = belum ditangani. Terisi = waktu pesan ditandai selesai.
                $table->timestamp('selesai_at')->nullable()->after('pesan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('keluhans', 'selesai_at')) {
            Schema::table('keluhans', function (Blueprint $table) {
                $table->dropColumn('selesai_at');
            });
        }
    }
};