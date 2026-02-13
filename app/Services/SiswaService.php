<?php
// app/Services/SiswaService.php

namespace App\Services;

use App\Repositories\SiswaRepository;
use Illuminate\Support\Facades\Storage;

class SiswaService
{
    public function __construct(
        protected SiswaRepository $siswaRepo
    ) {}

    public function getAllPaginated(
        int $perPage = 15, 
        ?string $search = null, 
        ?int $kelasId = null,
        ?string $tingkat = null,
        ?string $jurusan = null,
        ?string $jenisKelamin = null
    ) {
        return $this->siswaRepo->getAllPaginated($perPage, $search, $kelasId, $tingkat, $jurusan, $jenisKelamin);
    }

    public function findById(int $id)
    {
        return $this->siswaRepo->findById($id);
    }

    public function create(array $data)
    {
        if (isset($data['foto'])) {
            $data['foto'] = $data['foto']->store('siswa', 'public');
        }

        return $this->siswaRepo->create($data);
    }

    public function update(int $id, array $data)
    {
        $siswa = $this->siswaRepo->findById($id);

        if (!$siswa) {
            return false;
        }

        if (isset($data['foto'])) {
            // Delete old photo
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $data['foto']->store('siswa', 'public');
        }

        return $this->siswaRepo->update($id, $data);
    }

    public function delete(int $id)
    {
        $siswa = $this->siswaRepo->findById($id);

        if (!$siswa) {
            return false;
        }

        // Delete photo
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        return $this->siswaRepo->delete($id);
    }
}