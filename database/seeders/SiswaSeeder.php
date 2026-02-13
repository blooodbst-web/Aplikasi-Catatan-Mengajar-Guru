<?php
// database/seeders/SiswaSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelas1 = Kelas::where('nama_kelas', 'X IPA 1')->first();
        $kelas2 = Kelas::where('nama_kelas', 'X IPA 2')->first();

        $siswas = [
            // Kelas X IPA 1
            [
                'nis' => '2024001',
                'nisn' => '0012345678',
                'nama' => 'Andi Pratama',
                'jenis_kelamin' => 'L',
                'kelas_id' => $kelas1->id,
                'tanggal_lahir' => '2008-05-10',
                'tempat_lahir' => 'Surakarta',
                'alamat' => 'Jl. Slamet Riyadi No. 1',
                'nama_ortu' => 'Bapak Joko',
                'no_hp_ortu' => '081234560001',
            ],
            [
                'nis' => '2024002',
                'nisn' => '0012345679',
                'nama' => 'Dewi Lestari',
                'jenis_kelamin' => 'P',
                'kelas_id' => $kelas1->id,
                'tanggal_lahir' => '2008-06-15',
                'tempat_lahir' => 'Surakarta',
                'alamat' => 'Jl. Ahmad Yani No. 5',
                'nama_ortu' => 'Ibu Sri',
                'no_hp_ortu' => '081234560002',
            ],
            [
                'nis' => '2024003',
                'nisn' => '0012345680',
                'nama' => 'Rizki Ramadan',
                'jenis_kelamin' => 'L',
                'kelas_id' => $kelas1->id,
                'tanggal_lahir' => '2008-03-20',
                'tempat_lahir' => 'Surakarta',
                'alamat' => 'Jl. Veteran No. 12',
                'nama_ortu' => 'Bapak Ahmad',
                'no_hp_ortu' => '081234560003',
            ],
            
            // Kelas X IPA 2
            [
                'nis' => '2024004',
                'nisn' => '0012345681',
                'nama' => 'Siti Nurhaliza',
                'jenis_kelamin' => 'P',
                'kelas_id' => $kelas2->id,
                'tanggal_lahir' => '2008-07-25',
                'tempat_lahir' => 'Surakarta',
                'alamat' => 'Jl. Gatot Subroto No. 8',
                'nama_ortu' => 'Ibu Dewi',
                'no_hp_ortu' => '081234560004',
            ],
            [
                'nis' => '2024005',
                'nisn' => '0012345682',
                'nama' => 'Budi Setiawan',
                'jenis_kelamin' => 'L',
                'kelas_id' => $kelas2->id,
                'tanggal_lahir' => '2008-04-18',
                'tempat_lahir' => 'Surakarta',
                'alamat' => 'Jl. Jendral Sudirman No. 15',
                'nama_ortu' => 'Bapak Hadi',
                'no_hp_ortu' => '081234560005',
            ],
        ];

        foreach ($siswas as $siswa) {
            Siswa::create($siswa);
        }
    }
}