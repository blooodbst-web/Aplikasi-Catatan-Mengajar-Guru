<?php
// app/Http/Requests/KegiatanMengajarRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KegiatanMengajarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jadwal_mengajar_id' => 'required|exists:jadwal_mengajars,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'materi' => 'required|string|max:255',
            'deskripsi_kegiatan' => 'required|string',
            'metode_pembelajaran' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
            'dokumentasi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_mengajar_id.required' => 'Jadwal mengajar wajib dipilih',
            'kelas_id.required' => 'Kelas wajib dipilih',
            'tanggal.required' => 'Tanggal wajib diisi',
            'jam_mulai.required' => 'Jam mulai wajib diisi',
            'jam_selesai.required' => 'Jam selesai wajib diisi',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai',
            'materi.required' => 'Materi wajib diisi',
            'deskripsi_kegiatan.required' => 'Deskripsi kegiatan wajib diisi',
            'dokumentasi.image' => 'File harus berupa gambar',
            'dokumentasi.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }
}