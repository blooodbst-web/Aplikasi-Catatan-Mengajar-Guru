<?php
// database/migrations/xxxx_create_kelas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 50); // Contoh: "X IPA 1"
            $table->enum('tingkat', ['X', 'XI', 'XII']);
            $table->string('jurusan', 50)->nullable(); // IPA, IPS, Bahasa
            $table->foreignId('wali_kelas_id')->nullable()->constrained('gurus')->onDelete('set null');
            $table->integer('kapasitas')->default(36);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('nama_kelas');
            $table->index('tingkat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};