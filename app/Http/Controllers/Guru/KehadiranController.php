<?php
// app/Http/Controllers/Guru/KehadiranController.php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\KehadiranService;
use App\Services\KegiatanMengajarService;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    protected $kehadiranService;
    protected $kegiatanService;

    public function __construct(
        KehadiranService $kehadiranService,
        KegiatanMengajarService $kegiatanService
    ) {
        $this->kehadiranService = $kehadiranService;
        $this->kegiatanService = $kegiatanService;
    }

    public function edit($kegiatanId)
    {
        $kegiatan = $this->kegiatanService->findById($kegiatanId);

        if (!$kegiatan) {
            return redirect()
                ->route('guru.kegiatan.index')
                ->with('error', 'Kegiatan tidak ditemukan');
        }

        // Check ownership
        if ($kegiatan->guru_id !== auth()->user()->guru->id) {
            abort(403, 'Akses ditolak');
        }

        $kehadirans = $this->kehadiranService->getByKegiatanMengajar($kegiatanId);

        return view('guru.kehadiran.edit', compact('kegiatan', 'kehadirans'));
    }

    public function update(Request $request, $kegiatanId)
    {
        $request->validate([
            'kehadiran' => 'required|array',
            'kehadiran.*.siswa_id' => 'required|exists:siswas,id',
            'kehadiran.*.status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'kehadiran.*.keterangan' => 'nullable|string',
        ]);

        try {
            $kegiatan = $this->kegiatanService->findById($kegiatanId);

            if (!$kegiatan || $kegiatan->guru_id !== auth()->user()->guru->id) {
                throw new \Exception('Kegiatan tidak ditemukan atau akses ditolak');
            }

            $this->kehadiranService->updateKehadiran($kegiatanId, $request->kehadiran);

            return redirect()
                ->route('guru.kegiatan.show', $kegiatanId)
                ->with('success', 'Kehadiran siswa berhasil diupdate');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal mengupdate kehadiran: ' . $e->getMessage());
        }
    }
}