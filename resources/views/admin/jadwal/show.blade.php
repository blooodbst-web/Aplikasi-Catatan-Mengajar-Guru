{{-- resources/views/admin/jadwal/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Jadwal Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-eye"></i> Detail Jadwal Mengajar</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <tr>
                    <th width="200">Guru</th>
                    <td>{{ $jadwal->guru->nama }}</td>
                </tr>
                <tr>
                    <th>Mata Pelajaran</th>
                    <td><strong>{{ $jadwal->mata_pelajaran }}</strong></td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td><span class="badge bg-info">{{ $jadwal->kelas->nama_kelas }}</span></td>
                </tr>
                <tr>
                    <th>Hari</th>
                    <td>{{ $jadwal->hari }}</td>
                </tr>
                <tr>
                    <th>Jam</th>
                    <td>{{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}</td>
                </tr>
                <tr>
                    <th>Tahun Ajaran</th>
                    <td>{{ $jadwal->tahun_ajaran }}</td>
                </tr>
                <tr>
                    <th>Semester</th>
                    <td>{{ $jadwal->semester }}</td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td>{{ $jadwal->keterangan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($jadwal->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Dibuat Tanggal</th>
                    <td>{{ $jadwal->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>

            <hr>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <div>
                    <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tambahkan tombol kembali di bagian bawah --}}
<div class="d-flex justify-content-between mt-4">
    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <div>
        <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

@endsection