<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Guru 1
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'is_active' => true,
        ]);

        // Guru 2
        User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'is_active' => true,
        ]);

        // Guru 3
        User::create([
            'name' => 'Ahmad Dahlan',
            'email' => 'ahmad@gmail.com',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
            'is_active' => true,
        ]);
    }
}