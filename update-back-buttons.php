<?php
/**
 * Script Otomatis Tambah Tombol Kembali di Semua View
 * Lokasi: Root Project (sejajar dengan artisan)
 * Cara Pakai: php update-back-buttons.php
 */

echo "========================================\n";
echo "  AUTO ADD BACK BUTTON TO ALL VIEWS   \n";
echo "========================================\n\n";

// Daftar file yang perlu ditambah tombol kembali
$viewFiles = [
    // ADMIN - Guru
    [
        'file' => 'resources/views/admin/guru/show.blade.php',
        'route' => 'admin.guru.index',
        'text' => 'Kembali ke Daftar Guru'
    ],
    
    // ADMIN - Kelas
    [
        'file' => 'resources/views/admin/kelas/show.blade.php',
        'route' => 'admin.kelas.index',
        'text' => 'Kembali ke Daftar Kelas'
    ],
    
    // ADMIN - Siswa
    [
        'file' => 'resources/views/admin/siswa/show.blade.php',
        'route' => 'admin.siswa.index',
        'text' => 'Kembali ke Daftar Siswa'
    ],
    
    // ADMIN - Jadwal
    [
        'file' => 'resources/views/admin/jadwal/show.blade.php',
        'route' => 'admin.jadwal.index',
        'text' => 'Kembali ke Daftar Jadwal'
    ],
    
    // ADMIN - Log Aktivitas
    [
        'file' => 'resources/views/admin/log-aktivitas/index.blade.php',
        'route' => 'admin.dashboard',
        'text' => 'Kembali ke Dashboard',
        'position' => 'top'
    ],
    
    // GURU - Jadwal
    [
        'file' => 'resources/views/guru/jadwal/index.blade.php',
        'route' => 'guru.dashboard',
        'text' => 'Kembali ke Dashboard',
        'position' => 'bottom'
    ],
    
    // GURU - Kegiatan
    [
        'file' => 'resources/views/guru/kegiatan/index.blade.php',
        'route' => 'guru.dashboard',
        'text' => 'Kembali ke Dashboard',
        'position' => 'bottom'
    ],
    
    // GURU - Log Aktivitas
    [
        'file' => 'resources/views/guru/log-aktivitas/index.blade.php',
        'route' => 'guru.dashboard',
        'text' => 'Kembali ke Dashboard',
        'position' => 'top'
    ],
    
    // Notifikasi (Admin & Guru)
    [
        'file' => 'resources/views/notifikasi/index.blade.php',
        'route' => 'dynamic', // Will be handled specially
        'text' => 'Kembali ke Dashboard',
        'position' => 'top'
    ],
];

$updated = 0;
$skipped = 0;
$notFound = 0;

foreach ($viewFiles as $config) {
    $filePath = $config['file'];
    
    echo "Processing: {$filePath}\n";
    
    // Check if file exists
    if (!file_exists($filePath)) {
        echo "  ✗ File not found!\n\n";
        $notFound++;
        continue;
    }
    
    // Read file content
    $content = file_get_contents($filePath);
    
    // Check if back button already exists
    if (strpos($content, 'bi-arrow-left') !== false) {
        echo "  - Already has back button (skipped)\n\n";
        $skipped++;
        continue;
    }
    
    // Generate back button HTML
    if ($config['route'] === 'dynamic') {
        // For notifikasi - dynamic route based on user role
        $backButtonHtml = '
    <a href="{{ auth()->user()->role === \'admin\' ? route(\'admin.dashboard\') : route(\'guru.dashboard\') }}" class="btn btn-secondary me-2">
        <i class="bi bi-arrow-left"></i> ' . $config['text'] . '
    </a>';
    } else {
        $backButtonHtml = '
    <a href="{{ route(\'' . $config['route'] . '\') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> ' . $config['text'] . '
    </a>';
    }
    
    // Add back button based on position
    $position = $config['position'] ?? 'bottom';
    
    if ($position === 'top') {
        // Add to header section (after h2)
        if (preg_match('/<div class="col-md-6 text-end">(.*?)<\/div>/s', $content, $matches)) {
            // Already has text-end div, add button there
            $newContent = str_replace(
                '<div class="col-md-6 text-end">',
                '<div class="col-md-6 text-end">' . $backButtonHtml,
                $content
            );
        } else {
            // Add new text-end div
            $newContent = preg_replace(
                '/(<h2>.*?<\/h2>.*?<\/div>)/s',
                '$1' . "\n" . '    <div class="col-md-6 text-end">' . $backButtonHtml . "\n    </div>",
                $content
            );
        }
    } else {
        // Add to bottom (before @endsection)
        $newContent = str_replace(
            '@endsection',
            "\n" . '<div class="mt-4">' . $backButtonHtml . "\n" . '</div>' . "\n\n" . '@endsection',
            $content
        );
    }
    
    // Write back to file
    if (file_put_contents($filePath, $newContent)) {
        echo "  ✓ Successfully added back button!\n\n";
        $updated++;
    } else {
        echo "  ✗ Failed to write file!\n\n";
    }
}

// Summary
echo "========================================\n";
echo "               SUMMARY                 \n";
echo "========================================\n";
echo "✓ Updated: {$updated} files\n";
echo "- Skipped: {$skipped} files (already has back button)\n";
echo "✗ Not Found: {$notFound} files\n";
echo "========================================\n\n";

if ($updated > 0) {
    echo "✓ Done! Back buttons added successfully.\n";
    echo "  Run: php artisan view:clear\n\n";
} else {
    echo "No files were updated.\n\n";
}