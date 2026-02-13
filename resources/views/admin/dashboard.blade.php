{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm welcome-banner">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2 text-white"><i class="bi bi-speedometer2"></i> Dashboard Admin</h2>
                            <p class="mb-0 text-white">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>! 👋</p>
                            <small class="text-white-50">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</small>
                        </div>
                        <div class="col-md-4 text-end d-none d-md-block">
                            <i class="bi bi-trophy text-white" style="font-size: 5rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifikasi Alert -->
    @if($notifications->where('is_read', false)->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-warning shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-warning">
                            <i class="bi bi-bell-fill"></i> Notifikasi Penting ({{ $notifications->where('is_read', false)->count() }})
                        </h5>
                        <div class="row">
                            @foreach($notifications->where('is_read', false)->take(3) as $notif)
                                <div class="col-md-4 mb-2">
                                    <div class="alert alert-{{ $notif->color }} mb-0">
                                        <i class="bi {{ $notif->icon }}"></i>
                                        <strong>{{ $notif->judul }}</strong><br>
                                        <small>{{ \Str::limit($notif->pesan, 60) }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if($notifications->where('is_read', false)->count() > 3)
                            <div class="text-end mt-2">
                                <a href="{{ route('notifikasi.index') }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-eye"></i> Lihat {{ $notifications->where('is_read', false)->count() - 3 }} Lainnya
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Statistik Cards dengan Animasi -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow-sm h-100" style="--card-color: #667eea; --card-color-dark: #764ba2;">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1 text-uppercase small fw-bold">Total Guru</p>
                            <h2 class="mb-0 fw-bold">{{ $statistik['total_guru'] }}</h2>
                            <small class="text-white-50">
                                <i class="bi bi-graph-up"></i> Guru Aktif
                            </small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-people" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.guru.index') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-arrow-right"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow-sm h-100" style="--card-color: #f093fb; --card-color-dark: #f5576c;">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1 text-uppercase small fw-bold">Total Kelas</p>
                            <h2 class="mb-0 fw-bold">{{ $statistik['total_kelas'] }}</h2>
                            <small class="text-white-50">
                                <i class="bi bi-check-circle"></i> Kelas Aktif
                            </small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-door-open" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.kelas.index') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-arrow-right"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow-sm h-100" style="--card-color: #4facfe; --card-color-dark: #00f2fe;">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1 text-uppercase small fw-bold">Total Siswa</p>
                            <h2 class="mb-0 fw-bold">{{ $statistik['total_siswa'] }}</h2>
                            <small class="text-white-50">
                                <i class="bi bi-mortarboard"></i> Siswa Aktif
                            </small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-person-badge" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.siswa.index') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-arrow-right"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card stat-card border-0 shadow-sm h-100" style="--card-color: #43e97b; --card-color-dark: #38f9d7;">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1 text-uppercase small fw-bold">Total Jadwal</p>
                            <h2 class="mb-0 fw-bold">{{ \App\Models\JadwalMengajar::where('is_active', true)->count() }}</h2>
                            <small class="text-white-50">
                                <i class="bi bi-calendar-check"></i> Jadwal Aktif
                            </small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-calendar-week" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-arrow-right"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-lightning-charge"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('admin.guru.create') }}" class="btn btn-primary w-100 py-3">
                                <i class="bi bi-plus-circle fs-3 d-block mb-2"></i>
                                Tambah Guru
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.kelas.create') }}" class="btn btn-success w-100 py-3">
                                <i class="bi bi-plus-circle fs-3 d-block mb-2"></i>
                                Tambah Kelas
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.siswa.create') }}" class="btn btn-info w-100 py-3">
                                <i class="bi bi-plus-circle fs-3 d-block mb-2"></i>
                                Tambah Siswa
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-warning w-100 py-3">
                                <i class="bi bi-plus-circle fs-3 d-block mb-2"></i>
                                Tambah Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Log Aktivitas Terbaru</h5>
                    <a href="{{ route('admin.log-aktivitas.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th><i class="bi bi-calendar"></i> Tanggal</th>
                                    <th><i class="bi bi-person"></i> User</th>
                                    <th><i class="bi bi-tag"></i> Role</th>
                                    <th><i class="bi bi-activity"></i> Aktivitas</th>
                                    <th><i class="bi bi-info-circle"></i> Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentLogs as $log)
                                    <tr>
                                        <td>
                                            <small class="text-muted">
                                                <i class="bi bi-clock"></i> {{ $log->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            <strong>{{ $log->user->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $log->user->role == 'admin' ? 'danger' : 'primary' }}">
                                                {{ ucfirst($log->user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> {{ $log->aktivitas }}
                                            </span>
                                        </td>
                                        <td>{{ $log->deskripsi ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-1"></i>
                                            <p class="mt-2">Belum ada aktivitas</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Animate numbers on card
    document.addEventListener('DOMContentLoaded', function() {
        const statCards = document.querySelectorAll('.stat-card h2');
        
        statCards.forEach(card => {
            const finalValue = parseInt(card.textContent);
            let currentValue = 0;
            const increment = Math.ceil(finalValue / 20);
            
            const counter = setInterval(() => {
                currentValue += increment;
                if (currentValue >= finalValue) {
                    card.textContent = finalValue;
                    clearInterval(counter);
                } else {
                    card.textContent = currentValue;
                }
            }, 50);
        });
    });
</script>
@endpush