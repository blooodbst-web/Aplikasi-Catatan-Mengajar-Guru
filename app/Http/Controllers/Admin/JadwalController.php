<?php
// app/Http/Controllers/Admin/JadwalController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\JadwalService;
use App\Services\GuruService;
use App\Services\KelasService;
use App\Http\Requests\JadwalRequest;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    protected $jadwalService;
    protected $guruService;
    protected $kelasService;

    public function __construct(
        JadwalService $jadwalService,
        GuruService $guruService,
        KelasService $kelasService
    ) {
        $this->jadwalService = $jadwalService;
        $this->guruService = $guruService;
        $this->kelasService = $kelasService;
    }

    public function index(Request $request)
    {
        $guruId = $request->get('guru_id');
        $tahunAjaran = $request->get('tahun_ajaran');
        $semester = $request->get('semester');

        $jadwals = $this->jadwalService->getAllPaginated(15, $guruId, $tahunAjaran, $semester);
        $gurus = $this->guruService->getAllActive();

        return view('admin.jadwal.index', compact('jadwals', 'gurus', 'guruId', 'tahunAjaran', 'semester'));
    }

    public function create()
    {
        $gurus = $this->guruService->getAllActive();
        $kelasList = $this->kelasService->getAll();
        
        return view('admin.jadwal.create', compact('gurus', 'kelasList'));
    }

    public function store(JadwalRequest $request)
    {
        try {
            $this->jadwalService->create($request->validated());

            return redirect()
                ->route('admin.jadwal.index')
                ->with('success', 'Jadwal mengajar berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan jadwal: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $jadwal = $this->jadwalService->findById($id);

        if (!$jadwal) {
            return redirect()
                ->route('admin.jadwal.index')
                ->with('error', 'Jadwal tidak ditemukan');
        }

        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal = $this->jadwalService->findById($id);

        if (!$jadwal) {
            return redirect()
                ->route('admin.jadwal.index')
                ->with('error', 'Jadwal tidak ditemukan');
        }

        $gurus = $this->guruService->getAllActive();
        $kelasList = $this->kelasService->getAll();

        return view('admin.jadwal.edit', compact('jadwal', 'gurus', 'kelasList'));
    }

    public function update(JadwalRequest $request, $id)
    {
        try {
            $this->jadwalService->update($id, $request->validated());

            return redirect()
                ->route('admin.jadwal.index')
                ->with('success', 'Jadwal mengajar berhasil diupdate');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate jadwal: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->jadwalService->delete($id);

            return redirect()
                ->route('admin.jadwal.index')
                ->with('success', 'Jadwal mengajar berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }
}