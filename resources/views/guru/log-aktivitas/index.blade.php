{{-- resources/views/guru/log-aktivitas/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Log Aktivitas Saya')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-clock-history"></i> Log Aktivitas Saya</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('guru.dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal & Waktu</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                <td><span class="badge bg-success">{{ $log->aktivitas }}</span></td>
                                <td>{{ $log->deskripsi ?? '-' }}</td>
                                <td><small>{{ $log->ip_address }}</small></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada log aktivitas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection