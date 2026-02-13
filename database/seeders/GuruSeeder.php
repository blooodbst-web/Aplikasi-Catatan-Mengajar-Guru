<?php
// database/seeders/GuruSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;
use App\Models\User;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $gurus = [
            [
                'user_id' => User::where('email', 'budi@gmail.com')->first()->id,
                'nip' => '197501012000121001',
                'nama' => 'Budi Santoso',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 10, Surakarta',
            ],
            [
                'user_id' => User::where('email', 'siti@gmail.com')->first()->id,
                'nip' => '198003152005012001',
                'nama' => 'Siti Aminah',
                'jenis_kelamin' => 'P',
                'no_hp' => '081234567891',
                'alamat' => 'Jl. Sudirman No. 20, Surakarta',
            ],
            [
                'user_id' => User::where('email', 'ahmad@gmail.com')->first()->id,
                'nip' => '198505202010011002',
                'nama' => 'Ahmad Dahlan',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567892',
                'alamat' => 'Jl. Diponegoro No. 30, Surakarta',
            ],
        ];

        foreach ($gurus as $guru) {
            Guru::create($guru);
        }
    }
}