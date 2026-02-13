<?php
// app/Http/Controllers/Admin/GuruController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GuruService;
use App\Http\Requests\GuruRequest;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    protected $guruService;

    public function __construct(GuruService $guruService)
    {
        $this->guruService = $guruService;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $gurus = $this->guruService->getAllPaginated(15, $search);

        return view('admin.guru.index', compact('gurus', 'search'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(GuruRequest $request)
    {
        try {
            $data = $request->validated();
            $foto = $request->file('foto');

            $this->guruService->create($data, $foto);

            return redirect()
                ->route('admin.guru.index')
                ->with('success', 'Data guru berhasil ditambahkan');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan guru: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $guru = $this->guruService->findById($id);

        if (!$guru) {
            return redirect()
                ->route('admin.guru.index')
                ->with('error', 'Guru tidak ditemukan');
        }

        return view('admin.guru.show', compact('guru'));
    }

    public function edit($id)
    {
        $guru = $this->guruService->findById($id);

        if (!$guru) {
            return redirect()
                ->route('admin.guru.index')
                ->with('error', 'Guru tidak ditemukan');
        }

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(GuruRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $foto = $request->file('foto');

            $this->guruService->update($id, $data, $foto);

            return redirect()
                ->route('admin.guru.index')
                ->with('success', 'Data guru berhasil diupdate');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal mengupdate guru: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->guruService->delete($id);

            return redirect()
                ->route('admin.guru.index')
                ->with('success', 'Data guru berhasil dihapus');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus guru: ' . $e->getMessage());
        }
    }
}