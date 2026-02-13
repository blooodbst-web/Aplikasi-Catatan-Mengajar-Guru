{{-- resources/views/admin/kelas/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-eye"></i> Detail Kelas</h2>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informasi Kelas</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <tr>
                    <th width="200">Nama Kelas</th>
                    <td><strong>{{ $kelas->nama_kelas }}</strong></td>
                </tr>
                <tr>
                    <th>Tingkat</th>
                    <td><span class="badge bg-info">{{ $kelas->tingkat }}</span></td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $kelas->jurusan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Wali Kelas</th>
                    <td>{{ $kelas->waliKelas->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kapasitas</th>
                    <td>{{ $kelas->kapasitas }} siswa</td>
                </tr>
                <tr>
                    <th>Jumlah Siswa</th>
                    <td>
                        <span class="badge bg-success">{{ $kelas->siswas->count() }} siswa</span>
                        @if($kelas->siswas->count() >= $kelas->kapasitas)
                            <span class="badge bg-danger">Penuh</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Dibuat Tanggal</th>
                    <td>{{ $kelas->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Daftar Siswa -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Daftar Siswa ({{ $kelas->siswas->count() }})</h5>
        </div>
        <div class="card-body">
            @if($kelas->siswas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelas->siswas as $index => $siswa)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $siswa->nis }}</td>
                                    <td>{{ $siswa->nama }}</td>
                                    <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center">Belum ada siswa di kelas ini</p>
            @endif
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex justify-content-between">
        <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <div>
            <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Tambahkan tombol kembali di bagian bawah --}}
<div class="d-flex justify-content-between mt-4">
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <div>
        <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

@endsection