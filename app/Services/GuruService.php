<?php
// app/Services/GuruService.php

namespace App\Services;

use App\Repositories\GuruRepository;
use App\Repositories\LogAktivitasRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class GuruService
{
    public function __construct(
        protected GuruRepository $guruRepo,
        protected LogAktivitasRepository $logRepo
    ) {}

    public function getAllPaginated(int $perPage = 15, ?string $search = null)
    {
        return $this->guruRepo->getAllPaginated($perPage, $search);
    }

    public function getAllActive()
    {
        return $this->guruRepo->getActiveGurus();
    }

    public function findById(int $id)
    {
        return $this->guruRepo->findById($id);
    }

    public function create(array $data, ?UploadedFile $foto = null)
    {
        // Handle foto upload
        if ($foto) {
            $data['foto'] = $this->uploadFoto($foto);
        }

        $guru = $this->guruRepo->create($data);

        // Log aktivitas
        $this->logRepo->log(
            auth()->id(),
            'Tambah Guru',
            "Menambahkan guru baru: {$guru->nama} (NIP: {$guru->nip})"
        );

        return $guru;
    }

    public function update(int $id, array $data, ?UploadedFile $foto = null)
    {
        $guru = $this->guruRepo->findById($id);

        if (!$guru) {
            throw new \Exception('Guru tidak ditemukan');
        }

        // Handle foto upload
        if ($foto) {
            // Delete old foto
            if ($guru->foto) {
                $this->deleteFoto($guru->foto);
            }
            $data['foto'] = $this->uploadFoto($foto);
        }

        $updated = $this->guruRepo->update($id, $data);

        if ($updated) {
            // Log aktivitas
            $this->logRepo->log(
                auth()->id(),
                'Update Guru',
                "Mengupdate data guru: {$data['nama']} (NIP: {$data['nip']})"
            );
        }

        return $updated;
    }

    public function delete(int $id)
    {
        $guru = $this->guruRepo->findById($id);

        if (!$guru) {
            throw new \Exception('Guru tidak ditemukan');
        }

        // Delete foto
        if ($guru->foto) {
            $this->deleteFoto($guru->foto);
        }

        $deleted = $this->guruRepo->delete($id);

        if ($deleted) {
            // Log aktivitas
            $this->logRepo->log(
                auth()->id(),
                'Hapus Guru',
                "Menghapus guru: {$guru->nama} (NIP: {$guru->nip})"
            );
        }

        return $deleted;
    }

    public function checkNipExists(string $nip, ?int $excludeId = null): bool
    {
        $guru = $this->guruRepo->findByNip($nip);
        
        if (!$guru) {
            return false;
        }

        if ($excludeId && $guru->id === $excludeId) {
            return false;
        }

        return true;
    }

    protected function uploadFoto(UploadedFile $file): string
    {
        $filename = 'guru_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('public/guru', $filename);
        return str_replace('public/', '', $path);
    }

    protected function deleteFoto(string $path): void
    {
        Storage::delete('public/' . $path);
    }

    public function getStatistik(): array
    {
        return [
            'total_guru' => $this->guruRepo->countTotal(),
            'guru_aktif' => $this->guruRepo->getActiveGurus()->count(),
        ];
    }
}