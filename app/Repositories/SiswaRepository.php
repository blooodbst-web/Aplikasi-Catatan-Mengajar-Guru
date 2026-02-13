<?php
// app/Repositories/SiswaRepository.php

namespace App\Repositories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class SiswaRepository
{
    public function __construct(
        protected Siswa $model
    ) {}

    public function getAllPaginated(
        int $perPage = 15, 
        ?string $search = null, 
        ?int $kelasId = null,
        ?string $tingkat = null,
        ?string $jurusan = null,
        ?string $jenisKelamin = null
    ): LengthAwarePaginator {
        return $this->model->with('kelas')
            ->when($search, function ($query) use ($search) {
                $query->search($search);
            })
            ->when($kelasId, function ($query) use ($kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($tingkat, function ($query) use ($tingkat) {
                $query->whereHas('kelas', function ($q) use ($tingkat) {
                    $q->where('tingkat', $tingkat);
                });
            })
            ->when($jurusan, function ($query) use ($jurusan) {
                $query->whereHas('kelas', function ($q) use ($jurusan) {
                    $q->where('jurusan', $jurusan);
                });
            })
            ->when($jenisKelamin, function ($query) use ($jenisKelamin) {
                $query->where('jenis_kelamin', $jenisKelamin);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return $this->model->with('kelas')->get();
    }

    public function findById(int $id): ?Siswa
    {
        return $this->model->with('kelas')->find($id);
    }

    public function findByNis(string $nis): ?Siswa
    {
        return $this->model->where('nis', $nis)->first();
    }

    public function getByKelas(int $kelasId): Collection
    {
        return $this->model->where('kelas_id', $kelasId)->orderBy('nama')->get();
    }

    public function count(): int
    {
        return $this->model->count();
    }

    public function create(array $data): Siswa
    {
        return $this->model->create([
            'nis' => $data['nis'],
            'nisn' => $data['nisn'] ?? null,
            'nama' => $data['nama'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'kelas_id' => $data['kelas_id'],
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'tempat_lahir' => $data['tempat_lahir'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'nama_ortu' => $data['nama_ortu'] ?? null,
            'no_hp_ortu' => $data['no_hp_ortu'] ?? null,
            'foto' => $data['foto'] ?? null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $siswa = $this->findById($id);
        
        if (!$siswa) {
            return false;
        }

        return $siswa->update([
            'nis' => $data['nis'],
            'nisn' => $data['nisn'] ?? $siswa->nisn,
            'nama' => $data['nama'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'kelas_id' => $data['kelas_id'],
            'tanggal_lahir' => $data['tanggal_lahir'] ?? $siswa->tanggal_lahir,
            'tempat_lahir' => $data['tempat_lahir'] ?? $siswa->tempat_lahir,
            'alamat' => $data['alamat'] ?? $siswa->alamat,
            'nama_ortu' => $data['nama_ortu'] ?? $siswa->nama_ortu,
            'no_hp_ortu' => $data['no_hp_ortu'] ?? $siswa->no_hp_ortu,
            'foto' => $data['foto'] ?? $siswa->foto,
        ]);
    }

    public function delete(int $id): bool
    {
        $siswa = $this->findById($id);
        
        if (!$siswa) {
            return false;
        }

        return $siswa->delete();
    }
}