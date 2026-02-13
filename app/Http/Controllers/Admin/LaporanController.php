<?php
// app/Http/Controllers/Admin/LaporanController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use App\Services\GuruService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    protected $laporanService;
    protected $guruService;

    public function __construct(
        LaporanService $laporanService,
        GuruService $guruService
    ) {
        $this->laporanService = $laporanService;
        $this->guruService = $guruService;
    }

    public function index()
    {
        $gurus = $this->guruService->getAllActive();
        return view('admin.laporan.index', compact('gurus'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $guruId = $request->guru_id;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $data = $this->laporanService->generateLaporanBulanan($guruId, $bulan, $tahun);

        return view('admin.laporan.preview', $data);
    }

    public function downloadPDF(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        return $this->laporanService->generatePDF(
            $request->guru_id,
            $request->bulan,
            $request->tahun
        );
    }
}