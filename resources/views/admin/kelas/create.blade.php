{{-- resources/views/admin/kelas/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-plus-circle"></i> Tambah Kelas</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf

                <div class="row">
                    <!-- Nama Kelas -->
                    <div class="col-md-6 mb-3">
                        <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" 
                               value="{{ old('nama_kelas') }}" placeholder="Contoh: X IPA 1" required>
                        @if(session()->has('errors') && session('errors')->has('nama_kelas'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('nama_kelas') }}</div>
                        @endif
                    </div>

                    <!-- Tingkat -->
                    <div class="col-md-6 mb-3">
                        <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                        <select class="form-select" id="tingkat" name="tingkat" required>
                            <option value="">Pilih Tingkat</option>
                            <option value="X" {{ old('tingkat') == 'X' ? 'selected' : '' }}>X</option>
                            <option value="XI" {{ old('tingkat') == 'XI' ? 'selected' : '' }}>XI</option>
                            <option value="XII" {{ old('tingkat') == 'XII' ? 'selected' : '' }}>XII</option>
                        </select>
                        @if(session()->has('errors') && session('errors')->has('tingkat'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('tingkat') }}</div>
                        @endif
                    </div>

                    <!-- Jurusan -->
                    <div class="col-md-6 mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="text" class="form-control" id="jurusan" name="jurusan" 
                               value="{{ old('jurusan') }}" placeholder="Contoh: IPA, IPS, Bahasa">
                        @if(session()->has('errors') && session('errors')->has('jurusan'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jurusan') }}</div>
                        @endif
                    </div>

                    <!-- Wali Kelas -->
                    <div class="col-md-6 mb-3">
                        <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                        <select class="form-select" id="wali_kelas_id" name="wali_kelas_id">
                            <option value="">Pilih Wali Kelas</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" {{ old('wali_kelas_id') == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }}
                                </option>
                            @endforeach
                        </select>
                        @if(session()->has('errors') && session('errors')->has('wali_kelas_id'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('wali_kelas_id') }}</div>
                        @endif
                    </div>

                    <!-- Kapasitas -->
                    <div class="col-md-6 mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="kapasitas" name="kapasitas" 
                               value="{{ old('kapasitas', 36) }}" min="1" max="50" required>
                        @if(session()->has('errors') && session('errors')->has('kapasitas'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('kapasitas') }}</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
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
@endsection