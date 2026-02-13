{{-- resources/views/guru/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm welcome-banner">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2 text-white"><i class="bi bi-speedometer2"></i> Dashboard Guru</h2>
                            <p class="mb-0 text-white">Selamat datang kembali, <strong>{{ $guru->nama }}</strong>! 👋</p>
                            <small class="text-white-50">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</small>
                        </div>
                        <div class="col-md-4 text-end d-none d-md-block">
                            @if($guru->foto)
                                <img src="{{ asset('storage/' . $guru->foto) }}" alt="Profile" 
                                    class="rounded-circle border border-3 border-white" 
                                    style="width: 100px; height: 100px; object-fit: cover;">
                            @else
                                <i class="bi bi-person-circle text-white" style="font-size: 5rem; opacity: 0.3;"></i>
                            @endif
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
                @foreach($notifications->where('is_read', false)->take(3) as $notif)
                    <div class="alert alert-{{ $notif->color }} alert-dismissible fade show shadow-sm" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="bi {{ $notif->icon }} fs-3 me-3"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">
                                    <i class="bi bi-bell-fill"></i> {{ $notif->judul }}
                                </h6>
                                <p class="mb-2">{{ $notif->pesan }}</p>
                                @if($notif->tipe == 'reminder_input')
                                    <a href="{{ route('guru.kegiatan.create') }}" class="btn btn-sm btn-{{ $notif->color }}">
                                        <i class="bi bi-plus-circle"></i> Input Sekarang
                                    </a>
                                @endif
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endforeach
                @if($notifications->where('is_read', false)->count() > 3)
                    <div class="text-end">
                        <a href="{{ route('notifikasi.index') }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-eye"></i> Lihat {{ $notifications->where('is_read', false)->count() - 3 }} Notifikasi Lainnya
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card stat-card border-0 shadow-sm h-100" style="--card-color: #667eea; --card-color-dark: #764ba2;">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1 text-uppercase small fw-bold">Total Kegiatan Mengajar</p>
                            <h2 class="mb-0 fw-bold">{{ $statistik['total_kegiatan'] }}</h2>
                            <small class="text-white-50">
                                <i class="bi bi-graph-up"></i> Semua Kegiatan
                            </small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-book" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card stat-card border-0 shadow-sm h-100" style="--card-color: #43e97b; --card-color-dark: #38f9d7;">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-white-50 mb-1 text-uppercase small fw-bold">Kegiatan Bulan Ini</p>
                            <h2 class="mb-0 fw-bold">{{ $statistik['kegiatan_bulan_ini'] }}</h2>
                            <small class="text-white-50">
                                <i class="bi bi-calendar-check"></i> {{ \Carbon\Carbon::now()->format('F Y') }}
                            </small>
                        </div>
                        <div class="bg-white bg-opacity-25 rounded-circle p-3">
                            <i class="bi bi-calendar-event" style="font-size: 2.5rem;"></i>
                        </div>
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
                        <div class="col-md-4">
                            <a href="{{ route('guru.kegiatan.create') }}" class="btn btn-primary w-100 py-3">
                                <i class="bi bi-plus-circle fs-3 d-block mb-2"></i>
                                Input Kegiatan Mengajar
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('guru.jadwal.index') }}" class="btn btn-info w-100 py-3">
                                <i class="bi bi-calendar-week fs-3 d-block mb-2"></i>
                                Lihat Jadwal
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('guru.laporan.index') }}" class="btn btn-success w-100 py-3">
                                <i class="bi bi-file-earmark-text fs-3 d-block mb-2"></i>
                                Generate Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Jadwal Hari Ini -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-day"></i> Jadwal Hari Ini</h5>
                </div>
                <div class="card-body">
                    @if(count($jadwalHariIni) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($jadwalHariIni as $jadwal)
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <span class="badge bg-primary">{{ $jadwal['mata_pelajaran'] }}</span>
                                            </h6>
                                            <small class="text-muted">
                                                <i class="bi bi-door-open"></i> {{ $jadwal['kelas']['nama_kelas'] }}
                                            </small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-clock"></i> {{ date('H:i', strtotime($jadwal['jam_mulai'])) }} - {{ date('H:i', strtotime($jadwal['jam_selesai'])) }}
                                            </small>
                                        </div>
                                        <a href="{{ route('guru.kegiatan.create') }}" class="btn btn-sm btn-success">
                                            <i class="bi bi-plus-circle"></i> Input
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-calendar-x fs-1"></i>
                            <p class="mt-2">Tidak ada jadwal hari ini</p>
                            <small>Nikmati waktu istirahat Anda! 😊</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kegiatan Terbaru -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Kegiatan Terbaru</h5>
                    <a href="{{ route('guru.kegiatan.index') }}" class="btn btn-sm btn-light">
                        <i class="bi bi-eye"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @if($recentKegiatan->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentKegiatan as $kegiatan)
                                <a href="{{ route('guru.kegiatan.show', $kegiatan->id) }}" 
                                   class="list-group-item list-group-item-action px-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $kegiatan->materi }}</h6>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i> {{ $kegiatan->tanggal->format('d/m/Y') }}
                                            </small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="bi bi-door-open"></i> {{ $kegiatan->kelas->nama_kelas }}
                                            </small>
                                        </div>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1"></i>
                            <p class="mt-2">Belum ada kegiatan mengajar</p>
                            <a href="{{ route('guru.kegiatan.create') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle"></i> Input Kegiatan
                            </a>
                        </div>
                    @endif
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