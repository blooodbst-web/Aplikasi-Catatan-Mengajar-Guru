<?php
// app/Http/Controllers/Admin/KelasController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\KelasService;
use App\Services\GuruService;
use App\Http\Requests\KelasRequest;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    protected $kelasService;
    protected $guruService;

    public function __construct(
        KelasService $kelasService,
        GuruService $guruService
    ) {
        $this->kelasService = $kelasService;
        $this->guruService = $guruService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $kelas = $this->kelasService->getAllPaginated(15, $search);

        return view('admin.kelas.index', compact('kelas', 'search'));
    }

    public function create()
    {
        $gurus = $this->guruService->getAllActive();
        return view('admin.kelas.create', compact('gurus'));
    }

    public function store(KelasRequest $request)
    {
        try {
            $this->kelasService->create($request->validated());

            return redirect()
                ->route('admin.kelas.index')
                ->with('success', 'Data kelas berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kelas: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $kelas = $this->kelasService->findById($id);

        if (!$kelas) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', 'Kelas tidak ditemukan');
        }

        return view('admin.kelas.show', compact('kelas'));
    }

    public function edit($id)
    {
        $kelas = $this->kelasService->findById($id);

        if (!$kelas) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', 'Kelas tidak ditemukan');
        }

        $gurus = $this->guruService->getAllActive();
        return view('admin.kelas.edit', compact('kelas', 'gurus'));
    }

    public function update(KelasRequest $request, $id)
    {
        try {
            $this->kelasService->update($id, $request->validated());

            return redirect()
                ->route('admin.kelas.index')
                ->with('success', 'Data kelas berhasil diupdate');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate kelas: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->kelasService->delete($id);

            return redirect()
                ->route('admin.kelas.index')
                ->with('success', 'Data kelas berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus kelas: ' . $e->getMessage());
        }
    }
}