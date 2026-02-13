<?php
// app/Services/KelasService.php

namespace App\Services;

use App\Repositories\KelasRepository;
use App\Repositories\LogAktivitasRepository;

class KelasService
{
    public function __construct(
        protected KelasRepository $kelasRepo,
        protected LogAktivitasRepository $logRepo
    ) {}

    public function getAllPaginated(int $perPage = 15, ?string $search = null)
    {
        return $this->kelasRepo->getAllPaginated($perPage, $search);
    }

    public function getAll()
    {
        return $this->kelasRepo->getAll();
    }

    public function findById(int $id)
    {
        return $this->kelasRepo->findById($id);
    }

    public function create(array $data)
    {
        $kelas = $this->kelasRepo->create($data);

        // Log aktivitas
        $this->logRepo->log(
            auth()->id(),
            'Tambah Kelas',
            "Menambahkan kelas baru: {$kelas->nama_kelas}"
        );

        return $kelas;
    }

    public function update(int $id, array $data)
    {
        $kelas = $this->kelasRepo->findById($id);

        if (!$kelas) {
            throw new \Exception('Kelas tidak ditemukan');
        }

        $updated = $this->kelasRepo->update($id, $data);

        if ($updated) {
            // Log aktivitas
            $this->logRepo->log(
                auth()->id(),
                'Update Kelas',
                "Mengupdate data kelas: {$data['nama_kelas']}"
            );
        }

        return $updated;
    }

    public function delete(int $id)
    {
        $kelas = $this->kelasRepo->findById($id);

        if (!$kelas) {
            throw new \Exception('Kelas tidak ditemukan');
        }

        // Check if kelas has students
        if ($kelas->siswas()->count() > 0) {
            throw new \Exception('Tidak dapat menghapus kelas yang masih memiliki siswa');
        }

        $deleted = $this->kelasRepo->delete($id);

        if ($deleted) {
            // Log aktivitas
            $this->logRepo->log(
                auth()->id(),
                'Hapus Kelas',
                "Menghapus kelas: {$kelas->nama_kelas}"
            );
        }

        return $deleted;
    }

    public function getByTingkat(string $tingkat)
    {
        return $this->kelasRepo->getByTingkat($tingkat);
    }

    public function getStatistik(): array
    {
        return [
            'total_kelas' => $this->kelasRepo->countTotal(),
        ];
    }
}