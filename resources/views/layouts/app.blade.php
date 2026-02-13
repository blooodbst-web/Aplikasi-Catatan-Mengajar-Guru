{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Catatan Mengajar">
    <meta name="description" content="Aplikasi Catatan Mengajar Guru - Kelola jadwal, kegiatan, dan kehadiran siswa">
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    
    <title>@yield('title', 'Aplikasi Catatan Mengajar')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark: #764ba2;
        }

        /* Dark Mode Variables */
        [data-bs-theme="dark"] {
            --bs-body-bg: #1a1d20;
            --bs-body-color: #dee2e6;
            --bs-card-bg: #212529;
            --bs-border-color: #495057;
        }

        body {
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
        }

        /* FIX: Dark Mode - Semua Element Putih Jadi Gelap */
        [data-bs-theme="dark"] .bg-light {
            background-color: #2d3238 !important;
        }

        [data-bs-theme="dark"] .card {
            background-color: #212529 !important;
            border-color: #495057 !important;
        }

        [data-bs-theme="dark"] .card-header.bg-white {
            background-color: #2d3238 !important;
            color: #dee2e6 !important;
        }

        [data-bs-theme="dark"] .table {
            color: #dee2e6;
        }

        [data-bs-theme="dark"] .table-light {
            background-color: #2d3238 !important;
            color: #dee2e6 !important;
        }

        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: #2d3238;
            border-color: #495057;
            color: #dee2e6;
        }

        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            background-color: #343a40;
            border-color: #667eea;
            color: #dee2e6;
        }

        [data-bs-theme="dark"] .dropdown-menu {
            background-color: #212529;
            border-color: #495057;
        }

        [data-bs-theme="dark"] .dropdown-item {
            color: #dee2e6;
        }

        [data-bs-theme="dark"] .dropdown-item:hover {
            background-color: #2d3238;
        }

        [data-bs-theme="dark"] .list-group-item {
            background-color: #212529;
            border-color: #495057;
            color: #dee2e6;
        }

        [data-bs-theme="dark"] .alert {
            background-color: #2d3238;
            border-color: #495057;
        }

        [data-bs-theme="dark"] footer {
            background-color: #2d3238 !important;
            color: #dee2e6;
        }

        /* FIX: Welcome Banner - Readable di Light & Dark Mode */
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
        }

        .welcome-banner * {
            color: white !important;
        }

        /* Navbar Fix - Ensure clickable */
        .navbar {
            z-index: 1030;
        }

        .nav-link {
            cursor: pointer;
            user-select: none;
        }

        /* Theme Toggle */
        .theme-toggle {
            cursor: pointer;
            font-size: 1.2rem;
            padding: 0.5rem;
            border-radius: 50%;
            transition: all 0.3s ease;
            background: transparent;
            border: none;
            color: white;
        }

        .theme-toggle:hover {
            background-color: rgba(255,255,255,0.2);
        }

        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            padding: 3px 7px;
            border-radius: 50%;
            background: #dc3545;
            color: white;
            font-size: 10px;
            font-weight: bold;
            animation: pulse 2s infinite;
            z-index: 10;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.15); }
        }

        /* Notification Dropdown */
        .notification-dropdown {
            width: 350px;
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-item {
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.2s;
            padding: 1rem;
        }

        .notification-item:hover {
            background-color: #f8f9fa;
        }

        [data-bs-theme="dark"] .notification-item {
            border-color: #495057;
        }

        [data-bs-theme="dark"] .notification-item:hover {
            background-color: #343a40;
        }

        .notification-item.unread {
            background-color: #e3f2fd;
        }

        [data-bs-theme="dark"] .notification-item.unread {
            background-color: #1e3a5f;
        }

        /* Profile Image */
        .profile-img-navbar {
            width: 32px;
            height: 32px;
            object-fit: cover;
            border: 2px solid white;
            border-radius: 50%;
        }

        /* Loading Overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255,255,255,0.3);
            border-top: 5px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Stats Cards */
        .stat-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-body {
            background: linear-gradient(135deg, var(--card-color) 0%, var(--card-color-dark) 100%);
            color: white !important;
        }

        .stat-card .card-body * {
            color: white !important;
        }

        /* Fade In Animation */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Mobile Responsive */
        @media (max-width: 767px) {
            .notification-dropdown {
                width: 90vw;
                max-width: 350px;
            }

            h1 { font-size: 1.75rem; }
            h2 { font-size: 1.5rem; }

            .stat-card {
                margin-bottom: 1rem;
            }

            .btn {
                padding: 0.75rem 1rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        [data-bs-theme="dark"] ::-webkit-scrollbar-track {
            background: #2d3238;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('guru.dashboard') }}">
                <i class="bi bi-journal-text"></i> Catatan Mengajar
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.guru.index') }}">
                                <i class="bi bi-people"></i> Guru
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.kelas.index') }}">
                                <i class="bi bi-door-open"></i> Kelas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.siswa.index') }}">
                                <i class="bi bi-person-badge"></i> Siswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.jadwal.index') }}">
                                <i class="bi bi-calendar-week"></i> Jadwal
                            </a>
                        </li>
                        <!-- Tambahkan Menu Log Aktivitas untuk Admin -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.log-aktivitas.index') }}">
                                <i class="bi bi-clock-history"></i> Log Aktivitas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.laporan.index') }}">
                                <i class="bi bi-file-earmark-text"></i> Laporan
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('guru.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('guru.jadwal.index') }}">
                                <i class="bi bi-calendar-week"></i> Jadwal
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('guru.kegiatan.index') }}">
                                <i class="bi bi-book"></i> Kegiatan Mengajar
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('guru.laporan.index') }}">
                                <i class="bi bi-file-earmark-text"></i> Laporan
                            </a>
                        </li>
                    @endif
                </ul>
                <ul class="navbar-nav align-items-center">
                    <!-- Dark Mode Toggle -->
                    <li class="nav-item">
                        <button class="theme-toggle nav-link" id="themeToggle" title="Toggle Dark Mode">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </li>

                    <!-- Notifikasi Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                            <i class="bi bi-bell-fill fs-5"></i>
                            <span class="notification-badge" id="notif-badge" style="display: none;">0</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notification-dropdown p-0" aria-labelledby="notificationDropdown">
                            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                <h6 class="mb-0"><i class="bi bi-bell"></i> Notifikasi</h6>
                                <form action="{{ route('notifikasi.read-all') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0">
                                        Tandai semua dibaca
                                    </button>
                                </form>
                            </div>
                            <div id="notification-list">
                                <div class="text-center p-3 text-muted">
                                    <i class="bi bi-bell-slash"></i> Tidak ada notifikasi
                                </div>
                            </div>
                            <div class="p-2 border-top text-center">
                                <a href="{{ route('notifikasi.index') }}" class="text-decoration-none small">
                                    Lihat Semua Notifikasi
                                </a>
                            </div>
                        </div>
                    </li>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" 
                           role="button" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                            @if(auth()->user()->role === 'guru')
                                @php
                                    $guru = \App\Models\Guru::where('user_id', auth()->id())->first();
                                @endphp
                                @if($guru && $guru->foto)
                                    <img src="{{ asset('storage/' . $guru->foto) }}" alt="Profile" class="profile-img-navbar me-2">
                                @else
                                    <i class="bi bi-person-circle fs-5 me-2"></i>
                                @endif
                            @else
                                <i class="bi bi-person-circle fs-5 me-2"></i>
                            @endif
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->role === 'guru')
                                <li>
                                    <a class="dropdown-item" href="{{ route('guru.profile.index') }}">
                                        <i class="bi bi-person"></i> Profile Saya
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4 fade-in">
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-light text-center text-muted py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Aplikasi Catatan Mengajar Guru</p>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // CSRF Token setup untuk AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Global Toast Notification
        function showToast(icon, title, timer = 3000) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: timer,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            Toast.fire({ icon, title });
        }

        // Dark Mode Toggle
        const themeToggle = document.getElementById('themeToggle');
        const htmlElement = document.documentElement;
        const themeIcon = themeToggle.querySelector('i');

        // Load saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        htmlElement.setAttribute('data-bs-theme', savedTheme);
        updateThemeIcon(savedTheme);

        themeToggle.addEventListener('click', () => {
            const currentTheme = htmlElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            htmlElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);

            showToast('success', `Mode ${newTheme === 'dark' ? 'Gelap' : 'Terang'} Aktif`, 1500);
        });

        function updateThemeIcon(theme) {
            if (theme === 'dark') {
                themeIcon.className = 'bi bi-sun-fill';
            } else {
                themeIcon.className = 'bi bi-moon-stars-fill';
            }
        }

        // Load notifications
        function loadNotifications() {
            fetch('{{ route('notifikasi.unread-count') }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notif-badge');
                    if (data.count > 0) {
                        badge.textContent = data.count > 9 ? '9+' : data.count;
                        badge.style.display = 'inline';
                    } else {
                        badge.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error loading notifications:', error));
        }

        // Loading overlay functions
        function showLoading() {
            $('#loadingOverlay').addClass('active');
        }

        function hideLoading() {
            $('#loadingOverlay').removeClass('active');
        }

        // Confirm delete handler for forms with onsubmit="return confirm()"
        $(document).ready(function() {
            // Load notifications on page load
            loadNotifications();
            // Refresh notifications every minute
            setInterval(loadNotifications, 60000);

            // Session notifications
            @if(session('success'))
                showToast('success', '{{ session('success') }}');
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'OK'
                });
            @endif

            @if(session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: '{{ session('warning') }}',
                    confirmButtonText: 'OK'
                });
            @endif

            @if(session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Informasi',
                    text: '{{ session('info') }}',
                    confirmButtonText: 'OK'
                });
            @endif

            // Handle form submissions with loading
            $('form').on('submit', function() {
                showLoading();
            });

            // Handle form confirm delete with SweetAlert2
            $('form[onsubmit*="confirm"]').each(function() {
                $(this).removeAttr('onsubmit');
                
                $(this).on('submit', function(e) {
                    e.preventDefault();
                    
                    const form = this;
                    
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            showLoading();
                            form.submit();
                        }
                    });
                });
            });

            // Handle button confirm delete (for buttons that trigger form submit)
            $('.btn-delete-confirm').on('click', function(e) {
                e.preventDefault();
                
                const form = $(this).closest('form');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoading();
                        form.submit();
                    }
                });
            });
        });

        // Error handling for AJAX requests
        $(document).ajaxError(function(event, jqxhr, settings, thrownError) {
            hideLoading();
            
            let message = 'Terjadi kesalahan pada server';
            if (jqxhr.responseJSON && jqxhr.responseJSON.message) {
                message = jqxhr.responseJSON.message;
            }
            
            if (jqxhr.status === 403) {
                message = 'Anda tidak memiliki izin untuk melakukan aksi ini';
            } else if (jqxhr.status === 404) {
                message = 'Data tidak ditemukan';
            } else if (jqxhr.status === 419) {
                message = 'Sesi Anda telah habis. Silakan login kembali';
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else if (jqxhr.status === 422) {
                message = 'Data yang dimasukkan tidak valid';
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: message,
                confirmButtonText: 'OK'
            });
        });

        // Success handling for AJAX requests (global)
        $(document).ajaxSuccess(function(event, xhr, settings) {
            // Hide loading if it's an AJAX request
            if (settings.url && settings.url.includes('ajax') || settings.type !== 'GET') {
                setTimeout(hideLoading, 500);
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>