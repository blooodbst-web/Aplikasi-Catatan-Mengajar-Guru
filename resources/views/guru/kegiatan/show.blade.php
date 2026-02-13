{{-- resources/views/guru/kegiatan/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Kegiatan Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-eye"></i> Detail Kegiatan Mengajar</h2>
        </div>
    </div>

    <!-- Informasi Kegiatan -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informasi Kegiatan</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @if($kegiatan->dokumentasi)
                    <div class="col-md-4 mb-3">
                        <img src="{{ asset('storage/' . $kegiatan->dokumentasi) }}" alt="Dokumentasi" 
                             class="img-fluid rounded">
                    </div>
                @endif

                <div class="col-md-{{ $kegiatan->dokumentasi ? '8' : '12' }}">
                    <table class="table table-striped">
                        <tr>
                            <th width="200">Tanggal</th>
                            <td>{{ $kegiatan->tanggal->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td><span class="badge bg-info">{{ $kegiatan->kelas->nama_kelas }}</span></td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td><strong>{{ $kegiatan->jadwalMengajar->mata_pelajaran }}</strong></td>
                        </tr>
                        <tr>
                            <th>Jam</th>
                            <td>{{ date('H:i', strtotime($kegiatan->jam_mulai)) }} - {{ date('H:i', strtotime($kegiatan->jam_selesai)) }}</td>
                        </tr>
                        <tr>
                            <th>Materi</th>
                            <td>{{ $kegiatan->materi }}</td>
                        </tr>
                        <tr>
                            <th>Metode Pembelajaran</th>
                            <td>{{ $kegiatan->metode_pembelajaran ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <h6>Deskripsi Kegiatan:</h6>
                    <p class="text-justify">{{ $kegiatan->deskripsi_kegiatan }}</p>
                </div>

                @if($kegiatan->catatan)
                    <div class="col-12 mt-2">
                        <h6>Catatan:</h6>
                        <p class="text-justify">{{ $kegiatan->catatan }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kehadiran Siswa -->
    <div class="card">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Kehadiran Siswa</h5>
            <a href="{{ route('guru.kehadiran.edit', $kegiatan->id) }}" class="btn btn-light btn-sm">
                <i class="bi bi-pencil"></i> Edit Kehadiran
            </a>
        </div>
        <div class="card-body">
            <!-- Statistik Kehadiran -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h6>Hadir</h6>
                            <h2>{{ $kegiatan->kehadiranSiswas->where('status', 'Hadir')->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h6>Izin</h6>
                            <h2>{{ $kegiatan->kehadiranSiswas->where('status', 'Izin')->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h6>Sakit</h6>
                            <h2>{{ $kegiatan->kehadiranSiswas->where('status', 'Sakit')->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h6>Alpa</h6>
                            <h2>{{ $kegiatan->kehadiranSiswas->where('status', 'Alpa')->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Kehadiran -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kegiatan->kehadiranSiswas as $kehadiran)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $kehadiran->siswa->nis }}</td>
                                <td>{{ $kehadiran->siswa->nama }}</td>
                                <td>
                                    @if($kehadiran->status == 'Hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($kehadiran->status == 'Izin')
                                        <span class="badge bg-warning">Izin</span>
                                    @elseif($kehadiran->status == 'Sakit')
                                        <span class="badge bg-info">Sakit</span>
                                    @else
                                        <span class="badge bg-danger">Alpa</span>
                                    @endif
                                </td>
                                <td>{{ $kehadiran->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex justify-content-between">
        <a href="{{ route('guru.kegiatan.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <div>
            <a href="{{ route('guru.kegiatan.edit', $kegiatan->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('guru.kegiatan.destroy', $kegiatan->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection