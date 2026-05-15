<?php
/**
 * OG Image Generator — Waterlift Energy
 * Generates public/images/og-image.png (1200×630px)
 *
 * Upload hero-2.png to the same folder as this file, then visit this URL.
 * Delete this file after running.
 */

// Prevent PHP warnings from triggering Laravel's error handler
error_reporting(E_ERROR);
@ini_set('display_errors', '0');

// ── CONFIG ────────────────────────────────────────────────────────────────────
$bgFilename   = 'hero-2.png';
$brand        = [38,  34,  97];   // #262261 deep indigo
$accent       = [238, 127, 35];   // #ee7f23 orange
$overlayAlpha = 72;               // 0=transparent 100=solid overlay
// ─────────────────────────────────────────────────────────────────────────────

// ── Find the Laravel app root ─────────────────────────────────────────────────
function findLaravelRoot(string $startDir): ?string {
    $dir = $startDir;
    for ($i = 0; $i < 6; $i++) {
        if (file_exists($dir . '/artisan')) return $dir;
        foreach (glob($dir . '/*/artisan') ?: [] as $f) {
            return dirname($f);
        }
        $dir = dirname($dir);
    }
    return null;
}

$laravelRoot = findLaravelRoot(__DIR__);

// ── Directory listing for diagnostics ────────────────────────────────────────
$dirsNearScript = [];
$scanDir = __DIR__;
foreach (scandir($scanDir) ?: [] as $entry) {
    if ($entry === '.' || $entry === '..') continue;
    $full = $scanDir . '/' . $entry;
    $dirsNearScript[] = (is_dir($full) ? '[dir] ' : '[file] ') . $entry;
}
$parentDir  = dirname(__DIR__);
$dirsParent = [];
foreach (scandir($parentDir) ?: [] as $entry) {
    if ($entry === '.' || $entry === '..') continue;
    $full = $parentDir . '/' . $entry;
    $dirsParent[] = (is_dir($full) ? '[dir] ' : '[file] ') . $entry;
}
$logoPath    = $laravelRoot ? $laravelRoot . '/public/images/logo.png' : null;

// ── Find the background image ─────────────────────────────────────────────────
$bgSearchPaths = array_filter([
    __DIR__      . '/' . $bgFilename,   // same folder as this script  ← upload here
    $laravelRoot ? $laravelRoot . '/public/' . $bgFilename : null,
    $laravelRoot ? $laravelRoot . '/' . $bgFilename : null,
    dirname(__DIR__) . '/' . $bgFilename,
]);
$bgPath = null;
foreach ($bgSearchPaths as $p) {
    if ($p && file_exists($p)) { $bgPath = $p; break; }
}
$W = 1200; $H = 630;

// Determine a writable output path
$imagesDir  = $laravelRoot ? $laravelRoot . '/public/images' : __DIR__ . '/images';
$outputPath = null;

if (!is_dir($imagesDir)) {
    @mkdir($imagesDir, 0755, true);
}
if (is_dir($imagesDir)) {
    @chmod($imagesDir, 0755);
}
if (is_writable($imagesDir)) {
    $outputPath = $imagesDir . '/og-image.png';
} elseif ($laravelRoot && is_writable($laravelRoot . '/public')) {
    $outputPath = $laravelRoot . '/public/og-image.png';
} elseif (is_writable(__DIR__)) {
    $outputPath = __DIR__ . '/og-image.png';
}

if (!extension_loaded('gd')) {
    die('<b style="color:red">ERROR:</b> GD extension is not enabled on this server.');
}

// ── Canvas ────────────────────────────────────────────────────────────────────
$canvas = imagecreatetruecolor($W, $H);
imagealphablending($canvas, true);
imagesavealpha($canvas, true);

// ── Background image ──────────────────────────────────────────────────────────
$bgLoaded = false;
if ($bgPath && file_exists($bgPath)) {
    $ext = strtolower(pathinfo($bgPath, PATHINFO_EXTENSION));
    $bg  = match($ext) {
        'jpg', 'jpeg' => imagecreatefromjpeg($bgPath),
        'png'         => imagecreatefrompng($bgPath),
        'webp'        => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($bgPath) : null,
        default       => null,
    };

    if ($bg) {
        $bw = imagesx($bg); $bh = imagesy($bg);
        // Cover-fit: scale so the image fills 1200×630, then centre-crop
        $scale = max($W / $bw, $H / $bh);
        $sw = (int)($bw * $scale); $sh = (int)($bh * $scale);
        $sx = (int)(($sw - $W) / 2); $sy = (int)(($sh - $H) / 2);
        $tmp = imagecreatetruecolor($sw, $sh);
        imagecopyresampled($tmp, $bg, 0, 0, 0, 0, $sw, $sh, $bw, $bh);
        imagecopy($canvas, $tmp, 0, 0, $sx, $sy, $W, $H);
        imagedestroy($bg);
        imagedestroy($tmp);
        $bgLoaded = true;
    }
}

if (!$bgLoaded) {
    // Solid brand blue fallback
    $fill = imagecolorallocate($canvas, ...$brand);
    imagefilledrectangle($canvas, 0, 0, $W, $H, $fill);
}

// ── Brand colour overlay ──────────────────────────────────────────────────────
$overlay = imagecreatetruecolor($W, $H);
$fill    = imagecolorallocate($overlay, ...$brand);
imagefilledrectangle($overlay, 0, 0, $W, $H, $fill);
imagecopymerge($canvas, $overlay, 0, 0, 0, 0, $W, $H, $overlayAlpha);
imagedestroy($overlay);

// ── Orange accent bar (left edge) ─────────────────────────────────────────────
$accentBar = imagecolorallocate($canvas, ...$accent);
imagefilledrectangle($canvas, 0, 0, 8, $H, $accentBar);

// ── Logo ──────────────────────────────────────────────────────────────────────
if (file_exists($logoPath)) {
    $logo = imagecreatefrompng($logoPath);
    imagealphablending($logo, true);
    $lw = imagesx($logo); $lh = imagesy($logo);
    $maxLogoW = 260; $maxLogoH = 140;
    $scale    = min($maxLogoW / $lw, $maxLogoH / $lh);
    $nw = (int)($lw * $scale); $nh = (int)($lh * $scale);
    $lx = 80; $ly = 100;
    imagecopyresampled($canvas, $logo, $lx, $ly, 0, 0, $nw, $nh, $lw, $lh);
    imagedestroy($logo);
}

// ── Text ──────────────────────────────────────────────────────────────────────
// Try to find a system TTF font (common on Linux hosting)
$boldPaths = [
    '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
    '/usr/share/fonts/dejavu/DejaVuSans-Bold.ttf',
    '/usr/share/fonts/TTF/DejaVuSans-Bold.ttf',
    '/usr/share/fonts/truetype/freefont/FreeSansBold.ttf',
    '/usr/share/fonts/truetype/ubuntu/Ubuntu-B.ttf',
    '/usr/share/fonts/truetype/liberation/LiberationSans-Bold.ttf',
    '/usr/share/fonts/liberation/LiberationSans-Bold.ttf',
    '/usr/share/fonts/truetype/lato/Lato-Bold.ttf',
    '/usr/share/fonts/google-crosextra-carlito/Carlito-Bold.ttf',
    '/usr/share/fonts/truetype/open-sans/OpenSans-Bold.ttf',
    '/usr/share/fonts/opentype/urw-base35/NimbusSans-Bold.otf',
];
$fontBold = null;
foreach ($boldPaths as $f) { if (file_exists($f)) { $fontBold = $f; break; } }

$regPaths = [
    '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
    '/usr/share/fonts/dejavu/DejaVuSans.ttf',
    '/usr/share/fonts/TTF/DejaVuSans.ttf',
    '/usr/share/fonts/truetype/freefont/FreeSans.ttf',
    '/usr/share/fonts/truetype/ubuntu/Ubuntu-R.ttf',
    '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf',
    '/usr/share/fonts/liberation/LiberationSans-Regular.ttf',
    '/usr/share/fonts/truetype/lato/Lato-Regular.ttf',
    '/usr/share/fonts/truetype/open-sans/OpenSans-Regular.ttf',
];
$fontReg = null;
foreach ($regPaths as $f) { if (file_exists($f)) { $fontReg = $f; break; } }

$white       = imagecolorallocate($canvas, 255, 255, 255);
$whiteLight  = imagecolorallocate($canvas, 200, 198, 220);
$accentCol   = imagecolorallocate($canvas, ...$accent);

if ($fontBold && function_exists('imagettftext')) {
    // TTF rendering — looks great
    imagettftext($canvas, 46, 0, 80, 340, $white,      $fontBold, 'Waterlift Energy Limited');
    imagettftext($canvas, 22, 0, 80, 390, $whiteLight, $fontReg ?? $fontBold, 'Water & Energy Solutions in Kenya');
    imagettftext($canvas, 16, 0, 80, 560, $accentCol,  $fontReg ?? $fontBold, 'store.waterliftsolar.africa');
} else {
    // GD built-in fonts — fallback
    imagestring($canvas, 5, 80, 310, 'Waterlift Energy Limited',       $white);
    imagestring($canvas, 4, 80, 350, 'Water & Energy Solutions in Kenya', $whiteLight);
    imagestring($canvas, 3, 80, 540, 'store.waterliftsolar.africa',     $accentCol);
}

// ── Thin white line separator ─────────────────────────────────────────────────
$lineCol = imagecolorallocate($canvas, 255, 255, 255);
imageline($canvas, 80, 415, 500, 415, $lineCol);

// ── Save ──────────────────────────────────────────────────────────────────────
$saved = false;
if ($outputPath) {
    $saved = imagepng($canvas, $outputPath, 9);
}
imagedestroy($canvas);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>OG Image Generator — Waterlift Energy</title>
<style>
  body { font-family: sans-serif; background: #f5f5f5; padding: 2rem; }
  h1   { color: #262261; }
  img  { border: 1px solid #e5e7eb; border-radius: 8px; max-width: 100%; margin-top: 1rem; }
  .ok  { color: #16a34a; font-weight: bold; }
  .err { color: #dc2626; font-weight: bold; }
  .warn { background: #fef9c3; border: 1px solid #fde047; border-radius: 8px;
          padding: .8rem 1.2rem; margin-top: 1.5rem; font-size: 0.875rem; }
</style>
</head>
<body>
<h1>OG Image Generator</h1>

<?php if ($saved): ?>
<?php
$inImages = str_contains($outputPath, '/public/images/');
$previewUrl = $inImages ? '/images/og-image.png' : '/og-image.png';
?>
<p class="ok">✅ og-image.png saved to: <code><?= htmlspecialchars($outputPath) ?></code></p>
<?php if (!$inImages): ?>
<p style="color:#b45309;font-weight:600;">
    ⚠️ Saved to <code>public/</code> (not <code>public/images/</code>) because images/ was not writable.<br>
    After checking the preview below, move the file: rename <code>public/og-image.png</code> → <code>public/images/og-image.png</code>
    using your file manager/FTP.
</p>
<?php endif; ?>
<p style="color:#6b7280;font-size:.875rem">
    Script folder (<code><?= htmlspecialchars(__DIR__) ?></code>):<br>
    <code style="font-size:.75rem"><?= implode('<br>', array_map('htmlspecialchars', $dirsNearScript)) ?></code><br><br>
    Parent folder (<code><?= htmlspecialchars($parentDir) ?></code>):<br>
    <code style="font-size:.75rem"><?= implode('<br>', array_map('htmlspecialchars', $dirsParent)) ?></code><br><br>
    Laravel root: <code><?= $laravelRoot ? htmlspecialchars($laravelRoot) : '❌ not found' ?></code><br>
    Background: <?= $bgLoaded ? '✅ ' . htmlspecialchars($bgPath) : '<b style="color:#b45309">❌ Not found</b>' ?><br>
    Font: <?= $fontBold ? '✅ TTF (' . htmlspecialchars(basename($fontBold)) . ')' : '⚠️ GD built-in (pixelated)' ?>
</p>
<img src="<?= $previewUrl ?>?<?= time() ?>" alt="Generated OG image" style="width:600px;height:315px;object-fit:cover;">
<p style="font-size:.8rem;color:#6b7280;margin-top:.5rem">Preview above (displayed at half size). Full size: 1200×630px.</p>
<?php else: ?>
<p class="err">❌ Failed to save og-image.png</p>
<p style="font-size:.875rem;color:#6b7280;">
    Diagnostics:<br>
    — Laravel root detected: <code><?= $laravelRoot ?: 'not found' ?></code><br>
    — Script running from: <code><?= __DIR__ ?></code><br>
    — <code>images/</code> dir: <code><?= $imagesDir ?></code> — exists: <?= is_dir($imagesDir) ? 'Yes' : 'No' ?> — writable: <?= is_writable($imagesDir) ? 'Yes' : 'No' ?><br>
    — Background file found: <?= $bgPath ? $bgPath : 'No — upload ' . $bgFilename . ' to ' . __DIR__ ?><br>
    — GD loaded: <?= extension_loaded('gd') ? 'Yes' : 'No' ?>
</p>
<?php endif; ?>

<div class="warn">
    ⚠️ <strong>Security reminder:</strong> Delete <code>public/make-og-image.php</code> after use.
</div>
</body>
</html>
