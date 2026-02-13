<?php
// database/seeders/JadwalMengajarSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JadwalMengajar;
use App\Models\Guru;
use App\Models\Kelas;

class JadwalMengajarSeeder extends Seeder
{
    public function run(): void
    {
        $guru1 = Guru::where('nip', '197501012000121001')->first();
        $guru2 = Guru::where('nip', '198003152005012001')->first();
        $guru3 = Guru::where('nip', '198505202010011002')->first();

        $kelas1 = Kelas::where('nama_kelas', 'X IPA 1')->first();
        $kelas2 = Kelas::where('nama_kelas', 'X IPA 2')->first();

        $jadwals = [
            // Guru 1 - Matematika
            [
                'guru_id' => $guru1->id,
                'kelas_id' => $kelas1->id,
                'mata_pelajaran' => 'Matematika',
                'hari' => 'Senin',
                'jam_mulai' => '07:00',
                'jam_selesai' => '08:30',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil',
                'is_active' => true,
            ],
            [
                'guru_id' => $guru1->id,
                'kelas_id' => $kelas2->id,
                'mata_pelajaran' => 'Matematika',
                'hari' => 'Selasa',
                'jam_mulai' => '09:00',
                'jam_selesai' => '10:30',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil',
                'is_active' => true,
            ],

            // Guru 2 - Bahasa Indonesia
            [
                'guru_id' => $guru2->id,
                'kelas_id' => $kelas1->id,
                'mata_pelajaran' => 'Bahasa Indonesia',
                'hari' => 'Rabu',
                'jam_mulai' => '07:00',
                'jam_selesai' => '08:30',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil',
                'is_active' => true,
            ],
            [
                'guru_id' => $guru2->id,
                'kelas_id' => $kelas2->id,
                'mata_pelajaran' => 'Bahasa Indonesia',
                'hari' => 'Kamis',
                'jam_mulai' => '10:30',
                'jam_selesai' => '12:00',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil',
                'is_active' => true,
            ],

            // Guru 3 - Fisika
            [
                'guru_id' => $guru3->id,
                'kelas_id' => $kelas1->id,
                'mata_pelajaran' => 'Fisika',
                'hari' => 'Jumat',
                'jam_mulai' => '07:00',
                'jam_selesai' => '09:00',
                'tahun_ajaran' => '2024/2025',
                'semester' => 'Ganjil',
                'is_active' => true,
            ],
        ];

        foreach ($jadwals as $jadwal) {
            JadwalMengajar::create($jadwal);
        }
    }
}