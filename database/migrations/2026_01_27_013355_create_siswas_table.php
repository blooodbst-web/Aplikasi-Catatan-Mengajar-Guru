<?php
// database/migrations/xxxx_create_siswas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 50)->unique();
            $table->string('nisn', 50)->unique()->nullable();
            $table->string('nama', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('restrict');
            $table->date('tanggal_lahir')->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_ortu', 100)->nullable();
            $table->string('no_hp_ortu', 20)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('nis');
            $table->index('nisn');
            $table->index('kelas_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};