{{-- resources/views/guru/kegiatan/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Input Kegiatan Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-plus-circle"></i> Input Kegiatan Mengajar</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('guru.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Jadwal Mengajar -->
                    <div class="col-md-6 mb-3">
                        <label for="jadwal_mengajar_id" class="form-label">Jadwal Mengajar <span class="text-danger">*</span></label>
                        <select class="form-select" id="jadwal_mengajar_id" name="jadwal_mengajar_id" required>
                            <option value="">Pilih Jadwal Mengajar</option>
                            @foreach($jadwals as $jadwal)
                                <option value="{{ $jadwal->id }}" 
                                    data-kelas="{{ $jadwal->kelas_id }}"
                                    {{ old('jadwal_mengajar_id') == $jadwal->id ? 'selected' : '' }}>
                                    {{ $jadwal->hari }} - {{ $jadwal->mata_pelajaran }} - {{ $jadwal->kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @if(session()->has('errors') && session('errors')->has('jadwal_mengajar_id'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jadwal_mengajar_id') }}</div>
                        @endif
                    </div>

                    <!-- Kelas (Auto-filled from Jadwal) -->
                    <div class="col-md-6 mb-3">
                        <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select class="form-select" id="kelas_id" name="kelas_id" required>
                            <option value="">Pilih Jadwal Dulu</option>
                        </select>
                        @if(session()->has('errors') && session('errors')->has('kelas_id'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('kelas_id') }}</div>
                        @endif
                    </div>

                    <!-- Tanggal -->
                    <div class="col-md-6 mb-3">
                        <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" 
                               value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        @if(session()->has('errors') && session('errors')->has('tanggal'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('tanggal') }}</div>
                        @endif
                    </div>

                    <!-- Jam Mulai -->
                    <div class="col-md-3 mb-3">
                        <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" 
                               value="{{ old('jam_mulai') }}" required>
                        @if(session()->has('errors') && session('errors')->has('jam_mulai'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jam_mulai') }}</div>
                        @endif
                    </div>

                    <!-- Jam Selesai -->
                    <div class="col-md-3 mb-3">
                        <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" 
                               value="{{ old('jam_selesai') }}" required>
                        @if(session()->has('errors') && session('errors')->has('jam_selesai'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jam_selesai') }}</div>
                        @endif
                    </div>

                    <!-- Materi -->
                    <div class="col-md-12 mb-3">
                        <label for="materi" class="form-label">Materi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="materi" name="materi" 
                               value="{{ old('materi') }}" placeholder="Contoh: Sistem Persamaan Linear" required>
                        @if(session()->has('errors') && session('errors')->has('materi'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('materi') }}</div>
                        @endif
                    </div>

                    <!-- Deskripsi Kegiatan -->
                    <div class="col-md-12 mb-3">
                        <label for="deskripsi_kegiatan" class="form-label">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi_kegiatan" name="deskripsi_kegiatan" rows="4" required>{{ old('deskripsi_kegiatan') }}</textarea>
                        @if(session()->has('errors') && session('errors')->has('deskripsi_kegiatan'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('deskripsi_kegiatan') }}</div>
                        @endif
                    </div>

                    <!-- Metode Pembelajaran -->
                    <div class="col-md-6 mb-3">
                        <label for="metode_pembelajaran" class="form-label">Metode Pembelajaran</label>
                        <input type="text" class="form-control" id="metode_pembelajaran" name="metode_pembelajaran" 
                               value="{{ old('metode_pembelajaran') }}" placeholder="Contoh: Ceramah, Diskusi, Praktik">
                        @if(session()->has('errors') && session('errors')->has('metode_pembelajaran'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('metode_pembelajaran') }}</div>
                        @endif
                    </div>

                    <!-- Dokumentasi -->
                    <div class="col-md-6 mb-3">
                        <label for="dokumentasi" class="form-label">Dokumentasi</label>
                        <input type="file" class="form-control" id="dokumentasi" name="dokumentasi" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB</small>
                        @if(session()->has('errors') && session('errors')->has('dokumentasi'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('dokumentasi') }}</div>
                        @endif
                    </div>

                    <!-- Catatan -->
                    <div class="col-md-12 mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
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
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-fill kelas when jadwal selected
    document.getElementById('jadwal_mengajar_id').addEventListener('change', function() {
        const kelasId = this.options[this.selectedIndex].getAttribute('data-kelas');
        const kelasSelect = document.getElementById('kelas_id');
        
        // Clear kelas options
        kelasSelect.innerHTML = '<option value="">Loading...</option>';
        
        if (kelasId) {
            // Set kelas value
            kelasSelect.innerHTML = `<option value="${kelasId}" selected>Kelas dipilih otomatis</option>`;
        } else {
            kelasSelect.innerHTML = '<option value="">Pilih Jadwal Dulu</option>';
        }
    });
</script>
@endpush
@endsection