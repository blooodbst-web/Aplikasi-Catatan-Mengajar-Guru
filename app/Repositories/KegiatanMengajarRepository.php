<?php
// app/Repositories/KegiatanMengajarRepository.php

namespace App\Repositories;

use App\Models\KegiatanMengajar;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class KegiatanMengajarRepository
{
    public function __construct(
        protected KegiatanMengajar $model
    ) {}

    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->with(['guru', 'kelas', 'jadwalMengajar'])
            ->latest('tanggal')
            ->paginate($perPage);
    }

    public function findById(int $id): ?KegiatanMengajar
    {
        return $this->model->with(['guru', 'kelas', 'jadwalMengajar', 'kehadiranSiswas.siswa'])->find($id);
    }

    public function getByGuru(int $guruId): Collection
    {
        return $this->model->with(['kelas', 'jadwalMengajar'])
            ->where('guru_id', $guruId)
            ->latest('tanggal')
            ->get();
    }

    public function getByGuruPaginated(
        int $guruId, 
        int $perPage = 15, 
        ?string $startDate = null, 
        ?string $endDate = null,
        ?int $kelasId = null,
        ?string $mataPelajaran = null
    ): LengthAwarePaginator {
        return $this->model->with(['kelas', 'jadwalMengajar'])
            ->where('guru_id', $guruId)
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate('tanggal', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('tanggal', '<=', $endDate);
            })
            ->when($kelasId, function ($query) use ($kelasId) {
                $query->where('kelas_id', $kelasId);
            })
            ->when($mataPelajaran, function ($query) use ($mataPelajaran) {
                $query->whereHas('jadwalMengajar', function ($q) use ($mataPelajaran) {
                    $q->where('mata_pelajaran', $mataPelajaran);
                });
            })
            ->latest('tanggal')
            ->paginate($perPage);
    }

    public function countByGuru(int $guruId): int
    {
        return $this->model->where('guru_id', $guruId)->count();
    }

    public function countByGuruAndMonth(int $guruId, int $month, int $year): int
    {
        return $this->model->where('guru_id', $guruId)
            ->whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year)
            ->count();
    }

    public function getByBulan(int $guruId, int $bulan, int $tahun): Collection
    {
        return $this->model
        ->with(['kelas', 'jadwalMengajar', 'guru'])
        ->where('guru_id', $guruId)
        ->whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->orderBy('tanggal', 'asc')
        ->get();
    }

    public function getByGuruAndDateRange(int $guruId, string $startDate, string $endDate): Collection
    {
        return $this->model->with(['kelas', 'jadwalMengajar'])
            ->where('guru_id', $guruId)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')
            ->get();
    }

    public function create(array $data): KegiatanMengajar
    {
        return $this->model->create([
            'jadwal_mengajar_id' => $data['jadwal_mengajar_id'],
            'guru_id' => $data['guru_id'],
            'kelas_id' => $data['kelas_id'],
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'materi' => $data['materi'],
            'deskripsi_kegiatan' => $data['deskripsi_kegiatan'],
            'metode_pembelajaran' => $data['metode_pembelajaran'] ?? null,
            'catatan' => $data['catatan'] ?? null,
            'dokumentasi' => $data['dokumentasi'] ?? null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $kegiatan = $this->findById($id);
        
        if (!$kegiatan) {
            return false;
        }

        return $kegiatan->update([
            'jadwal_mengajar_id' => $data['jadwal_mengajar_id'],
            'kelas_id' => $data['kelas_id'],
            'tanggal' => $data['tanggal'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'materi' => $data['materi'],
            'deskripsi_kegiatan' => $data['deskripsi_kegiatan'],
            'metode_pembelajaran' => $data['metode_pembelajaran'] ?? $kegiatan->metode_pembelajaran,
            'catatan' => $data['catatan'] ?? $kegiatan->catatan,
            'dokumentasi' => $data['dokumentasi'] ?? $kegiatan->dokumentasi,
        ]);
    }

    public function delete(int $id): bool
    {
        $kegiatan = $this->findById($id);
        
        if (!$kegiatan) {
            return false;
        }

        return $kegiatan->delete();
    }
}