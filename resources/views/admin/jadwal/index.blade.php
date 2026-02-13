{{-- resources/views/admin/jadwal/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Data Jadwal Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-calendar-week"></i> Data Jadwal Mengajar</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Jadwal
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Filter Form -->
            <form action="{{ route('admin.jadwal.index') }}" method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <select name="guru_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Guru</option>
                            @foreach($gurus as $g)
                                <option value="{{ $g->id }}" {{ $guruId == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="tahun_ajaran" class="form-control" 
                               placeholder="Tahun Ajaran (2024/2025)" value="{{ $tahunAjaran }}">
                    </div>
                    <div class="col-md-2">
                        <select name="semester" class="form-select">
                            <option value="">Semester</option>
                            <option value="Ganjil" {{ $semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ $semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                    @if($guruId || $tahunAjaran || $semester)
                        <div class="col-md-2">
                            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary w-100">
                                <i class="bi bi-x"></i> Reset
                            </a>
                        </div>
                    @endif
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Tahun Ajaran</th>
                            <th>Semester</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $index => $jadwal)
                            <tr>
                                <td>{{ $jadwals->firstItem() + $index }}</td>
                                <td>
                                    {{-- TAMBAHKAN NULL CHECK DI SINI --}}
                                    @if($jadwal->guru)
                                        {{ $jadwal->guru->nama }}
                                    @else
                                        <span class="badge bg-danger">Guru Tidak Ditemukan</span>
                                    @endif
                                </td>
                                <td><strong>{{ $jadwal->mata_pelajaran }}</strong></td>
                                <td>
                                    {{-- NULL CHECK UNTUK KELAS --}}
                                    @if($jadwal->kelas)
                                        <span class="badge bg-info">{{ $jadwal->kelas->nama_kelas }}</span>
                                    @else
                                        <span class="badge bg-danger">Kelas Tidak Ditemukan</span>
                                    @endif
                                </td>
                                <td>{{ $jadwal->hari }}</td>
                                <td>{{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}</td>
                                <td>{{ $jadwal->tahun_ajaran }}</td>
                                <td>{{ $jadwal->semester }}</td>
                                <td>
                                    @if($jadwal->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.jadwal.show', $jadwal->id) }}" 
                                           class="btn btn-sm btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" 
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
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
                                <td colspan="10" class="text-center text-muted">Data jadwal tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $jadwals->links() }}
            </div>
        </div>
    </div>
</div>
@endsection