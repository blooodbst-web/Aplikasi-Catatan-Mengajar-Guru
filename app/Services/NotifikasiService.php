<?php
// app/Services/NotifikasiService.php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\User;
use App\Models\Guru;
use App\Models\JadwalMengajar;
use App\Models\KegiatanMengajar;
use App\Models\KehadiranSiswa;
use Carbon\Carbon;

class NotifikasiService
{
    public function __construct()
    {
        //
    }

    public function generateNotifikasiJadwalHariIni()
    {
        $hari = Carbon::now()->locale('id')->dayName;
        $hariMapping = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $hariIndo = $hariMapping[$hari] ?? $hari;

        // Get jadwal hari ini
        $jadwals = JadwalMengajar::with(['guru.user', 'kelas'])
            ->where('hari', $hariIndo)
            ->where('is_active', true)
            ->get();

        foreach ($jadwals as $jadwal) {
            // TAMBAHKAN NULL CHECK DI SINI
            if (!$jadwal->guru || !$jadwal->guru->user) {
                continue; // Skip jika guru atau user tidak ada
            }

            // Cek apakah sudah ada notifikasi hari ini
            $exists = Notifikasi::byUser($jadwal->guru->user_id)
                ->byTipe('jadwal_hari_ini')
                ->whereDate('created_at', Carbon::today())
                ->exists();

            if (!$exists) {
                Notifikasi::create([
                    'user_id' => $jadwal->guru->user_id,
                    'tipe' => 'jadwal_hari_ini',
                    'judul' => 'Jadwal Mengajar Hari Ini',
                    'pesan' => "Anda memiliki jadwal mengajar {$jadwal->mata_pelajaran} di kelas {$jadwal->kelas->nama_kelas} pada {$jadwal->jam_mulai} - {$jadwal->jam_selesai}",
                    'data' => [
                        'jadwal_id' => $jadwal->id,
                        'mata_pelajaran' => $jadwal->mata_pelajaran,
                        'kelas' => $jadwal->kelas->nama_kelas,
                        'jam_mulai' => $jadwal->jam_mulai,
                        'jam_selesai' => $jadwal->jam_selesai,
                    ],
                ]);
            }
        }
    }

    public function generateReminderInputKegiatan()
    {
        $kemarin = Carbon::yesterday();
        $hariKemarin = $kemarin->locale('id')->dayName;
        $hariMapping = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];
        $hariIndo = $hariMapping[$hariKemarin] ?? $hariKemarin;

        // Get jadwal kemarin
        $jadwals = JadwalMengajar::with(['guru.user', 'kelas'])
            ->where('hari', $hariIndo)
            ->where('is_active', true)
            ->get();

        foreach ($jadwals as $jadwal) {
            // TAMBAHKAN NULL CHECK DI SINI
            if (!$jadwal->guru || !$jadwal->guru->user) {
                continue; // Skip jika guru atau user tidak ada
            }

            // Cek apakah sudah input kegiatan kemarin
            $kegiatanExists = KegiatanMengajar::where('jadwal_mengajar_id', $jadwal->id)
                ->where('guru_id', $jadwal->guru_id)
                ->whereDate('tanggal', $kemarin)
                ->exists();

            if (!$kegiatanExists) {
                // Cek apakah sudah ada reminder
                $reminderExists = Notifikasi::byUser($jadwal->guru->user_id)
                    ->byTipe('reminder_input')
                    ->whereDate('created_at', Carbon::today())
                    ->where('data->jadwal_id', $jadwal->id)
                    ->exists();

                if (!$reminderExists) {
                    Notifikasi::create([
                        'user_id' => $jadwal->guru->user_id,
                        'tipe' => 'reminder_input',
                        'judul' => 'Reminder Input Kegiatan Mengajar',
                        'pesan' => "Anda belum menginput kegiatan mengajar {$jadwal->mata_pelajaran} di kelas {$jadwal->kelas->nama_kelas} untuk tanggal {$kemarin->format('d/m/Y')}",
                        'data' => [
                            'jadwal_id' => $jadwal->id,
                            'tanggal' => $kemarin->format('Y-m-d'),
                            'mata_pelajaran' => $jadwal->mata_pelajaran,
                            'kelas' => $jadwal->kelas->nama_kelas,
                        ],
                    ]);
                }
            }
        }
    }

    public function generateAlertSiswaAlpa()
    {
        // Ambil data 30 hari terakhir
        $startDate = Carbon::now()->subDays(30);

        // Hitung siswa yang sering alpa (>= 3 kali dalam 30 hari)
        $siswaAlpa = KehadiranSiswa::with(['siswa.kelas', 'siswa'])
            ->where('status', 'Alpa')
            ->where('created_at', '>=', $startDate)
            ->get()
            ->groupBy('siswa_id')
            ->filter(function ($group) {
                return $group->count() >= 3;
            });

        // Get all admin users
        $admins = User::where('role', 'admin')->get();

        foreach ($siswaAlpa as $siswaId => $kehadirans) {
            $siswa = $kehadirans->first()->siswa;
            
            // TAMBAHKAN NULL CHECK DI SINI
            if (!$siswa || !$siswa->kelas) {
                continue; // Skip jika siswa atau kelas tidak ada
            }

            $jumlahAlpa = $kehadirans->count();

            foreach ($admins as $admin) {
                // Cek apakah sudah ada alert hari ini untuk siswa ini
                $alertExists = Notifikasi::byUser($admin->id)
                    ->byTipe('alert_alpa')
                    ->whereDate('created_at', Carbon::today())
                    ->where('data->siswa_id', $siswaId)
                    ->exists();

                if (!$alertExists) {
                    Notifikasi::create([
                        'user_id' => $admin->id,
                        'tipe' => 'alert_alpa',
                        'judul' => 'Alert Siswa Sering Alpa',
                        'pesan' => "Siswa {$siswa->nama} dari kelas {$siswa->kelas->nama_kelas} telah alpa sebanyak {$jumlahAlpa} kali dalam 30 hari terakhir",
                        'data' => [
                            'siswa_id' => $siswaId,
                            'nama_siswa' => $siswa->nama,
                            'kelas' => $siswa->kelas->nama_kelas,
                            'jumlah_alpa' => $jumlahAlpa,
                        ],
                    ]);
                }
            }
        }
    }

    public function getUnreadCount($userId)
    {
        return Notifikasi::byUser($userId)->unread()->count();
    }

    public function getRecentNotifications($userId, $limit = 10)
    {
        return Notifikasi::byUser($userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function markAsRead($notifikasiId)
    {
        $notifikasi = Notifikasi::find($notifikasiId);
        if ($notifikasi) {
            $notifikasi->markAsRead();
        }
    }

    public function markAllAsRead($userId)
    {
        Notifikasi::byUser($userId)->unread()->update(['is_read' => true]);
    }

    public function deleteOldNotifications($days = 30)
    {
        $date = Carbon::now()->subDays($days);
        Notifikasi::where('created_at', '<', $date)->delete();
    }
}