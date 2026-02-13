<?php
// app/Services/LaporanService.php

namespace App\Services;

use App\Repositories\KegiatanMengajarRepository;
use App\Repositories\KehadiranRepository;
use App\Repositories\GuruRepository;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanService
{
    public function __construct(
        protected KegiatanMengajarRepository $kegiatanRepo,
        protected KehadiranRepository $kehadiranRepo,
        protected GuruRepository $guruRepo
    ) {}

    public function generateLaporanBulanan(int $guruId, int $bulan, int $tahun)
    {
        $guru = $this->guruRepo->findById($guruId);
        $kegiatan = $this->kegiatanRepo->getByBulan($guruId, $bulan, $tahun);

        // Calculate statistics
        $totalKegiatan = $kegiatan->count();
        $totalJam = 0;

        foreach ($kegiatan as $k) {
            $mulai = Carbon::parse($k->jam_mulai);
            $selesai = Carbon::parse($k->jam_selesai);
            $totalJam += $selesai->diffInHours($mulai);
        }

        // Group by mata pelajaran
        $perMapel = $kegiatan->groupBy('jadwalMengajar.mata_pelajaran')->map(function ($items) {
            return [
                'jumlah' => $items->count(),
                'kegiatan' => $items,
            ];
        });

        $namaBulan = Carbon::create($tahun, $bulan)->locale('id')->monthName;

        return [
            'guru' => $guru,
            'periode' => "{$namaBulan} {$tahun}",
            'bulan' => $bulan,
            'tahun' => $tahun,
            'total_kegiatan' => $totalKegiatan,
            'total_jam' => $totalJam,
            'per_mapel' => $perMapel,
            'kegiatan' => $kegiatan,
        ];
    }

    public function generatePDF(int $guruId, int $bulan, int $tahun)
    {
        $data = $this->generateLaporanBulanan($guruId, $bulan, $tahun);
        
        $pdf = Pdf::loadView('laporan.bulanan', $data);
        $pdf->setPaper('a4', 'portrait');
        
        $filename = "Laporan_Mengajar_{$data['guru']->nama}_{$data['periode']}.pdf";
        
        return $pdf->download($filename);
    }

    public function getLaporanKehadiran(int $kelasId, string $startDate, string $endDate)
    {
        return $this->kehadiranRepo->getStatistikKelas($kelasId, $startDate, $endDate);
    }
}