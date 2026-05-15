<?php
/**
 * Extracts vendor.zip into laravel-app/vendor/
 * Upload to web root alongside vendor.zip, visit once, then DELETE BOTH.
 * https://store.waterliftsolar.africa/extract-vendor.php?key=wl-setup-2026
 */
if (($_GET['key'] ?? '') !== 'wl-setup-2026') { http_response_code(403); die('Forbidden.'); }

set_time_limit(300);
ini_set('memory_limit', '512M');

$zipFile  = __DIR__ . '/vendor.zip';
$dest     = __DIR__ . '/laravel-app/vendor';

echo "<pre style='font-family:monospace;font-size:13px;padding:20px;'>";
echo "Waterlift Energy — Vendor Extractor\n";
echo str_repeat('─', 50) . "\n\n";

if (!file_exists($zipFile)) {
    echo "✗ vendor.zip not found at web root. Upload it first.\n";
    exit;
}

echo "✓ vendor.zip found (" . round(filesize($zipFile)/1024/1024, 1) . " MB)\n";

if (!class_exists('ZipArchive')) {
    echo "✗ ZipArchive not available on this PHP build.\n";
    exit;
}

$zip = new ZipArchive();
$res = $zip->open($zipFile);
if ($res !== true) {
    echo "✗ Could not open zip (error code $res)\n";
    exit;
}

echo "✓ Zip opened — " . number_format($zip->numFiles) . " files\n";
echo "  Extracting to: $dest\n\n";
echo "  Please wait...\n";
flush();

if (!is_dir($dest)) {
    mkdir($dest, 0775, true);
}

$extracted = 0;
$failed    = 0;

for ($i = 0; $i < $zip->numFiles; $i++) {
    // Normalize Windows backslashes to forward slashes
    $name     = str_replace('\\', '/', $zip->getNameIndex($i));
    $fullPath = $dest . '/' . $name;

    // Directory entry
    if (substr($name, -1) === '/') {
        if (!is_dir($fullPath)) {
            @mkdir($fullPath, 0775, true);
        }
        continue;
    }

    // File entry — ensure parent dir exists
    $dir = dirname($fullPath);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }

    $contents = $zip->getFromIndex($i);
    if ($contents === false) {
        $failed++;
        continue;
    }

    if (file_put_contents($fullPath, $contents) !== false) {
        @chmod($fullPath, 0664);
        $extracted++;
    } else {
        $failed++;
    }

    // Print progress every 500 files
    if ($extracted % 500 === 0) {
        echo "  ... $extracted files extracted\n";
        flush();
    }
}

$zip->close();

echo "\n✓ Done! Extracted: $extracted files";
if ($failed) echo " | ✗ Failed: $failed";
echo "\n\n";

// Quick sanity check
$checks = [
    'autoload.php'                                     => "$dest/autoload.php",
    'symfony/deprecation-contracts/function.php'       => "$dest/symfony/deprecation-contracts/function.php",
    'laravel/framework/src/Illuminate/Foundation/Application.php' => "$dest/laravel/framework/src/Illuminate/Foundation/Application.php",
];
echo "Sanity checks:\n";
foreach ($checks as $label => $path) {
    echo (file_exists($path) ? '✓' : '✗') . " $label\n";
}

echo "\n⚠ DELETE this file and vendor.zip from File Manager now.\n";
echo "  Then visit: /fixup.php?key=wl-setup-2026 to run migrations.\n";
echo "</pre>";
