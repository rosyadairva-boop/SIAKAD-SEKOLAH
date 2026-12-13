<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('agenda_akademik')) return;

        Schema::create('agenda_akademik', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('judul', 150);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_akademik');
    }
};