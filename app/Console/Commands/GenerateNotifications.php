<?php
// app/Console/Commands/GenerateNotifications.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotifikasiService;

class GenerateNotifications extends Command
{
    protected $signature = 'notifikasi:generate';
    protected $description = 'Generate notifications for users';

    private $notifikasiService;

    public function __construct(NotifikasiService $notifikasiService)
    {
        parent::__construct();
        $this->notifikasiService = $notifikasiService;
    }

    public function handle()
    {
        $this->info('Generating notifications...');

        // Generate notifikasi jadwal hari ini
        $this->notifikasiService->generateNotifikasiJadwalHariIni();
        $this->info('✓ Jadwal hari ini notifications generated');

        // Generate reminder input kegiatan
        $this->notifikasiService->generateReminderInputKegiatan();
        $this->info('✓ Reminder notifications generated');

        // Generate alert siswa alpa
        $this->notifikasiService->generateAlertSiswaAlpa();
        $this->info('✓ Alert siswa alpa generated');

        // Delete old notifications (older than 30 days)
        $this->notifikasiService->deleteOldNotifications(30);
        $this->info('✓ Old notifications cleaned up');

        $this->info('All notifications generated successfully!');
    }
}