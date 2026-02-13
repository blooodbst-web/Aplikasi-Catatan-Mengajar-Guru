<?php
// app/Services/KehadiranService.php

namespace App\Services;

use App\Repositories\KehadiranRepository;
use App\Repositories\LogAktivitasRepository;

class KehadiranService
{
    public function __construct(
        protected KehadiranRepository $kehadiranRepo,
        protected LogAktivitasRepository $logRepo
    ) {}

    public function getByKegiatanMengajar(int $kegiatanId)
    {
        return $this->kehadiranRepo->getByKegiatanMengajar($kegiatanId);
    }

    public function getBySiswa(int $siswaId)
    {
        return $this->kehadiranRepo->getBySiswa($siswaId);
    }

    public function updateKehadiran(int $kegiatanId, array $kehadiranData)
    {
        $updated = 0;

        foreach ($kehadiranData as $data) {
            $result = $this->kehadiranRepo->updateByKegiatanAndSiswa(
                $kegiatanId,
                $data['siswa_id'],
                [
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );

            if ($result) {
                $updated++;
            }
        }

        // Log aktivitas
        $this->logRepo->log(
            auth()->id(),
            'Update Kehadiran',
            "Mengupdate kehadiran siswa untuk kegiatan mengajar ID: {$kegiatanId}"
        );

        return $updated;
    }

    public function getStatistikSiswa(int $siswaId, ?string $startDate = null, ?string $endDate = null)
    {
        return $this->kehadiranRepo->getStatistikSiswa($siswaId, $startDate, $endDate);
    }

    public function getStatistikKelas(int $kelasId, ?string $startDate = null, ?string $endDate = null)
    {
        return $this->kehadiranRepo->getStatistikKelas($kelasId, $startDate, $endDate);
    }
}