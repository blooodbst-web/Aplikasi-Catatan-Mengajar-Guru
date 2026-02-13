<?php
// app/Repositories/KelasRepository.php

namespace App\Repositories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class KelasRepository
{
    public function __construct(
        protected Kelas $model
    ) {}

    public function getAllPaginated(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return $this->model->with(['waliKelas', 'siswas'])
            ->withCount('siswas')
            ->when($search, function ($query) use ($search) {
                $query->search($search);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return $this->model->with(['waliKelas'])->get();
    }

    public function findById(int $id): ?Kelas
    {
        return $this->model->with(['waliKelas', 'siswas'])->find($id);
    }

    public function findByNama(string $namaKelas): ?Kelas
    {
        return $this->model->where('nama_kelas', $namaKelas)->first();
    }

    // TAMBAHAN METHOD
    public function count(): int
    {
        return $this->model->count();
    }

    public function create(array $data): Kelas
    {
        return $this->model->create([
            'nama_kelas' => $data['nama_kelas'],
            'tingkat' => $data['tingkat'],
            'jurusan' => $data['jurusan'] ?? null,
            'wali_kelas_id' => $data['wali_kelas_id'] ?? null,
            'kapasitas' => $data['kapasitas'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $kelas = $this->findById($id);
        
        if (!$kelas) {
            return false;
        }

        return $kelas->update([
            'nama_kelas' => $data['nama_kelas'],
            'tingkat' => $data['tingkat'],
            'jurusan' => $data['jurusan'] ?? $kelas->jurusan,
            'wali_kelas_id' => $data['wali_kelas_id'] ?? $kelas->wali_kelas_id,
            'kapasitas' => $data['kapasitas'],
        ]);
    }

    public function delete(int $id): bool
    {
        $kelas = $this->findById($id);
        
        if (!$kelas) {
            return false;
        }

        return $kelas->delete();
    }

    public function getByTingkat(string $tingkat): Collection
    {
        return $this->model->byTingkat($tingkat)->get();
    }
}