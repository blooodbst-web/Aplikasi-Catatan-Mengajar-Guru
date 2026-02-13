{{-- resources/views/components/notification-widget.blade.php --}}
<div class="card">
    <div class="card-header bg-warning text-white">
        <h6 class="mb-0">
            <i class="bi bi-bell"></i> Notifikasi Terbaru
        </h6>
    </div>
    <div class="card-body p-0">
        @forelse($notifications->take(5) as $notif)
            <div class="p-3 border-bottom {{ $notif->is_read ? '' : 'bg-light' }}">
                <div class="d-flex align-items-start">
                    <i class="bi {{ $notif->icon }} text-{{ $notif->color }} fs-5 me-2"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 small">{{ $notif->judul }}</h6>
                        <p class="mb-1 small text-muted">{{ \Str::limit($notif->pesan, 80) }}</p>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> {{ $notif->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center p-3 text-muted">
                <i class="bi bi-bell-slash"></i>
                <p class="mb-0 small">Tidak ada notifikasi</p>
            </div>
        @endforelse
    </div>
    <div class="card-footer text-center">
        <a href="{{ route('notifikasi.index') }}" class="text-decoration-none small">
            Lihat Semua Notifikasi
        </a>
    </div>
</div>