<?php
// Simple icon generator for PWA
// Run: php public/generate-icons.php

$sizes = [16, 32, 72, 96, 128, 144, 152, 167, 180, 192, 384, 512];
$outputDir = __DIR__ . '/images/';

if (!file_exists($outputDir)) {
    mkdir($outputDir, 0755, true);
}

foreach ($sizes as $size) {
    $image = imagecreatetruecolor($size, $size);
    
    // Background gradient (purple)
    $purple1 = imagecolorallocate($image, 102, 126, 234); // #667eea
    $purple2 = imagecolorallocate($image, 118, 75, 162);  // #764ba2
    
    // Create gradient
    for ($y = 0; $y < $size; $y++) {
        $color = imagecolorallocate(
            $image,
            102 + (118 - 102) * $y / $size,
            126 + (75 - 126) * $y / $size,
            234 + (162 - 234) * $y / $size
        );
        imagefilledrectangle($image, 0, $y, $size, $y + 1, $color);
    }
    
    // Add white text "CM"
    $white = imagecolorallocate($image, 255, 255, 255);
    $fontSize = $size / 3;
    $text = "CM";
    
    // Use built-in font for simplicity
    $font = 5;
    $textWidth = imagefontwidth($font) * strlen($text);
    $textHeight = imagefontheight($font);
    $x = ($size - $textWidth) / 2;
    $y = ($size - $textHeight) / 2;
    
    imagestring($image, $font, $x, $y, $text, $white);
    
    // Save PNG
    $filename = $outputDir . "icon-{$size}x{$size}.png";
    imagepng($image, $filename);

    imagedestroy($image);

    echo "Generated: icon-{$size}x{$size}.png\n";
}

echo "All icons generated successfully!\n";