{{-- resources/views/guru/profile/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit Profile</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('guru.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Foto Saat Ini -->
                    @if($guru->foto)
                        <div class="col-md-12 mb-3 text-center">
                            <label class="form-label">Foto Saat Ini</label>
                            <div>
                                <img src="{{ asset('storage/' . $guru->foto) }}" alt="Foto Profile" 
                                     class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                            </div>
                        </div>
                    @endif

                    <!-- Nama -->
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               value="{{ old('nama', $guru->nama) }}" required>
                        @if(session()->has('errors') && session('errors')->has('nama'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('nama') }}</div>
                        @endif
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ old('email', $guru->user->email) }}" required>
                        @if(session()->has('errors') && session('errors')->has('email'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('email') }}</div>
                        @endif
                    </div>

                    <!-- No HP -->
                    <div class="col-md-6 mb-3">
                        <label for="no_hp" class="form-label">No. HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" 
                               value="{{ old('no_hp', $guru->no_hp) }}">
                        @if(session()->has('errors') && session('errors')->has('no_hp'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('no_hp') }}</div>
                        @endif
                    </div>

                    <!-- Foto Baru -->
                    <div class="col-md-6 mb-3">
                        <label for="foto" class="form-label">Upload Foto Baru</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto</small>
                        @if(session()->has('errors') && session('errors')->has('foto'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('foto') }}</div>
                        @endif
                    </div>

                    <!-- Alamat -->
                    <div class="col-md-12 mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ old('alamat', $guru->alamat) }}</textarea>
                        @if(session()->has('errors') && session('errors')->has('alamat'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('alamat') }}</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('guru.profile.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection