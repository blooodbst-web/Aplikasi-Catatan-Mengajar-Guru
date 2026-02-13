{{-- resources/views/guru/kegiatan/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Kegiatan Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit Kegiatan Mengajar</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('guru.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Jadwal Mengajar -->
                    <div class="col-md-6 mb-3">
                        <label for="jadwal_mengajar_id" class="form-label">Jadwal Mengajar <span class="text-danger">*</span></label>
                        <select class="form-select" id="jadwal_mengajar_id" name="jadwal_mengajar_id" required>
                            <option value="">Pilih Jadwal Mengajar</option>
                            @foreach($jadwals as $jadwal)
                                <option value="{{ $jadwal->id }}" 
                                    data-kelas="{{ $jadwal->kelas_id }}"
                                    {{ old('jadwal_mengajar_id', $kegiatan->jadwal_mengajar_id) == $jadwal->id ? 'selected' : '' }}>
                                    {{ $jadwal->hari }} - {{ $jadwal->mata_pelajaran }} - {{ $jadwal->kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @if(session()->has('errors') && session('errors')->has('jadwal_mengajar_id'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jadwal_mengajar_id') }}</div>
                        @endif
                    </div>

                    <!-- Kelas -->
                    <div class="col-md-6 mb-3">
                        <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                        <input type="hidden" id="kelas_id" name="kelas_id" value="{{ old('kelas_id', $kegiatan->kelas_id) }}">
                        <input type="text" class="form-control" value="{{ $kegiatan->kelas->nama_kelas }}" readonly>
                    </div>

                    <!-- Tanggal -->
                    <div class="col-md-6 mb-3">
                        <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" 
                               value="{{ old('tanggal', $kegiatan->tanggal->format('Y-m-d')) }}" required>
                        @if(session()->has('errors') && session('errors')->has('tanggal'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('tanggal') }}</div>
                        @endif
                    </div>

                    <!-- Jam Mulai -->
                    <div class="col-md-3 mb-3">
                        <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" 
                               value="{{ old('jam_mulai', date('H:i', strtotime($kegiatan->jam_mulai))) }}" required>
                        @if(session()->has('errors') && session('errors')->has('jam_mulai'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jam_mulai') }}</div>
                        @endif
                    </div>

                    <!-- Jam Selesai -->
                    <div class="col-md-3 mb-3">
                        <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" 
                               value="{{ old('jam_selesai', date('H:i', strtotime($kegiatan->jam_selesai))) }}" required>
                        @if(session()->has('errors') && session('errors')->has('jam_selesai'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jam_selesai') }}</div>
                        @endif
                    </div>

                    <!-- Materi -->
                    <div class="col-md-12 mb-3">
                        <label for="materi" class="form-label">Materi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="materi" name="materi" 
                               value="{{ old('materi', $kegiatan->materi) }}" required>
                        @if(session()->has('errors') && session('errors')->has('materi'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('materi') }}</div>
                        @endif
                    </div>

                    <!-- Deskripsi Kegiatan -->
                    <div class="col-md-12 mb-3">
                        <label for="deskripsi_kegiatan" class="form-label">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi_kegiatan" name="deskripsi_kegiatan" rows="4" required>{{ old('deskripsi_kegiatan', $kegiatan->deskripsi_kegiatan) }}</textarea>
                        @if(session()->has('errors') && session('errors')->has('deskripsi_kegiatan'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('deskripsi_kegiatan') }}</div>
                        @endif
                    </div>

                    <!-- Metode Pembelajaran -->
                    <div class="col-md-6 mb-3">
                        <label for="metode_pembelajaran" class="form-label">Metode Pembelajaran</label>
                        <input type="text" class="form-control" id="metode_pembelajaran" name="metode_pembelajaran" 
                               value="{{ old('metode_pembelajaran', $kegiatan->metode_pembelajaran) }}">
                        @if(session()->has('errors') && session('errors')->has('metode_pembelajaran'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('metode_pembelajaran') }}</div>
                        @endif
                    </div>

                    <!-- Dokumentasi Lama -->
                    @if($kegiatan->dokumentasi)
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Dokumentasi Saat Ini</label>
                            <div>
                                <img src="{{ asset('storage/' . $kegiatan->dokumentasi) }}" alt="Dokumentasi" 
                                     class="img-thumbnail" style="max-width: 300px;">
                            </div>
                        </div>
                    @endif

                    <!-- Dokumentasi Baru -->
                    <div class="col-md-6 mb-3">
                        <label for="dokumentasi" class="form-label">Dokumentasi Baru</label>
                        <input type="file" class="form-control" id="dokumentasi" name="dokumentasi" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah</small>
                        @if(session()->has('errors') && session('errors')->has('dokumentasi'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('dokumentasi') }}</div>
                        @endif
                    </div>

                    <!-- Catatan -->
                    <div class="col-md-12 mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3">{{ old('catatan', $kegiatan->catatan) }}</textarea>
                        @if(session()->has('errors') && session('errors')->has('catatan'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('catatan') }}</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('guru.kegiatan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection