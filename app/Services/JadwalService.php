<?php
// app/Services/JadwalService.php

namespace App\Services;

use App\Repositories\JadwalRepository;
use App\Repositories\LogAktivitasRepository;

class JadwalService
{
    public function __construct(
        protected JadwalRepository $jadwalRepo,
        protected LogAktivitasRepository $logRepo
    ) {}

    public function getAllPaginated(
        int $perPage = 15,
        ?int $guruId = null,
        ?string $tahunAjaran = null,
        ?string $semester = null
    ) {
        return $this->jadwalRepo->getAllPaginated($perPage, $guruId, $tahunAjaran, $semester);
    }

    public function getAll()
    {
        return $this->jadwalRepo->getAll();
    }

    public function findById(int $id)
    {
        return $this->jadwalRepo->findById($id);
    }

    public function getByGuru(int $guruId, ?string $hari = null)
    {
        return $this->jadwalRepo->getByGuru($guruId, $hari);
    }

    public function getByKelas(int $kelasId)
    {
        return $this->jadwalRepo->getByKelas($kelasId);
    }

    public function getCurrentPeriod(string $tahunAjaran, string $semester)
    {
        return $this->jadwalRepo->getCurrentPeriod($tahunAjaran, $semester);
    }

    public function create(array $data)
    {
        // Check for schedule conflict
        if ($this->jadwalRepo->checkConflict($data)) {
            throw new \Exception('Jadwal bentrok dengan jadwal lain yang sudah ada');
        }

        $jadwal = $this->jadwalRepo->create($data);

        // Log aktivitas
        $this->logRepo->log(
            auth()->id(),
            'Tambah Jadwal',
            "Menambahkan jadwal mengajar: {$jadwal->mata_pelajaran} - {$jadwal->hari}"
        );

        return $jadwal;
    }

    public function update(int $id, array $data)
    {
        $jadwal = $this->jadwalRepo->findById($id);

        if (!$jadwal) {
            throw new \Exception('Jadwal tidak ditemukan');
        }

        // Check for schedule conflict (exclude current jadwal)
        if ($this->jadwalRepo->checkConflict($data, $id)) {
            throw new \Exception('Jadwal bentrok dengan jadwal lain yang sudah ada');
        }

        $updated = $this->jadwalRepo->update($id, $data);

        if ($updated) {
            // Log aktivitas
            $this->logRepo->log(
                auth()->id(),
                'Update Jadwal',
                "Mengupdate jadwal mengajar: {$data['mata_pelajaran']} - {$data['hari']}"
            );
        }

        return $updated;
    }

    public function delete(int $id)
    {
        $jadwal = $this->jadwalRepo->findById($id);

        if (!$jadwal) {
            throw new \Exception('Jadwal tidak ditemukan');
        }

        $deleted = $this->jadwalRepo->delete($id);

        if ($deleted) {
            // Log aktivitas
            $this->logRepo->log(
                auth()->id(),
                'Hapus Jadwal',
                "Menghapus jadwal mengajar: {$jadwal->mata_pelajaran} - {$jadwal->hari}"
            );
        }

        return $deleted;
    }

    public function getJadwalHariIni(int $guruId): array
    {
        $hari = now()->locale('id')->dayName;
        return $this->jadwalRepo->getByGuru($guruId, $hari)->toArray();
    }
}