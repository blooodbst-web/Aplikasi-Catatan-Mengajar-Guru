<?php
// app/Models/KehadiranSiswa.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KehadiranSiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_mengajar_id',
        'siswa_id',
        'status',
        'keterangan',
    ];

    // Relationships
    public function kegiatanMengajar()
    {
        return $this->belongsTo(KegiatanMengajar::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Scopes
    public function scopeHadir($query)
    {
        return $query->where('status', 'Hadir');
    }

    public function scopeTidakHadir($query)
    {
        return $query->whereIn('status', ['Izin', 'Sakit', 'Alpa']);
    }
}