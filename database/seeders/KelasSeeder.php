<?php
// database/seeders/KelasSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Guru;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $guru1 = Guru::where('nip', '197501012000121001')->first();
        $guru2 = Guru::where('nip', '198003152005012001')->first();

        $kelasList = [
            [
                'nama_kelas' => 'X IPA 1',
                'tingkat' => 'X',
                'jurusan' => 'IPA',
                'wali_kelas_id' => $guru1->id,
                'kapasitas' => 36,
            ],
            [
                'nama_kelas' => 'X IPA 2',
                'tingkat' => 'X',
                'jurusan' => 'IPA',
                'wali_kelas_id' => $guru2->id,
                'kapasitas' => 36,
            ],
            [
                'nama_kelas' => 'XI IPA 1',
                'tingkat' => 'XI',
                'jurusan' => 'IPA',
                'wali_kelas_id' => null,
                'kapasitas' => 36,
            ],
            [
                'nama_kelas' => 'XII IPA 1',
                'tingkat' => 'XII',
                'jurusan' => 'IPA',
                'wali_kelas_id' => null,
                'kapasitas' => 36,
            ],
        ];

        foreach ($kelasList as $kelas) {
            Kelas::create($kelas);
        }
    }
}