<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\LogAktivitasController; // TAMBAHKAN INI
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\JadwalGuruController;
use App\Http\Controllers\Guru\KegiatanMengajarController;
use App\Http\Controllers\Guru\KehadiranController;
use App\Http\Controllers\Guru\LaporanGuruController;
use App\Http\Controllers\NotifikasiController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware(['web', 'guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware(['web', 'auth']);

// Notifikasi Routes
Route::middleware(['web', 'auth'])->prefix('notifikasi')->name('notifikasi.')->group(function () {
    Route::get('/', [NotifikasiController::class, 'index'])->name('index');
    Route::post('/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('read');
    Route::post('/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('read-all');
    Route::get('/unread-count', [NotifikasiController::class, 'getUnreadCount'])->name('unread-count');
});

// Admin Routes
Route::middleware(['web', 'auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('jadwal', JadwalController::class);
    
    // LOG AKTIVITAS ROUTES - UPDATE INI
    Route::prefix('log-aktivitas')->name('log-aktivitas.')->group(function () {
        Route::get('/', [LogAktivitasController::class, 'index'])->name('index');
        Route::delete('/{id}', [LogAktivitasController::class, 'destroy'])->name('destroy');
        Route::delete('/', [LogAktivitasController::class, 'destroyAll'])->name('destroy-all');
    });
    
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [AdminLaporanController::class, 'index'])->name('index');
        Route::post('/generate', [AdminLaporanController::class, 'generate'])->name('generate');
        Route::post('/download-pdf', [AdminLaporanController::class, 'downloadPDF'])->name('download-pdf');
    });
});

// Guru Routes
Route::middleware(['web', 'auth', 'guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    Route::get('/jadwal', [JadwalGuruController::class, 'index'])->name('jadwal.index');
    Route::resource('kegiatan', KegiatanMengajarController::class);
    
    Route::prefix('kehadiran')->name('kehadiran.')->group(function () {
        Route::get('/{kegiatan}/edit', [KehadiranController::class, 'edit'])->name('edit');
        Route::put('/{kegiatan}', [KehadiranController::class, 'update'])->name('update');
    });

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanGuruController::class, 'index'])->name('index');
        Route::post('/generate', [LaporanGuruController::class, 'generate'])->name('generate');
        Route::post('/download-pdf', [LaporanGuruController::class, 'downloadPDF'])->name('download-pdf');
    });

    // Log aktivitas guru (hanya view, tidak bisa hapus)
    Route::get('/log-aktivitas', function () {
        $logs = \App\Models\LogAktivitas::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('guru.log-aktivitas.index', compact('logs'));
    })->name('log-aktivitas');

    // Profile routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Guru\ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [\App\Http\Controllers\Guru\ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [\App\Http\Controllers\Guru\ProfileController::class, 'update'])->name('update');
        Route::get('/password', [\App\Http\Controllers\Guru\ProfileController::class, 'editPassword'])->name('password.edit');
        Route::put('/password', [\App\Http\Controllers\Guru\ProfileController::class, 'updatePassword'])->name('password.update');
    });
});