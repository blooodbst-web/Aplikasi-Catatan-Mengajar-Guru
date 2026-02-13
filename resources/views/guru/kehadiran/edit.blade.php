{{-- resources/views/guru/kehadiran/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Input Kehadiran Siswa')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-check2-square"></i> Input Kehadiran Siswa</h2>
        </div>
    </div>

    <!-- Info Kegiatan -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Tanggal:</strong><br>
                    {{ $kegiatan->tanggal->format('d/m/Y') }}
                </div>
                <div class="col-md-3">
                    <strong>Kelas:</strong><br>
                    {{ $kegiatan->kelas->nama_kelas }}
                </div>
                <div class="col-md-3">
                    <strong>Mata Pelajaran:</strong><br>
                    {{ $kegiatan->jadwalMengajar->mata_pelajaran }}
                </div>
                <div class="col-md-3">
                    <strong>Materi:</strong><br>
                    {{ $kegiatan->materi }}
                </div>
            </div>
        </div>
    </div>

    <!-- Form Kehadiran -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('guru.kehadiran.update', $kegiatan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">NIS</th>
                                <th width="30%">Nama Siswa</th>
                                <th width="20%">Status</th>
                                <th width="30%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kehadirans as $index => $kehadiran)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $kehadiran->siswa->nis }}</td>
                                    <td>{{ $kehadiran->siswa->nama }}</td>
                                    <td>
                                        <input type="hidden" name="kehadiran[{{ $index }}][siswa_id]" value="{{ $kehadiran->siswa_id }}">
                                        <select class="form-select" name="kehadiran[{{ $index }}][status]" required>
                                            <option value="Hadir" {{ $kehadiran->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                            <option value="Izin" {{ $kehadiran->status == 'Izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="Sakit" {{ $kehadiran->status == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="Alpa" {{ $kehadiran->status == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" 
                                               name="kehadiran[{{ $index }}][keterangan]" 
                                               value="{{ $kehadiran->keterangan }}"
                                               placeholder="Opsional">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> 
                    <strong>Tip:</strong> Gunakan Tab untuk berpindah antar field dengan cepat. Default status adalah "Hadir".
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('guru.kegiatan.show', $kegiatan->id) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Kehadiran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection