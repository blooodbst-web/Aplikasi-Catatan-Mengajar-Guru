<?php
// app/Repositories/JadwalRepository.php

namespace App\Repositories;

use App\Models\JadwalMengajar;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class JadwalRepository
{
    public function __construct(
        protected JadwalMengajar $model
    ) {}

    public function getAllPaginated(
        int $perPage = 15,
        ?int $guruId = null,
        ?string $tahunAjaran = null,
        ?string $semester = null
    ): LengthAwarePaginator {
        return $this->model->with(['guru', 'kelas'])
            ->when($guruId, function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->when($tahunAjaran, function ($query) use ($tahunAjaran) {
                $query->where('tahun_ajaran', $tahunAjaran);
            })
            ->when($semester, function ($query) use ($semester) {
                $query->where('semester', $semester);
            })
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return $this->model->with(['guru', 'kelas'])->active()->get();
    }

    public function findById(int $id): ?JadwalMengajar
    {
        return $this->model->with(['guru', 'kelas'])->find($id);
    }

    public function getByGuru(int $guruId): Collection
    {
        return $this->model->with('kelas')
            ->where('guru_id', $guruId)
            ->active()
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();
    }

    // TAMBAHAN METHOD INI
    public function getByGuruAndHari(int $guruId, string $hari): array
    {
        return $this->model->with(['kelas'])
            ->where('guru_id', $guruId)
            ->where('hari', $hari)
            ->where('is_active', true)
            ->orderBy('jam_mulai')
            ->get()
            ->toArray();
    }

    public function checkConflict(array $data, ?int $excludeId = null): bool
    {
        $query = $this->model
            ->where('guru_id', $data['guru_id'])
            ->where('hari', $data['hari'])
            ->where('is_active', true)
            ->where(function ($q) use ($data) {
                $q->whereBetween('jam_mulai', [$data['jam_mulai'], $data['jam_selesai']])
                  ->orWhereBetween('jam_selesai', [$data['jam_mulai'], $data['jam_selesai']])
                  ->orWhere(function ($q2) use ($data) {
                      $q2->where('jam_mulai', '<=', $data['jam_mulai'])
                         ->where('jam_selesai', '>=', $data['jam_selesai']);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    public function create(array $data): JadwalMengajar
    {
        return $this->model->create([
            'guru_id' => $data['guru_id'],
            'kelas_id' => $data['kelas_id'],
            'mata_pelajaran' => $data['mata_pelajaran'],
            'hari' => $data['hari'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'tahun_ajaran' => $data['tahun_ajaran'],
            'semester' => $data['semester'],
            'keterangan' => $data['keterangan'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $jadwal = $this->findById($id);
        
        if (!$jadwal) {
            return false;
        }

        return $jadwal->update([
            'guru_id' => $data['guru_id'],
            'kelas_id' => $data['kelas_id'],
            'mata_pelajaran' => $data['mata_pelajaran'],
            'hari' => $data['hari'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'tahun_ajaran' => $data['tahun_ajaran'],
            'semester' => $data['semester'],
            'keterangan' => $data['keterangan'] ?? $jadwal->keterangan,
            'is_active' => $data['is_active'] ?? $jadwal->is_active,
        ]);
    }

    public function delete(int $id): bool
    {
        $jadwal = $this->findById($id);
        
        if (!$jadwal) {
            return false;
        }

        return $jadwal->delete();
    }
}