<?php
// app/Repositories/KehadiranRepository.php

namespace App\Repositories;

use App\Models\KehadiranSiswa;
use Illuminate\Database\Eloquent\Collection;

class KehadiranRepository
{
    public function __construct(protected KehadiranSiswa $model) {}

    public function getByKegiatanMengajar(int $kegiatanId): Collection
    {
        return $this->model->with('siswa')
            ->where('kegiatan_mengajar_id', $kegiatanId)
            ->get();
    }

    public function getBySiswa(int $siswaId): Collection
    {
        return $this->model->with('kegiatanMengajar')
            ->where('siswa_id', $siswaId)
            ->get();
    }

    public function create(array $data): KehadiranSiswa
    {
        return $this->model->create($data);
    }

    public function createBulk(array $dataArray): bool
    {
        try {
            $this->model->insert($dataArray);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function update(int $id, array $data): bool
    {
        $kehadiran = $this->model->find($id);
        
        if (!$kehadiran) {
            return false;
        }

        return $kehadiran->update($data);
    }

    public function updateByKegiatanAndSiswa(int $kegiatanId, int $siswaId, array $data): bool
    {
        return $this->model
            ->where('kegiatan_mengajar_id', $kegiatanId)
            ->where('siswa_id', $siswaId)
            ->update($data);
    }

    public function delete(int $id): bool
    {
        $kehadiran = $this->model->find($id);
        
        if (!$kehadiran) {
            return false;
        }

        return $kehadiran->delete();
    }

    public function deleteByKegiatan(int $kegiatanId): bool
    {
        return $this->model->where('kegiatan_mengajar_id', $kegiatanId)->delete();
    }

    public function getStatistikSiswa(int $siswaId, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = $this->model->where('siswa_id', $siswaId);

        if ($startDate && $endDate) {
            $query->whereHas('kegiatanMengajar', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
            });
        }

        $kehadiran = $query->get();

        return [
            'total' => $kehadiran->count(),
            'hadir' => $kehadiran->where('status', 'Hadir')->count(),
            'izin' => $kehadiran->where('status', 'Izin')->count(),
            'sakit' => $kehadiran->where('status', 'Sakit')->count(),
            'alpa' => $kehadiran->where('status', 'Alpa')->count(),
        ];
    }

    public function getStatistikKelas(int $kelasId, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = $this->model->whereHas('siswa', function ($q) use ($kelasId) {
            $q->where('kelas_id', $kelasId);
        });

        if ($startDate && $endDate) {
            $query->whereHas('kegiatanMengajar', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal', [$startDate, $endDate]);
            });
        }

        $kehadiran = $query->get();

        return [
            'total' => $kehadiran->count(),
            'hadir' => $kehadiran->where('status', 'Hadir')->count(),
            'izin' => $kehadiran->where('status', 'Izin')->count(),
            'sakit' => $kehadiran->where('status', 'Sakit')->count(),
            'alpa' => $kehadiran->where('status', 'Alpa')->count(),
        ];
    }
}