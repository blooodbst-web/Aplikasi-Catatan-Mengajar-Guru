<?php
// app/Http/Controllers/Guru/KegiatanMengajarController.php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\KegiatanMengajarRequest;
use App\Services\KegiatanMengajarService;
use App\Repositories\JadwalRepository;
use App\Repositories\GuruRepository;
use Illuminate\Http\Request;

class KegiatanMengajarController extends Controller
{
    private $kegiatanService;
    private $jadwalRepo;
    private $guruRepo;

    public function __construct(
        KegiatanMengajarService $kegiatanService,
        JadwalRepository $jadwalRepo,
        GuruRepository $guruRepo
    ) {
        $this->kegiatanService = $kegiatanService;
        $this->jadwalRepo = $jadwalRepo;
        $this->guruRepo = $guruRepo;
    }

    public function index(Request $request)
    {
        $guru = $this->guruRepo->getByUserId(auth()->id());
        
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $kelasId = $request->get('kelas_id');
        $mataPelajaran = $request->get('mata_pelajaran');

        $kegiatans = $this->kegiatanService->getByGuruPaginated(
            $guru->id, 
            15, 
            $startDate, 
            $endDate,
            $kelasId,
            $mataPelajaran
        );

        // Get kelas list untuk filter
        $kelasList = \App\Models\JadwalMengajar::with('kelas')
            ->where('guru_id', $guru->id)
            ->where('is_active', true)
            ->get()
            ->pluck('kelas')
            ->unique('id');

        // Get mata pelajaran list untuk filter
        $mataPelajaranList = \App\Models\JadwalMengajar::where('guru_id', $guru->id)
            ->where('is_active', true)
            ->distinct()
            ->pluck('mata_pelajaran');

        return view('guru.kegiatan.index', compact(
            'kegiatans', 
            'startDate', 
            'endDate', 
            'kelasId', 
            'mataPelajaran',
            'kelasList',
            'mataPelajaranList'
        ));
    }

    public function create()
    {
        $guru = $this->guruRepo->getByUserId(auth()->id());
        
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        $jadwals = $this->jadwalRepo->getByGuru($guru->id);
        
        return view('guru.kegiatan.create', compact('jadwals'));
    }

    public function store(KegiatanMengajarRequest $request)
    {
        $guru = $this->guruRepo->getByUserId(auth()->id());
        
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        $data = $request->validated();
        $data['guru_id'] = $guru->id;

        $this->kegiatanService->create($data);

        return redirect()->route('guru.kegiatan.index')->with('success', 'Kegiatan mengajar berhasil ditambahkan');
    }

    public function show($id)
    {
        $kegiatan = $this->kegiatanService->findById($id);
        
        if (!$kegiatan) {
            return redirect()->route('guru.kegiatan.index')->with('error', 'Kegiatan tidak ditemukan');
        }

        // Check ownership
        $guru = $this->guruRepo->getByUserId(auth()->id());
        if ($kegiatan->guru_id !== $guru->id) {
            abort(403, 'Unauthorized');
        }

        return view('guru.kegiatan.show', compact('kegiatan'));
    }

    public function edit($id)
    {
        $kegiatan = $this->kegiatanService->findById($id);
        
        if (!$kegiatan) {
            return redirect()->route('guru.kegiatan.index')->with('error', 'Kegiatan tidak ditemukan');
        }

        // Check ownership
        $guru = $this->guruRepo->getByUserId(auth()->id());
        if ($kegiatan->guru_id !== $guru->id) {
            abort(403, 'Unauthorized');
        }

        $jadwals = $this->jadwalRepo->getByGuru($guru->id);

        return view('guru.kegiatan.edit', compact('kegiatan', 'jadwals'));
    }

    public function update(KegiatanMengajarRequest $request, $id)
    {
        $kegiatan = $this->kegiatanService->findById($id);
        
        if (!$kegiatan) {
            return redirect()->route('guru.kegiatan.index')->with('error', 'Kegiatan tidak ditemukan');
        }

        // Check ownership
        $guru = $this->guruRepo->getByUserId(auth()->id());
        if ($kegiatan->guru_id !== $guru->id) {
            abort(403, 'Unauthorized');
        }

        $this->kegiatanService->update($id, $request->validated());

        return redirect()->route('guru.kegiatan.index')->with('success', 'Kegiatan mengajar berhasil diupdate');
    }

    public function destroy($id)
    {
        $kegiatan = $this->kegiatanService->findById($id);
        
        if (!$kegiatan) {
            return redirect()->route('guru.kegiatan.index')->with('error', 'Kegiatan tidak ditemukan');
        }

        // Check ownership
        $guru = $this->guruRepo->getByUserId(auth()->id());
        if ($kegiatan->guru_id !== $guru->id) {
            abort(403, 'Unauthorized');
        }

        $this->kegiatanService->delete($id);

        return redirect()->route('guru.kegiatan.index')->with('success', 'Kegiatan mengajar berhasil dihapus');
    }
}