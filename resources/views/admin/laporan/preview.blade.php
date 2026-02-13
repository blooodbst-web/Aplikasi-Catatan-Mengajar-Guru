{{-- resources/views/admin/laporan/preview.blade.php --}}
@extends('layouts.app')

@section('title', 'Preview Laporan')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-file-earmark-text"></i> Preview Laporan</h2>
        </div>
        <div class="col-md-6 text-end">
            <form action="{{ route('admin.laporan.download-pdf') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="guru_id" value="{{ $guru->id }}">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-file-pdf"></i> Download PDF
                </button>
            </form>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Header Laporan -->
            <div class="text-center mb-4">
                <h3>LAPORAN KEGIATAN MENGAJAR BULANAN</h3>
                <h5>Periode: {{ $periode }}</h5>
            </div>

            <!-- Informasi Guru -->
            <table class="table table-bordered mb-4">
                <tr>
                    <th width="200">Nama Guru</th>
                    <td>{{ $guru->nama }}</td>
                </tr>
                <tr>
                    <th>NIP</th>
                    <td>{{ $guru->nip }}</td>
                </tr>
                <tr>
                    <th>Periode</th>
                    <td>{{ $periode }}</td>
                </tr>
            </table>

            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Kegiatan Mengajar</h6>
                            <h2>{{ $total_kegiatan }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Total Jam Mengajar</h6>
                            <h2>{{ $total_jam }} Jam</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Jumlah Mata Pelajaran</h6>
                            <h2>{{ $per_mapel->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rincian Per Mata Pelajaran -->
            <h5 class="mb-3">Rincian Per Mata Pelajaran</h5>
            <table class="table table-striped table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>Jumlah Pertemuan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($per_mapel as $mapel => $data)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $mapel }}</td>
                            <td>{{ $data['jumlah'] }} kali</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Detail Kegiatan -->
            <h5 class="mb-3 mt-4">Detail Kegiatan Mengajar</h5>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-sm">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Materi</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kegiatan as $k)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $k->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $k->kelas->nama_kelas }}</td>
                                <td>{{ $k->jadwalMengajar->mata_pelajaran }}</td>
                                <td>{{ $k->materi }}</td>
                                <td>{{ date('H:i', strtotime($k->jam_mulai)) }} - {{ date('H:i', strtotime($k->jam_selesai)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada kegiatan mengajar pada periode ini</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="bi bi-file-earmark-text"></i> Preview Laporan</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary me-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <form action="{{ route('admin.laporan.download-pdf') }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="guru_id" value="{{ $guru->id }}">
            <input type="hidden" name="bulan" value="{{ $bulan }}">
            <input type="hidden" name="tahun" value="{{ $tahun }}">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Download PDF
            </button>
        </form>
    </div>
</div>

@endsection