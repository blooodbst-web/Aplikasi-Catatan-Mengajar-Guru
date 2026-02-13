{{-- resources/views/admin/kelas/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-door-open"></i> Data Kelas</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Kelas
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Search Form -->
            <form action="{{ route('admin.kelas.index') }}" method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Cari nama kelas..." value="{{ $search }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Cari
                            </button>
                            @if($search)
                                <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-x"></i> Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Tingkat</th>
                            <th>Jurusan</th>
                            <th>Wali Kelas</th>
                            <th>Jumlah Siswa</th>
                            <th>Kapasitas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelas as $index => $k)
                            <tr>
                                <td>{{ $kelas->firstItem() + $index }}</td>
                                <td><strong>{{ $k->nama_kelas }}</strong></td>
                                <td><span class="badge bg-info">{{ $k->tingkat }}</span></td>
                                <td>{{ $k->jurusan ?? '-' }}</td>
                                <td>{{ $k->waliKelas->nama ?? '-' }}</td>
                                <td>{{ $k->siswas_count ?? 0 }}</td>
                                <td>{{ $k->kapasitas }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.kelas.show', $k->id) }}" 
                                           class="btn btn-sm btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.kelas.edit', $k->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.kelas.destroy', $k->id) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
                                <td colspan="8" class="text-center text-muted">Data kelas tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $kelas->links() }}
            </div>
        </div>
    </div>
</div>
@endsection