<?php
// app/Models/Kelas.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kelas extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'jurusan',
        'wali_kelas_id',
        'kapasitas',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    // Relationships
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }

    public function jadwalMengajars()
    {
        return $this->hasMany(JadwalMengajar::class);
    }

    public function kegiatanMengajars()
    {
        return $this->hasMany(KegiatanMengajar::class);
    }

    // Accessors
    public function getJumlahSiswaAttribute()
    {
        return $this->siswas()->count();
    }

    // Scopes
    public function scopeByTingkat($query, $tingkat)
    {
        return $query->where('tingkat', $tingkat);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('nama_kelas', 'like', "%{$search}%");
    }
}