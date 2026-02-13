<?php
// app/Http/Controllers/Guru/LaporanGuruController.php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class LaporanGuruController extends Controller
{
    protected $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    public function index()
    {
        return view('guru.laporan.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $guru = auth()->user()->guru;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $data = $this->laporanService->generateLaporanBulanan($guru->id, $bulan, $tahun);

        return view('guru.laporan.preview', $data);
    }

    public function downloadPDF(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $guru = auth()->user()->guru;

        return $this->laporanService->generatePDF(
            $guru->id,
            $request->bulan,
            $request->tahun
        );
    }
}