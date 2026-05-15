<?php
/**
 * Emergency fixup — upload to web root, visit once, then DELETE.
 * https://store.waterliftsolar.africa/fixup.php?key=wl-setup-2026
 */
if (($_GET['key'] ?? '') !== 'wl-setup-2026') { http_response_code(403); die('Forbidden.'); }

$base = __DIR__ . '/laravel-app';
$log  = [];

// ── 1. Create every storage dir we need ──────────────────────────────────────
$dirs = [
    "$base/storage",
    "$base/storage/app",
    "$base/storage/app/public",
    "$base/storage/framework",
    "$base/storage/framework/views",
    "$base/storage/framework/cache",
    "$base/storage/framework/cache/data",
    "$base/storage/framework/sessions",
    "$base/storage/framework/testing",
    "$base/storage/logs",
    "$base/bootstrap/cache",
];

foreach ($dirs as $dir) {
    $rel = str_replace($base . '/', '', $dir);
    if (is_dir($dir)) {
        @chmod($dir, 0775);
        $log[] = ['✓', $rel, 'exists'];
    } else {
        @chmod(dirname($dir), 0775);
        $ok = @mkdir($dir, 0775, true);
        if (!$ok) $ok = is_dir($dir);
        $log[] = [$ok ? '✓' : '✗', $rel, $ok ? 'created' : 'FAILED'];
    }
}

// ── 2. chmod storage + bootstrap/cache (writable dirs) ───────────────────────
foreach (["$base/storage", "$base/bootstrap/cache"] as $path) {
    if (!is_dir($path)) continue;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS));
    @chmod($path, 0775);
    foreach ($it as $f) { @chmod($f->getPathname(), $f->isDir() ? 0775 : 0664); }
    $log[] = ['✓', 'chmod ' . basename($path), '775/664 applied'];
}

// ── 2b. chmod all laravel-app files/dirs to 755/644 ─────────────────────────
// chmod dir BEFORE scanning so we can read it even if it was locked
function chmodTree(string $path, int $dirMode, int $fileMode): int {
    @chmod($path, $dirMode);  // open the door first
    $items = @scandir($path);
    if (!$items) return 0;
    $count = 0;
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $full = $path . '/' . $item;
        if (is_link($full)) continue;      // skip symlinks
        if (is_dir($full)) {
            @chmod($full, $dirMode);       // chmod dir before descending
            $count += chmodTree($full, $dirMode, $fileMode);
        } else {
            @chmod($full, $fileMode);
            $count++;
        }
    }
    return $count;
}

$appDirs = ['app', 'config', 'routes', 'resources', 'database', 'vendor', 'bootstrap'];
foreach ($appDirs as $dir) {
    $path = "$base/$dir";
    if (!is_dir($path)) continue;
    $fixed = chmodTree($path, 0755, 0644);
    $log[] = ['✓', "chmod $dir/", "$fixed items → 755/644"];
}
// Re-apply writable perms to storage + bootstrap/cache after the above
chmodTree("$base/storage", 0775, 0664);
chmodTree("$base/bootstrap/cache", 0775, 0664);
$log[] = ['✓', 'chmod storage + cache (re-applied)', '775/664'];

// ── 3. Check vendor health ────────────────────────────────────────────────────
$autoload = "$base/vendor/autoload.php";
$log[] = [file_exists($autoload) ? '✓' : '✗', 'vendor/autoload.php', file_exists($autoload) ? 'exists' : 'MISSING'];

$testFiles = [
    'vendor/symfony/deprecation-contracts/function.php',
    'vendor/laravel/framework/src/Illuminate/Foundation/Application.php',
    'vendor/composer/autoload_real.php',
];
foreach ($testFiles as $f) {
    $exists = file_exists("$base/$f");
    $log[] = [$exists ? '✓' : '✗', $f, $exists ? 'OK' : 'MISSING'];
}

// ── 4. Try composer install (works on many shared hosts) ─────────────────────
$composerRan = false;
if (!file_exists($autoload) || !file_exists("$base/vendor/symfony/deprecation-contracts/function.php")) {
    if (!function_exists('shell_exec')) {
        $log[] = ['✗', 'composer install', 'shell_exec disabled on this host — upload vendor.zip instead'];
    } else {
        $paths = ['composer', '/usr/local/bin/composer', '/usr/bin/composer', '/opt/cpanel/composer/bin/composer'];
        foreach ($paths as $c) {
            $out = @shell_exec("cd " . escapeshellarg($base) . " && $c install --no-dev --optimize-autoloader 2>&1");
            if ($out !== null) {
                $log[] = ['~', "composer install ($c)", 'ran — see output below'];
                $composerOutput = $out;
                $composerRan = true;
                break;
            }
        }
        if (!$composerRan) {
            $log[] = ['✗', 'composer install', 'shell_exec disabled — upload vendor.zip instead'];
        }
    }
}

// ── 5. Boot Laravel & run artisan (only if vendor OK) ────────────────────────
$vendorOk = file_exists($autoload);
if ($vendorOk) {
    try {
        require $autoload;
        $app    = require_once "$base/bootstrap/app.php";
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();
        $run = function(string $cmd) use ($kernel): string {
            $out = new Symfony\Component\Console\Output\BufferedOutput();
            try { $kernel->call($cmd, [], $out); return trim($out->fetch()) ?: 'OK'; }
            catch (\Throwable $e) { return 'ERROR: ' . $e->getMessage(); }
        };
        foreach ([
            'config:clear'    => 'Clear config cache',
            'migrate --force' => 'Run migrations',
            'storage:link'    => 'Storage symlink',
            'config:cache'    => 'Cache config',
            'route:cache'     => 'Cache routes',
            'view:clear'      => 'Clear views',
        ] as $cmd => $label) {
            $log[] = ['~', $label, $run($cmd)];
        }
    } catch (\Throwable $e) {
        $log[] = ['✗', 'Laravel boot', $e->getMessage()];
    }
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8">
<title>Waterlift — Fixup</title>
<style>
body{font-family:sans-serif;background:#f5f5f5;padding:30px;color:#1a1a2e}
.card{background:#fff;border-radius:10px;padding:28px;max-width:780px;margin:0 auto;box-shadow:0 2px 8px rgba(0,0,0,.08)}
h1{color:#262261;margin-top:0;font-size:22px}
table{width:100%;border-collapse:collapse;margin-top:16px;font-size:13px}
td{padding:8px 12px;border-bottom:1px solid #f0f0f0;vertical-align:top}
td:first-child{width:36px;text-align:center;font-size:15px}
td:nth-child(2){font-family:monospace;color:#374151;width:55%}
td:last-child{color:#6b7280}
tr.ok td:last-child{color:#16a34a;font-weight:600}
tr.err td:last-child{color:#dc2626;font-weight:600}
.box{background:#f8f8f8;border:1px solid #e5e7eb;border-radius:8px;padding:14px;margin-top:20px;font-family:monospace;font-size:12px;white-space:pre-wrap;word-break:break-all;color:#374151}
.warn{background:#fef3c7;border:1px solid #fcd34d;border-radius:8px;padding:14px;margin-top:20px;font-size:13px}
.manual{background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:16px;margin-top:20px;font-size:13px}
.manual h3{margin:0 0 8px;color:#1e40af;font-size:14px}
.manual ol{margin:6px 0 0 18px;padding:0;line-height:1.7}
</style></head><body>
<div class="card">
<h1>Waterlift Energy — Fixup</h1>
<table>
<?php foreach ($log as [$icon, $label, $result]):
    $ok  = $icon === '✓' || (str_contains($result, 'OK') && !str_contains($result, 'ERROR'));
    $err = $icon === '✗' || str_contains($result, 'FAILED') || str_contains($result, 'ERROR') || str_contains($result, 'MISSING');
    $cls = $err ? 'err' : ($ok ? 'ok' : '');
?>
<tr class="<?= $cls ?>">
    <td><?= $icon ?></td>
    <td><?= htmlspecialchars($label) ?></td>
    <td><?= htmlspecialchars($result) ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php if (!empty($composerOutput)): ?>
<div class="box"><strong>Composer output:</strong>
<?= htmlspecialchars($composerOutput) ?></div>
<?php endif; ?>

<?php if (!$vendorOk && !$composerRan): ?>
<div class="manual">
    <h3>📋 Manual steps — vendor is missing and shell_exec is disabled</h3>
    <ol>
        <li>In <strong>cPanel → File Manager</strong>, navigate to <code>laravel-app/</code></li>
        <li>Look for a <strong>Terminal</strong> option in cPanel (Advanced → Terminal)</li>
        <li>If available, run: <code>cd laravel-app && composer install --no-dev</code></li>
        <li>If no terminal: contact your host and ask them to run <code>composer install --no-dev</code> in <code>laravel-app/</code></li>
        <li>Alternatively, re-upload vendor via FTP from your local project</li>
    </ol>
</div>
<?php endif; ?>

<div class="warn">⚠️ <strong>Delete this file immediately after use.</strong> File Manager → <code>fixup.php</code> → Delete.</div>
</div></body></html>
