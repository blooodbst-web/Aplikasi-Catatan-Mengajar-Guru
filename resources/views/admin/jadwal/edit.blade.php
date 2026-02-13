{{-- resources/views/admin/jadwal/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Jadwal Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-pencil"></i> Edit Jadwal Mengajar</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Guru -->
                    <div class="col-md-6 mb-3">
                        <label for="guru_id" class="form-label">Guru <span class="text-danger">*</span></label>
                        <select class="form-select" id="guru_id" name="guru_id" required>
                            <option value="">Pilih Guru</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" 
                                    {{ old('guru_id', $jadwal->guru_id) == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }}
                                </option>
                            @endforeach
                        </select>
                        @if(session()->has('errors') && session('errors')->has('guru_id'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('guru_id') }}</div>
                        @endif
                    </div>

                    <!-- Kelas -->
                    <div class="col-md-6 mb-3">
                        <label for="kelas_id" class="form-label">Kelas <span class="text-danger">*</span></label>
                        <select class="form-select" id="kelas_id" name="kelas_id" required>
                            <option value="">Pilih Kelas</option>
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" 
                                    {{ old('kelas_id', $jadwal->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        @if(session()->has('errors') && session('errors')->has('kelas_id'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('kelas_id') }}</div>
                        @endif
                    </div>

                    <!-- Mata Pelajaran -->
                    <div class="col-md-6 mb-3">
                        <label for="mata_pelajaran" class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mata_pelajaran" name="mata_pelajaran" 
                               value="{{ old('mata_pelajaran', $jadwal->mata_pelajaran) }}" required>
                        @if(session()->has('errors') && session('errors')->has('mata_pelajaran'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('mata_pelajaran') }}</div>
                        @endif
                    </div>

                    <!-- Hari -->
                    <div class="col-md-6 mb-3">
                        <label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                        <select class="form-select" id="hari" name="hari" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin" {{ old('hari', $jadwal->hari) == 'Senin' ? 'selected' : '' }}>Senin</option>
                            <option value="Selasa" {{ old('hari', $jadwal->hari) == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="Rabu" {{ old('hari', $jadwal->hari) == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="Kamis" {{ old('hari', $jadwal->hari) == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="Jumat" {{ old('hari', $jadwal->hari) == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="Sabtu" {{ old('hari', $jadwal->hari) == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                        </select>
                        @if(session()->has('errors') && session('errors')->has('hari'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('hari') }}</div>
                        @endif
                    </div>

                    <!-- Jam Mulai -->
                    <div class="col-md-6 mb-3">
                        <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" 
                               value="{{ old('jam_mulai', date('H:i', strtotime($jadwal->jam_mulai))) }}" required>
                        @if(session()->has('errors') && session('errors')->has('jam_mulai'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jam_mulai') }}</div>
                        @endif
                    </div>

                    <!-- Jam Selesai -->
                    <div class="col-md-6 mb-3">
                        <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                        <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" 
                               value="{{ old('jam_selesai', date('H:i', strtotime($jadwal->jam_selesai))) }}" required>
                        @if(session()->has('errors') && session('errors')->has('jam_selesai'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('jam_selesai') }}</div>
                        @endif
                    </div>

                    <!-- Tahun Ajaran -->
                    <div class="col-md-6 mb-3">
                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                               value="{{ old('tahun_ajaran', $jadwal->tahun_ajaran) }}" required>
                        @if(session()->has('errors') && session('errors')->has('tahun_ajaran'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('tahun_ajaran') }}</div>
                        @endif
                    </div>

                    <!-- Semester -->
                    <div class="col-md-6 mb-3">
                        <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
                        <select class="form-select" id="semester" name="semester" required>
                            <option value="">Pilih Semester</option>
                            <option value="Ganjil" {{ old('semester', $jadwal->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ old('semester', $jadwal->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                        @if(session()->has('errors') && session('errors')->has('semester'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('semester') }}</div>
                        @endif
                    </div>

                    <!-- Keterangan -->
                    <div class="col-md-12 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $jadwal->keterangan) }}</textarea>
                        @if(session()->has('errors') && session('errors')->has('keterangan'))
                            <div class="text-danger small mt-1">{{ session('errors')->first('keterangan') }}</div>
                        @endif
                    </div>

                    <!-- Status -->
                    <div class="col-md-6 mb-3">
                        <label for="is_active" class="form-label">Status</label>
                        <select class="form-select" id="is_active" name="is_active">
                            <option value="1" {{ old('is_active', $jadwal->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active', $jadwal->is_active) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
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