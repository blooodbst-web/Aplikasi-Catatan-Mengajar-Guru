<?php
// database/migrations/xxxx_create_kehadiran_siswas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehadiran_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_mengajar_id')->constrained('kegiatan_mengajars')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa'])->default('Hadir');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            $table->index('kegiatan_mengajar_id');
            $table->index('siswa_id');
            $table->unique(['kegiatan_mengajar_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadiran_siswas');
    }
};