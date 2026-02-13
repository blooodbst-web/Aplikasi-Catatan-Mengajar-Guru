<?php
// app/Repositories/GuruRepository.php

namespace App\Repositories;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class GuruRepository
{
    public function __construct(
        protected Guru $model,
        protected User $userModel
    ) {}

    public function getAllPaginated(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return $this->model->with('user')
            ->when($search, function ($query) use ($search) {
                $query->search($search);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return $this->model->with('user')->active()->get();
    }

    public function findById(int $id): ?Guru
    {
        return $this->model->with('user')->find($id);
    }

    public function findByNip(string $nip): ?Guru
    {
        return $this->model->where('nip', $nip)->first();
    }

    // ========== TAMBAHKAN 2 METHOD INI DI SINI ==========
    public function getByUserId(int $userId): ?Guru
    {
        return $this->model->where('user_id', $userId)->first();
    }

    public function count(): int
    {
        return $this->model->count();
    }
    // ====================================================

    public function create(array $data): Guru
    {
        return DB::transaction(function () use ($data) {
            // Create user first
            $user = $this->userModel->create([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'role' => 'guru',
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Create guru
            return $this->model->create([
                'user_id' => $user->id,
                'nip' => $data['nip'],
                'nama' => $data['nama'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'no_hp' => $data['no_hp'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'foto' => $data['foto'] ?? null,
            ]);
        });
    }

    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            $guru = $this->findById($id);
            
            if (!$guru) {
                return false;
            }

            // Update user
            $userUpdateData = [
                'name' => $data['nama'],
                'email' => $data['email'],
            ];

            if (isset($data['password'])) {
                $userUpdateData['password'] = bcrypt($data['password']);
            }

            if (isset($data['is_active'])) {
                $userUpdateData['is_active'] = $data['is_active'];
            }

            $guru->user->update($userUpdateData);

            // Update guru
            return $guru->update([
                'nip' => $data['nip'],
                'nama' => $data['nama'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'no_hp' => $data['no_hp'] ?? $guru->no_hp,
                'alamat' => $data['alamat'] ?? $guru->alamat,
                'foto' => $data['foto'] ?? $guru->foto,
            ]);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $guru = $this->findById($id);
            
            if (!$guru) {
                return false;
            }

            // Soft delete guru (will cascade to user)
            return $guru->delete();
        });
    }

    public function getActiveGurus(): Collection
    {
        return $this->model->active()->get();
    }

    public function countTotal(): int
    {
        return $this->model->count();
    }

} // ← Ini kurung kurawal penutup class