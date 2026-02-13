<?php
// app/Http/Controllers/Admin/SiswaController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiswaRequest;
use App\Services\SiswaService;
use App\Repositories\KelasRepository;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    private $siswaService;
    private $kelasRepo;

    public function __construct(SiswaService $siswaService, KelasRepository $kelasRepo)
    {
        $this->siswaService = $siswaService;
        $this->kelasRepo = $kelasRepo;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $kelasId = $request->get('kelas_id');
        $tingkat = $request->get('tingkat'); // TAMBAHAN
        $jurusan = $request->get('jurusan'); // TAMBAHAN
        $jenisKelamin = $request->get('jenis_kelamin'); // TAMBAHAN

        $siswas = $this->siswaService->getAllPaginated(15, $search, $kelasId, $tingkat, $jurusan, $jenisKelamin);
        $kelasList = $this->kelasRepo->getAll();

        // Get distinct tingkat dan jurusan untuk filter
        $tingkatList = \App\Models\Kelas::select('tingkat')->distinct()->pluck('tingkat');
        $jurusanList = \App\Models\Kelas::select('jurusan')->distinct()->whereNotNull('jurusan')->pluck('jurusan');

        return view('admin.siswa.index', compact('siswas', 'kelasList', 'search', 'kelasId', 'tingkat', 'jurusan', 'jenisKelamin', 'tingkatList', 'jurusanList'));
    }

    public function create()
    {
        $kelasList = $this->kelasRepo->getAll();
        return view('admin.siswa.create', compact('kelasList'));
    }

    public function store(SiswaRequest $request)
    {
        $this->siswaService->create($request->validated());
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan');
    }

    public function show($id)
    {
        $siswa = $this->siswaService->findById($id);
        if (!$siswa) {
            return redirect()->route('admin.siswa.index')->with('error', 'Siswa tidak ditemukan');
        }
        return view('admin.siswa.show', compact('siswa'));
    }

    public function edit($id)
    {
        $siswa = $this->siswaService->findById($id);
        if (!$siswa) {
            return redirect()->route('admin.siswa.index')->with('error', 'Siswa tidak ditemukan');
        }
        $kelasList = $this->kelasRepo->getAll();
        return view('admin.siswa.edit', compact('siswa', 'kelasList'));
    }

    public function update(SiswaRequest $request, $id)
    {
        $this->siswaService->update($id, $request->validated());
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->siswaService->delete($id);
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus');
    }
}