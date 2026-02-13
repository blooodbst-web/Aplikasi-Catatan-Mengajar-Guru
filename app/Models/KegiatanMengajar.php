<?php
// app/Models/KegiatanMengajar.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KegiatanMengajar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'jadwal_mengajar_id',
        'guru_id',
        'kelas_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'materi',
        'deskripsi_kegiatan',
        'metode_pembelajaran',
        'catatan',
        'dokumentasi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    // Relationships
    public function jadwalMengajar()
    {
        return $this->belongsTo(JadwalMengajar::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function kehadiranSiswas()
    {
        return $this->hasMany(KehadiranSiswa::class);
    }

    // Accessors
    public function getJumlahHadirAttribute()
    {
        return $this->kehadiranSiswas()->where('status', 'Hadir')->count();
    }

    public function getJumlahTidakHadirAttribute()
    {
        return $this->kehadiranSiswas()->whereIn('status', ['Izin', 'Sakit', 'Alpa'])->count();
    }

    // Scopes
    public function scopeByGuru($query, $guruId)
    {
        return $query->where('guru_id', $guruId);
    }

    public function scopeByTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal', $tanggal);
    }

    public function scopeByBulan($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal', $bulan)
                     ->whereYear('tanggal', $tahun);
    }
}