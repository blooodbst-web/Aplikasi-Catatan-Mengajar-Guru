<?php
// app/Services/KegiatanMengajarService.php

namespace App\Services;

use App\Repositories\KegiatanMengajarRepository;
use App\Repositories\KehadiranRepository;
use App\Repositories\SiswaRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class KegiatanMengajarService
{
    public function __construct(
        protected KegiatanMengajarRepository $kegiatanRepo,
        protected KehadiranRepository $kehadiranRepo,
        protected SiswaRepository $siswaRepo
    ) {}

    public function getAllPaginated(int $perPage = 15)
    {
        return $this->kegiatanRepo->getAllPaginated($perPage);
    }

    public function getByGuruPaginated(
        int $guruId, 
        int $perPage = 15, 
        ?string $startDate = null, 
        ?string $endDate = null,
        ?int $kelasId = null,
        ?string $mataPelajaran = null
    ) {
        return $this->kegiatanRepo->getByGuruPaginated(
            $guruId, 
            $perPage, 
            $startDate, 
            $endDate,
            $kelasId,
            $mataPelajaran
        );
    }

    public function findById(int $id)
    {
        return $this->kegiatanRepo->findById($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (isset($data['dokumentasi'])) {
                $data['dokumentasi'] = $data['dokumentasi']->store('kegiatan', 'public');
            }

            $kegiatan = $this->kegiatanRepo->create($data);

            // Auto create kehadiran for all students in the class
            $siswas = $this->siswaRepo->getByKelas($data['kelas_id']);
            
            foreach ($siswas as $siswa) {
                $this->kehadiranRepo->create([
                    'kegiatan_mengajar_id' => $kegiatan->id,
                    'siswa_id' => $siswa->id,
                    'status' => 'Hadir', // Default
                    'keterangan' => null,
                ]);
            }

            return $kegiatan;
        });
    }

    public function update(int $id, array $data)
    {
        $kegiatan = $this->kegiatanRepo->findById($id);

        if (!$kegiatan) {
            return false;
        }

        if (isset($data['dokumentasi'])) {
            // Delete old documentation
            if ($kegiatan->dokumentasi) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }
            $data['dokumentasi'] = $data['dokumentasi']->store('kegiatan', 'public');
        }

        return $this->kegiatanRepo->update($id, $data);
    }

    public function delete(int $id)
    {
        $kegiatan = $this->kegiatanRepo->findById($id);

        if (!$kegiatan) {
            return false;
        }

        // Delete documentation
        if ($kegiatan->dokumentasi) {
            Storage::disk('public')->delete($kegiatan->dokumentasi);
        }

        return $this->kegiatanRepo->delete($id);
    }
}