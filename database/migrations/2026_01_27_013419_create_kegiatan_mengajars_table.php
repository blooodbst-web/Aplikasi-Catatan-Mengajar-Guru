<?php
// database/migrations/xxxx_create_kegiatan_mengajars_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan_mengajars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_mengajar_id')->constrained('jadwal_mengajars')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('gurus')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('materi', 255);
            $table->text('deskripsi_kegiatan');
            $table->string('metode_pembelajaran', 100)->nullable(); // Ceramah, Diskusi, Praktik, dll
            $table->text('catatan')->nullable();
            $table->string('dokumentasi')->nullable(); // Path foto kegiatan
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['guru_id', 'tanggal']);
            $table->index(['kelas_id', 'tanggal']);
            $table->index('jadwal_mengajar_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_mengajars');
    }
};