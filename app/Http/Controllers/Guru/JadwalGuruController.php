<?php
// app/Http/Controllers/Guru/JadwalGuruController.php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\JadwalService;
use Illuminate\Http\Request;

class JadwalGuruController extends Controller
{
    protected $jadwalService;

    public function __construct(JadwalService $jadwalService)
    {
        $this->jadwalService = $jadwalService;
    }

    public function index(Request $request)
    {
        $guru = auth()->user()->guru;

        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        $hari = $request->get('hari');
        $jadwals = $this->jadwalService->getByGuru($guru->id, $hari);

        return view('guru.jadwal.index', compact('jadwals', 'hari'));
    }
}