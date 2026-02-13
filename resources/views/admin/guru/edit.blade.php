{{-- resources/views/admin/guru/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Guru')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit Guru</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- NIP -->
                    <div class="col-md-6 mb-3">
                        <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nip" name="nip" 
                               value="{{ old('nip', $guru->nip) }}" required>
                        @if(session()->has('errors') && session('errors')->has('nip'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('nip') }}</div>
                        @endif
                    </div>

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

                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                        @if(session()->has('errors') && session('errors')->has('password'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('password') }}</div>
                        @endif
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-6 mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @if(session()->has('errors') && session('errors')->has('jenis_kelamin'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jenis_kelamin') }}</div>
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

                    <!-- Alamat -->
                    <div class="col-md-12 mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ old('alamat', $guru->alamat) }}</textarea>
                        @if(session()->has('errors') && session('errors')->has('alamat'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('alamat') }}</div>
                        @endif
                    </div>

                    <!-- Foto Lama -->
                    @if($guru->foto)
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div>
                                <img src="{{ asset('storage/' . $guru->foto) }}" alt="Foto Guru" 
                                     class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        </div>
                    @endif

                    <!-- Foto Baru -->
                    <div class="col-md-6 mb-3">
                        <label for="foto" class="form-label">Foto Baru</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto</small>
                        @if(session()->has('errors') && session('errors')->has('foto'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('foto') }}</div>
                        @endif
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label for="is_active" class="form-label">Status</label>
                        <select class="form-select" id="is_active" name="is_active">
                            <option value="1" {{ old('is_active', $guru->user->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active', $guru->user->is_active) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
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