{{-- resources/views/admin/siswa/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-person-badge"></i> Data Siswa</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Siswa
            </a>
        </div>
    </div>

    <!-- Advanced Filter Card -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="bi bi-funnel"></i>  Search & Filter</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.siswa.index') }}" method="GET">
                <div class="row">
                    <!-- Search -->
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Cari NIS/Nama</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari NIS atau Nama..." value="{{ $search }}">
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

                    <!-- Filter Tingkat -->
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tingkat</label>
                        <select name="tingkat" class="form-select">
                            <option value="">Semua Tingkat</option>
                            @foreach($tingkatList as $t)
                                <option value="{{ $t }}" {{ $tingkat == $t ? 'selected' : '' }}>
                                    {{ $t }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Jurusan -->
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="form-select">
                            <option value="">Semua Jurusan</option>
                            @foreach($jurusanList as $j)
                                <option value="{{ $j }}" {{ $jurusan == $j ? 'selected' : '' }}>
                                    {{ $j }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Jenis Kelamin -->
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select">
                            <option value="">Semua</option>
                            <option value="L" {{ $jenisKelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $jenisKelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-md-1 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                @if($search || $kelasId || $tingkat || $jurusan || $jenisKelamin)
                    <div class="row">
                        <div class="col-12">
                            <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-x-circle"></i> Reset Filter
                            </a>
                            <span class="ms-2 text-muted">
                                <i class="bi bi-info-circle"></i> 
                                Menampilkan hasil filter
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
                            <th>NIS</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $index => $siswa)
                            <tr>
                                <td>{{ $siswas->firstItem() + $index }}</td>
                                <td>{{ $siswa->nis }}</td>
                                <td>{{ $siswa->nisn ?? '-' }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td><span class="badge bg-info">{{ $siswa->kelas->nama_kelas }}</span></td>
                                <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.siswa.show', $siswa->id) }}" 
                                           class="btn btn-sm btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.siswa.edit', $siswa->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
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
                                <td colspan="7" class="text-center text-muted">Data siswa tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Menampilkan {{ $siswas->firstItem() }} - {{ $siswas->lastItem() }} dari {{ $siswas->total() }} siswa
                </div>
                <div>
                    {{ $siswas->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection