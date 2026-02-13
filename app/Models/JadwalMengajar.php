<?php
// app/Models/JadwalMengajar.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalMengajar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'guru_id',
        'kelas_id',
        'mata_pelajaran',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tahun_ajaran',
        'semester',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function kegiatanMengajars()
    {
        return $this->hasMany(KegiatanMengajar::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByGuru($query, $guruId)
    {
        return $query->where('guru_id', $guruId);
    }

    public function scopeByHari($query, $hari)
    {
        return $query->where('hari', $hari);
    }

    public function scopeCurrentPeriod($query, $tahunAjaran, $semester)
    {
        return $query->where('tahun_ajaran', $tahunAjaran)
                     ->where('semester', $semester);
    }
}