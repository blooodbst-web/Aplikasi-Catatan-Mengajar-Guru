<?php
// app/Repositories/LogAktivitasRepository.php

namespace App\Repositories;

use App\Models\LogAktivitas;
use Illuminate\Http\Request; // TAMBAHKAN INI
use Illuminate\Pagination\LengthAwarePaginator;

class LogAktivitasRepository
{
    protected $model;
    protected $request; // TAMBAHKAN INI

    public function __construct(LogAktivitas $model, Request $request) // TAMBAHKAN Request $request
    {
        $this->model = $model;
        $this->request = $request; // TAMBAHKAN INI
    }

    public function getAllPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return $this->model->with('user')
            ->whereNull('deleted_at')
            ->latest('created_at')
            ->paginate($perPage);
    }

    public function getByUser(int $userId, int $limit = 10)
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    public function getRecent(int $limit = 10)
    {
        return $this->model->with('user')
            ->whereNull('deleted_at')
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }

    // Jika Anda ingin metode getRecent dengan parameter days
    public function getRecentByDays(int $days = 7)
    {
        return $this->model->with('user')
            ->whereNull('deleted_at')
            ->where('created_at', '>=', now()->subDays($days))
            ->latest('created_at')
            ->get();
    }

    public function create(array $data): LogAktivitas
    {
        return $this->model->create(array_merge($data, [
            'ip_address' => $this->request->ip(), // GUNAKAN $this->request->ip()
            'user_agent' => $this->request->userAgent(), // GUNAKAN $this->request->userAgent()
            'created_at' => now(),
        ]));
    }

    public function log(int $userId, string $aktivitas, ?string $deskripsi = null): LogAktivitas
    {
        return $this->create([
            'user_id' => $userId,
            'aktivitas' => $aktivitas,
            'deskripsi' => $deskripsi,
        ]);
    }

    // Method baru untuk dashboard
    public function getRecentForDashboard(int $limit = 10)
    {
        return $this->model->with('user')
            ->whereNull('deleted_at')
            ->latest('created_at')
            ->limit($limit)
            ->get();
    }
}