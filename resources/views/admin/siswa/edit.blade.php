{{-- resources/views/admin/siswa/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit Siswa</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- NIS -->
                    <div class="col-md-6 mb-3">
                        <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nis" name="nis" 
                               value="{{ old('nis', $siswa->nis) }}" required>
                        @if(session()->has('errors') && session('errors')->has('nis'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('nis') }}</div>
                        @endif
                    </div>

                    <!-- NISN -->
                    <div class="col-md-6 mb-3">
                        <label for="nisn" class="form-label">NISN</label>
                        <input type="text" class="form-control" id="nisn" name="nisn" 
                               value="{{ old('nisn', $siswa->nisn) }}">
                        @if(session()->has('errors') && session('errors')->has('nisn'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('nisn') }}</div>
                        @endif
                    </div>

                    <!-- Nama -->
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" 
                               value="{{ old('nama', $siswa->nama) }}" required>
                        @if(session()->has('errors') && session('errors')->has('nama'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('nama') }}</div>
                        @endif
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="col-md-6 mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @if(session()->has('errors') && session('errors')->has('jenis_kelamin'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jenis_kelamin') }}</div>
                        @endif
                    </div>

                    <!-- Kelas -->
                    <div class="col-md-6 mb-3">
                        <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select class="form-select" id="kelas_id" name="kelas_id" required>
                            <option value="">Pilih Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" 
                                    {{ old('kelas_id', $siswa->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @if(session()->has('errors') && session('errors')->has('kelas_id'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('kelas_id') }}</div>
                        @endif
                    </div>

                    <!-- Tempat Lahir -->
                    <div class="col-md-6 mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" 
                               value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}">
                        @if(session()->has('errors') && session('errors')->has('tempat_lahir'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('tempat_lahir') }}</div>
                        @endif
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                               value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}">
                        @if(session()->has('errors') && session('errors')->has('tanggal_lahir'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('tanggal_lahir') }}</div>
                        @endif
                    </div>

                    <!-- Nama Orang Tua -->
                    <div class="col-md-6 mb-3">
                        <label for="nama_ortu" class="form-label">Nama Orang Tua</label>
                        <input type="text" class="form-control" id="nama_ortu" name="nama_ortu" 
                               value="{{ old('nama_ortu', $siswa->nama_ortu) }}">
                        @if(session()->has('errors') && session('errors')->has('nama_ortu'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('nama_ortu') }}</div>
                        @endif
                    </div>

                    <!-- No HP Orang Tua -->
                    <div class="col-md-6 mb-3">
                        <label for="no_hp_ortu" class="form-label">No. HP Orang Tua</label>
                        <input type="text" class="form-control" id="no_hp_ortu" name="no_hp_ortu" 
                               value="{{ old('no_hp_ortu', $siswa->no_hp_ortu) }}">
                        @if(session()->has('errors') && session('errors')->has('no_hp_ortu'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('no_hp_ortu') }}</div>
                        @endif
                    </div>

                    <!-- Alamat -->
                    <div class="col-md-12 mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ old('alamat', $siswa->alamat) }}</textarea>
                        @if(session()->has('errors') && session('errors')->has('alamat'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('alamat') }}</div>
                        @endif
                    </div>

                    <!-- Foto Lama -->
                    @if($siswa->foto)
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <div>
                                <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto Siswa" 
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
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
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