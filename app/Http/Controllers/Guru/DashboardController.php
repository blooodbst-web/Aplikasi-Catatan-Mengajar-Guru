<?php
// app/Http/Controllers/Guru/DashboardController.php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Repositories\GuruRepository;
use App\Repositories\JadwalRepository;
use App\Repositories\KegiatanMengajarRepository;
use App\Services\NotifikasiService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private $guruRepo;
    private $jadwalRepo;
    private $kegiatanRepo;

    public function __construct(
        GuruRepository $guruRepo,
        JadwalRepository $jadwalRepo,
        KegiatanMengajarRepository $kegiatanRepo
    ) {
        $this->guruRepo = $guruRepo;
        $this->jadwalRepo = $jadwalRepo;
        $this->kegiatanRepo = $kegiatanRepo;
    }

    public function index()
    {
        $user = auth()->user();
        $guru = $this->guruRepo->getByUserId($user->id);

        if (!$guru) {
            abort(403, 'Data guru tidak ditemukan');
        }

        // Statistik
        $statistik = [
            'total_kegiatan' => $this->kegiatanRepo->countByGuru($guru->id),
            'kegiatan_bulan_ini' => $this->kegiatanRepo->countByGuruAndMonth($guru->id, now()->month, now()->year),
        ];

        // Jadwal hari ini
        $hariIni = Carbon::now()->locale('id')->dayName;
        $hariMapping = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $hari = $hariMapping[$hariIni] ?? $hariIni;

        $jadwalHariIni = $this->jadwalRepo->getByGuruAndHari($guru->id, $hari);

        // Recent kegiatan
        $recentKegiatan = $this->kegiatanRepo->getByGuruPaginated($guru->id, 5);

        // Instantiate NotifikasiService di sini
        $notifikasiService = new NotifikasiService();
        $notifications = $notifikasiService->getRecentNotifications(auth()->id(), 5);

        return view('guru.dashboard', compact('guru', 'statistik', 'jadwalHariIni', 'recentKegiatan', 'notifications'));
    }
}