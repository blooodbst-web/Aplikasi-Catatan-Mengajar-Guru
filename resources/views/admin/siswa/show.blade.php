{{-- resources/views/admin/siswa/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-eye"></i> Detail Siswa</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <!-- Foto -->
                <div class="col-md-3 text-center mb-3">
                    @if($siswa->foto)
                        <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto Siswa" 
                             class="img-thumbnail mb-2" style="max-width: 200px;">
                    @else
                        <div class="bg-light p-5 rounded">
                            <i class="bi bi-person-circle text-muted" style="font-size: 5rem;"></i>
                        </div>
                    @endif
                </div>

                <!-- Data -->
                <div class="col-md-9">
                    <table class="table table-striped">
                        <tr>
                            <th width="200">NIS</th>
                            <td>{{ $siswa->nis }}</td>
                        </tr>
                        <tr>
                            <th>NISN</th>
                            <td>{{ $siswa->nisn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td><strong>{{ $siswa->nama }}</strong></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td><span class="badge bg-info">{{ $siswa->kelas->nama_kelas }}</span></td>
                        </tr>
                        <tr>
                            <th>Tempat, Tanggal Lahir</th>
                            <td>
                                {{ $siswa->tempat_lahir ?? '-' }}
                                @if($siswa->tanggal_lahir)
                                    , {{ $siswa->tanggal_lahir->format('d/m/Y') }}
                                    ({{ $siswa->tanggal_lahir->age }} tahun)
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $siswa->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Orang Tua</th>
                            <td>{{ $siswa->nama_ortu ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>No. HP Orang Tua</th>
                            <td>{{ $siswa->no_hp_ortu ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Terdaftar Sejak</th>
                            <td>{{ $siswa->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <div>
                    <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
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
    <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <div>
        <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

@endsection