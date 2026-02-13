{{-- resources/views/guru/jadwal/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <h2><i class="bi bi-calendar-week"></i> Jadwal Mengajar Saya</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Filter Hari -->
            <form action="{{ route('guru.jadwal.index') }}" method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <select name="hari" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Hari</option>
                            <option value="Senin" {{ $hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                            <option value="Selasa" {{ $hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                            <option value="Rabu" {{ $hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                            <option value="Kamis" {{ $hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                            <option value="Jumat" {{ $hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                            <option value="Sabtu" {{ $hari == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                        </select>
                    </div>
                    @if($hari)
                        <div class="col-md-2">
                            <a href="{{ route('guru.jadwal.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x"></i> Reset
                            </a>
                        </div>
                    @endif
                </div>
            </form>

            @if($jadwals->count() > 0)
                <!-- Group by Hari -->
                @php
                    $groupedJadwal = $jadwals->groupBy('hari');
                    $hariUrutan = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                @endphp

                @foreach($hariUrutan as $hariItem)
                    @if(isset($groupedJadwal[$hariItem]))
                        <div class="mb-4">
                            <h5 class="bg-primary text-white p-2 rounded">
                                <i class="bi bi-calendar-day"></i> {{ $hariItem }}
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Jam</th>
                                            <th>Mata Pelajaran</th>
                                            <th>Kelas</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Semester</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($groupedJadwal[$hariItem]->sortBy('jam_mulai') as $jadwal)
                                            <tr>
                                                <td>
                                                    <strong>{{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }}</strong>
                                                </td>
                                                <td>{{ $jadwal->mata_pelajaran }}</td>
                                                <td><span class="badge bg-info">{{ $jadwal->kelas->nama_kelas }}</span></td>
                                                <td>{{ $jadwal->tahun_ajaran }}</td>
                                                <td>{{ $jadwal->semester }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @endforeach
            @else
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> Tidak ada jadwal mengajar
                </div>
            @endif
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