<?php
// app/Providers/AuthServiceProvider.php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // Anda bisa menambahkan policies di sini nanti
    ];

    public function boot(): void
    {
        // Gate untuk menghapus log (hanya admin)
        Gate::define('delete_logs', function (User $user) {
            return $user->role === 'admin';
        });

        // Gate untuk menghapus semua log (admin dengan izin khusus)
        Gate::define('delete_all_logs', function (User $user) {
            // Anda bisa menambahkan kondisi tambahan di sini
            // Misalnya, hanya admin tertentu yang bisa hapus semua
            return $user->role === 'admin';
        });
    }
}