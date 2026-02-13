<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\GuruRepository;
use App\Repositories\KelasRepository;
use App\Repositories\SiswaRepository;
use App\Repositories\LogAktivitasRepository;
use App\Services\NotifikasiService;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;

class DashboardController extends Controller
{
    private $guruRepo;
    private $kelasRepo;
    private $siswaRepo;
    private $logRepo;

    public function __construct(
        GuruRepository $guruRepo,
        KelasRepository $kelasRepo,
        SiswaRepository $siswaRepo,
        LogAktivitasRepository $logRepo
    ) {
        $this->guruRepo = $guruRepo;
        $this->kelasRepo = $kelasRepo;
        $this->siswaRepo = $siswaRepo;
        $this->logRepo = $logRepo;
    }

    public function index()
    {
        $statistik = [
            'total_guru' => Guru::count(),
            'total_kelas' => Kelas::count(),
            'total_siswa' => Siswa::count(),
        ];

        $recentLogs = $this->logRepo->getRecent(10);
        
        // Instantiate NotifikasiService
        $notifikasiService = new NotifikasiService();
        $notifications = $notifikasiService->getRecentNotifications(auth()->id(), 5);

        return view('admin.dashboard', compact('statistik', 'recentLogs', 'notifications'));
    }
}