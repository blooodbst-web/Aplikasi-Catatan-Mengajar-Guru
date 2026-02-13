{{-- resources/views/notifikasi/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-bell"></i> Notifikasi</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('guru.dashboard') }}" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
            <form action="{{ route('notifikasi.read-all') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-all"></i> Tandai Semua Dibaca
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="notification-items">
                @forelse($notifications as $notif)
                    <div class="notification-item p-3 {{ $notif->is_read ? '' : 'unread' }}">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="bi {{ $notif->icon }} text-{{ $notif->color }} fs-3"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    {{ $notif->judul }}
                                    @if(!$notif->is_read)
                                        <span class="badge bg-danger">Baru</span>
                                    @endif
                                </h6>
                                <p class="mb-1 text-muted">{{ $notif->pesan }}</p>
                                <small class="text-muted">
                                    <i class="bi bi-clock"></i> {{ $notif->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div>
                                @if(!$notif->is_read)
                                    <form action="{{ route('notifikasi.read', $notif->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-check"></i> Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center p-5 text-muted">
                        <i class="bi bi-bell-slash fs-1"></i>
                        <p class="mt-2">Tidak ada notifikasi</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection