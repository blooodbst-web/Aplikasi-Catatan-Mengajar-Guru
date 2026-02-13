{{-- resources/views/guru/kegiatan/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kegiatan Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-book"></i> Kegiatan Mengajar Saya</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('guru.kegiatan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Input Kegiatan Mengajar
            </a>
        </div>
    </div>

    <!-- Advanced Filter Card -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="bi bi-funnel"></i> Advanced Search & Filter</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('guru.kegiatan.index') }}" method="GET">
                <div class="row">
                    <!-- Tanggal Mulai -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                    </div>

                    <!-- Tanggal Akhir -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                    </div>

                    <!-- Filter Kelas -->
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Mata Pelajaran -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mata_pelajaran" class="form-select">
                            <option value="">Semua Mapel</option>
                            @foreach($mataPelajaranList as $mapel)
                                <option value="{{ $mapel }}" {{ $mataPelajaran == $mapel ? 'selected' : '' }}>
                                    {{ $mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Button -->
                    <div class="col-md-1 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                @if($startDate || $endDate || $kelasId || $mataPelajaran)
                    <div class="row">
                        <div class="col-12">
                            <a href="{{ route('guru.kegiatan.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-x-circle"></i> Reset Filter
                            </a>
                            <span class="ms-2 text-muted">
                                <i class="bi bi-info-circle"></i> 
                                Menampilkan hasil filter
                                @if($startDate && $endDate)
                                    dari {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} 
                                    s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                                @endif
                            </span>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Materi</th>
                            <th>Jam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kegiatans as $index => $kegiatan)
                            <tr>
                                <td>{{ $kegiatans->firstItem() + $index }}</td>
                                <td>{{ $kegiatan->tanggal->format('d/m/Y') }}</td>
                                <td><span class="badge bg-info">{{ $kegiatan->kelas->nama_kelas }}</span></td>
                                <td>{{ $kegiatan->jadwalMengajar->mata_pelajaran }}</td>
                                <td>{{ \Str::limit($kegiatan->materi, 50) }}</td>
                                <td>{{ date('H:i', strtotime($kegiatan->jam_mulai)) }} - {{ date('H:i', strtotime($kegiatan->jam_selesai)) }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('guru.kegiatan.show', $kegiatan->id) }}" 
                                           class="btn btn-sm btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('guru.kegiatan.edit', $kegiatan->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="{{ route('guru.kehadiran.edit', $kegiatan->id) }}" 
                                           class="btn btn-sm btn-success" title="Kehadiran">
                                            <i class="bi bi-check2-square"></i>
                                        </a>
                                        <form action="{{ route('guru.kegiatan.destroy', $kegiatan->id) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada kegiatan mengajar</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    @if($kegiatans->total() > 0)
                        Menampilkan {{ $kegiatans->firstItem() }} - {{ $kegiatans->lastItem() }} dari {{ $kegiatans->total() }} kegiatan
                    @endif
                </div>
                <div>
                    {{ $kegiatans->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Setelah closing </div> card terakhir, tambahkan: --}}
<div class="mt-3">
    <a href="{{ route('guru.dashboard') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

@endsection