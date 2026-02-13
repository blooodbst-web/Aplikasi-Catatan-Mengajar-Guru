<?php
// app/Http/Controllers/Guru/ProfileController.php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Repositories\GuruRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    private $guruRepo;

    public function __construct(GuruRepository $guruRepo)
    {
        $this->guruRepo = $guruRepo;
    }

    public function index()
    {
        $guru = $this->guruRepo->getByUserId(auth()->id());
        
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        return view('guru.profile.index', compact('guru'));
    }

    public function edit()
    {
        $guru = $this->guruRepo->getByUserId(auth()->id());
        
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        return view('guru.profile.edit', compact('guru'));
    }

    public function update(Request $request)
    {
        $guru = $this->guruRepo->getByUserId(auth()->id());
        
        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $guru->user_id,
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format gambar harus jpeg, png, atau jpg',
            'foto.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Handle photo upload
        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $validated['foto'] = $request->file('foto')->store('guru', 'public');
        }

        // Update guru
        $guru->update([
            'nama' => $validated['nama'],
            'no_hp' => $validated['no_hp'] ?? $guru->no_hp,
            'alamat' => $validated['alamat'] ?? $guru->alamat,
            'foto' => $validated['foto'] ?? $guru->foto,
        ]);

        // Update user
        $guru->user->update([
            'name' => $validated['nama'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('guru.profile.index')->with('success', 'Profile berhasil diupdate');
    }

    public function editPassword()
    {
        return view('guru.profile.edit-password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi',
            'password.required' => 'Password baru wajib diisi',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        $user = auth()->user();

        // Check current password
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('guru.profile.index')->with('success', 'Password berhasil diubah');
    }
}