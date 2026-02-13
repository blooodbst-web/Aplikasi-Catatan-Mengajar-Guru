{{-- resources/views/admin/log-aktivitas/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2><i class="bi bi-clock-history"></i> Log Aktivitas</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
            
            @can('delete_logs')
            <button id="delete-all-logs" class="btn btn-danger ms-2">
                <i class="bi bi-trash"></i> Hapus Semua Log
            </button>
            @endcan
        </div>
    </div>

    <!-- Debug Info -->
    <div class="alert alert-info mb-4">
        <i class="bi bi-info-circle"></i> 
        <strong>Informasi:</strong> 
        <ul class="mb-0">
            <li>Fitur hapus menggunakan <strong>soft delete</strong></li>
            <li>Data tetap tersimpan di database dengan timestamp <code>deleted_at</code></li>
            <li>Jumlah log aktif: <strong>{{ $logs->total() }}</strong></li>
            <li>Mode: <strong>{{ app()->environment() }}</strong></li>
        </ul>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="log-table">
                    <thead class="table-primary">
                        <tr>
                            <th width="50">No</th>
                            <th>Tanggal & Waktu</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Aktivitas</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                            @can('delete_logs')
                            <th width="100" class="text-center">Aksi</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $index => $log)
                            <tr id="log-row-{{ $log->id }}" class="{{ $log->deleted_at ? 'table-danger' : '' }}">
                                <td>{{ $logs->firstItem() + $index }}</td>
                                <td>
                                    <small>{{ $log->created_at->format('d/m/Y') }}</small><br>
                                    <span class="text-muted">{{ $log->created_at->format('H:i:s') }}</span>
                                </td>
                                <td>{{ $log->user->name ?? 'User Dihapus' }}</td>
                                <td>
                                    @if(isset($log->user) && $log->user->role === 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @else
                                        <span class="badge bg-primary">Guru</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $log->aktivitas }}</span>
                                </td>
                                <td>{{ $log->deskripsi ?? '-' }}</td>
                                <td>
                                    <code>{{ $log->ip_address }}</code>
                                </td>
                                @can('delete_logs')
                                <td class="text-center">
                                    @if($log->deleted_at)
                                        <span class="badge bg-secondary">Sudah Dihapus</span>
                                        <small class="d-block">{{ $log->deleted_at->format('d/m/Y H:i') }}</small>
                                    @else
                                        <button class="btn btn-sm btn-outline-danger delete-log-btn" 
                                                data-id="{{ $log->id }}"
                                                data-user="{{ $log->user->name ?? 'User Tidak Dikenal' }}"
                                                data-activity="{{ $log->aktivitas }}"
                                                title="Hapus Log">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    @endif
                                </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" 
                                    class="text-center text-muted py-4">
                                    <i class="bi bi-clock-history fs-1 mb-3 d-block"></i>
                                    <p>Belum ada log aktivitas</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($logs->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Debug Panel -->
    @if(auth()->user()->role === 'admin' && app()->environment('local'))
    <div class="card mt-4">
        <div class="card-header bg-warning">
            <i class="bi bi-bug"></i> Debug Info
        </div>
        <div class="card-body">
            <pre class="mb-0"><code>
Total Logs in Database: {{ \App\Models\LogAktivitas::count() }}
Active Logs: {{ \App\Models\LogAktivitas::whereNull('deleted_at')->count() }}
Deleted Logs: {{ \App\Models\LogAktivitas::whereNotNull('deleted_at')->count() }}
            </code></pre>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Hapus log tunggal
    $(document).on('click', '.delete-log-btn', function() {
        const logId = $(this).data('id');
        const userName = $(this).data('user');
        const activity = $(this).data('activity');

        Swal.fire({
            title: 'Hapus Log Aktivitas?',
            html: `
                <p>Apakah Anda yakin ingin menghapus log berikut?</p>
                <div class="text-start">
                    <p><strong>User:</strong> ${userName}</p>
                    <p><strong>Aktivitas:</strong> ${activity}</p>
                </div>
                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Soft Delete:</strong> Data akan ditandai sebagai dihapus tetapi tetap tersimpan di database.
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
            cancelButtonText: '<i class="bi bi-x-circle"></i> Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Menghapus...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p>Sedang menghapus log aktivitas...</p>
                            <small class="text-muted">Menggunakan soft delete</small>
                        </div>
                    `,
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        // Tambahkan loading spinner
                        Swal.showLoading();
                    }
                });

                // Ajax request untuk hapus log
                $.ajax({
                    url: '{{ route("admin.log-aktivitas.destroy", ":id") }}'.replace(':id', logId),
                    type: 'DELETE',
                    dataType: 'json',
                    success: function(response) {
                        console.log('Delete response:', response);
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 2000,
                                timerProgressBar: true,
                                showConfirmButton: false,
                                willClose: () => {
                                    // Hapus baris dari tabel
                                    const $row = $(`#log-row-${logId}`);
                                    $row.addClass('table-danger');
                                    $row.find('.delete-log-btn').replaceWith(`
                                        <span class="badge bg-secondary">Sudah Dihapus</span>
                                        <small class="d-block">${new Date().toLocaleDateString('id-ID')}</small>
                                    `);
                                    
                                    // Update count
                                    const totalLogs = $('#log-table tbody tr:not(:has(td[colspan]))').length;
                                    if (totalLogs === 0) {
                                        setTimeout(() => {
                                            location.reload();
                                        }, 1000);
                                    }
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Delete error:', xhr.responseText);
                        
                        let message = 'Terjadi kesalahan pada server';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        } else if (xhr.status === 0) {
                            message = 'Tidak dapat terhubung ke server';
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            html: `
                                <p>${message}</p>
                                <small class="text-muted">Status: ${xhr.status}</small>
                            `,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });

    // Hapus semua log
    $('#delete-all-logs').click(function() {
        const totalLogs = $('#log-table tbody tr:not(:has(td[colspan]))').length;
        
        if (totalLogs === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Info',
                text: 'Tidak ada log yang dapat dihapus',
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }

        Swal.fire({
            title: 'HAPUS SEMUA LOG?',
            html: `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <strong>KONFIRMASI HAPUS MASSAL</strong>
                </div>
                <p>Anda akan menghapus <strong>${totalLogs} log aktivitas</strong> dari sistem.</p>
                <div class="text-start bg-light p-3 rounded mt-3">
                    <p class="mb-1"><i class="bi bi-info-circle-fill text-primary"></i> Menggunakan <strong>soft delete</strong></p>
                    <p class="mb-1"><i class="bi bi-info-circle-fill text-primary"></i> Data tetap tersimpan di database</p>
                    <p class="mb-1"><i class="bi bi-info-circle-fill text-primary"></i> Dapat dipulihkan jika diperlukan</p>
                </div>
                <p class="mt-3">Ketik <strong>HAPUS ${totalLogs}</strong> untuk konfirmasi:</p>
                <input type="text" id="confirm-text" class="form-control" placeholder="HAPUS ${totalLogs}">
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash3"></i> HAPUS SEMUA',
            cancelButtonText: '<i class="bi bi-x-lg"></i> BATAL',
            reverseButtons: true,
            focusConfirm: false,
            preConfirm: () => {
                const confirmText = document.getElementById('confirm-text').value;
                const expectedText = `HAPUS ${totalLogs}`;
                if (confirmText !== expectedText) {
                    Swal.showValidationMessage(`Ketik "${expectedText}" untuk melanjutkan`);
                }
                return confirmText;
            }
        }).then((result) => {
            if (result.isConfirmed && result.value === `HAPUS ${totalLogs}`) {
                // Show loading
                Swal.fire({
                    title: 'Menghapus...',
                    html: `
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-2" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p>Sedang menghapus ${totalLogs} log aktivitas...</p>
                            <div class="progress mt-3">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                     role="progressbar" style="width: 0%"></div>
                            </div>
                        </div>
                    `,
                    allowOutsideClick: false,
                    showConfirmButton: false
                });

                // Ajax request untuk hapus semua log
                $.ajax({
                    url: '{{ route("admin.log-aktivitas.destroy-all") }}',
                    type: 'DELETE',
                    dataType: 'json',
                    success: function(response) {
                        console.log('Delete all response:', response);
                        
                        if (response.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK',
                                willClose: () => {
                                    location.reload();
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Delete all error:', xhr.responseText);
                        
                        let message = 'Terjadi kesalahan pada server';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: message,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush