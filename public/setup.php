<?php
/**
 * One-time setup script — DELETE THIS FILE immediately after running.
 * Access via: https://store.waterliftsolar.africa/setup.php?key=wl-setup-2026
 */

define('SETUP_KEY', 'wl-setup-2026');

if (($_GET['key'] ?? '') !== SETUP_KEY) {
    http_response_code(403);
    die('Forbidden.');
}

$results = [];

// In production: public/ files sit at web root; laravel-app/ is a sibling folder.
$laravelBase = __DIR__ . '/laravel-app';

$dirs = [
    $laravelBase . '/storage',
    $laravelBase . '/storage/framework',
    $laravelBase . '/storage/framework/views',
    $laravelBase . '/storage/framework/cache',
    $laravelBase . '/storage/framework/cache/data',
    $laravelBase . '/storage/framework/sessions',
    $laravelBase . '/storage/framework/testing',
    $laravelBase . '/storage/app',
    $laravelBase . '/storage/app/public',
    $laravelBase . '/storage/logs',
    $laravelBase . '/bootstrap/cache',
];

// ─── Step 1: chmod any existing parent dirs first so mkdir can write into them ─
foreach ([$laravelBase . '/storage', $laravelBase . '/bootstrap'] as $parent) {
    if (is_dir($parent)) {
        @chmod($parent, 0775);
    }
}

// ─── Step 2: Create directories ───────────────────────────────────────────────
foreach ($dirs as $dir) {
    $label = str_replace($laravelBase . '/', '', $dir);
    if (is_dir($dir)) {
        $results['Dir exists: ' . $label] = 'OK';
    } else {
        // Try chmod parent first to ensure we can write
        @chmod(dirname($dir), 0775);
        $ok = @mkdir($dir, 0775, true);
        if (!$ok && is_dir($dir)) $ok = true; // race-safe
        $results['Create: ' . $label] = $ok ? 'Created' : 'FAILED (try: mkdir -p ' . str_replace($laravelBase, 'laravel-app', $dir) . ' via SSH)';
    }
}

// ─── Step 3: Fix permissions recursively ──────────────────────────────────────
foreach ([$laravelBase . '/storage', $laravelBase . '/bootstrap/cache'] as $path) {
    try {
        chmod($path, 0775);
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        foreach ($iterator as $item) {
            @chmod($item->getPathname(), $item->isDir() ? 0775 : 0664);
        }
        $results['Permissions: ' . basename($path)] = '775/664 applied';
    } catch (\Throwable $e) {
        $results['Permissions: ' . basename($path)] = 'ERROR: ' . $e->getMessage();
    }
}

// ─── Step 2b: Read .env directly (no Laravel needed) ─────────────────────────
$envFile = $laravelBase . '/.env';
$results['[RAW] .env location'] = file_exists($envFile) ? $envFile : 'NOT FOUND at ' . $envFile;
if (file_exists($envFile)) {
    $envLines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $dbLines  = array_filter($envLines, fn($l) => preg_match('/^DB_/', $l));
    foreach ($dbLines as $line) {
        [$k, $v] = array_pad(explode('=', $line, 2), 2, '');
        $k = trim($k);
        $v = trim($v);
        if ($k === 'DB_PASSWORD') {
            $v = strlen($v) > 0 ? substr($v, 0, 3) . str_repeat('*', max(0, strlen($v) - 3)) : '(empty)';
        }
        $results['[RAW] ' . $k] = $v;
    }
}

// ─── Step 3: Boot Laravel and run artisan commands ────────────────────────────
$artisanResult = 'Not attempted';
try {
    require $laravelBase . '/vendor/autoload.php';
    $app = require_once $laravelBase . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    function run(string $command): string {
        global $kernel;
        $output = new Symfony\Component\Console\Output\BufferedOutput();
        try {
            $kernel->call($command, [], $output);
            return trim($output->fetch()) ?: 'OK';
        } catch (\Throwable $e) {
            return 'ERROR: ' . $e->getMessage();
        }
    }

    // ── Diagnostic: show what DB config Laravel actually loaded ──────────────
    $dbCfg = config('database.connections.mysql');
    $envPath = $app->environmentPath() . '/' . $app->environmentFile();
    $results['[Diag] .env path'] = file_exists($envPath) ? $envPath . ' (exists)' : 'NOT FOUND: ' . $envPath;
    $results['[Diag] DB_HOST'] = $dbCfg['host'] ?? 'not set';
    $results['[Diag] DB_DATABASE'] = $dbCfg['database'] ?? 'not set';
    $results['[Diag] DB_USERNAME'] = $dbCfg['username'] ?? 'not set';
    $results['[Diag] DB_PASSWORD'] = $dbCfg['password'] ? substr($dbCfg['password'], 0, 3) . str_repeat('*', max(0, strlen($dbCfg['password']) - 3)) : '(empty)';

    // ── Test direct PDO with what Laravel loaded ──────────────────────────────
    try {
        $pdo = new PDO(
            "mysql:host={$dbCfg['host']};dbname={$dbCfg['database']};charset=utf8mb4",
            $dbCfg['username'],
            $dbCfg['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
        );
        $results['[Diag] Direct PDO test'] = 'Connected OK';
    } catch (\Throwable $e) {
        $results['[Diag] Direct PDO test'] = 'ERROR: ' . $e->getMessage();
    }

    $artisanSteps = [
        'config:clear'    => 'Clear config cache',
        'migrate --force' => 'Run database migrations',
        'storage:link'    => 'Create storage symlink',
        'config:cache'    => 'Cache config',
        'route:cache'     => 'Cache routes',
        'view:clear'      => 'Clear compiled views',
    ];

    foreach ($artisanSteps as $cmd => $label) {
        $results[$label] = run($cmd);
    }

} catch (\Throwable $e) {
    $results['Laravel Boot'] = 'ERROR: ' . $e->getMessage();
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Waterlift Energy — Setup</title>
    <style>
        body { font-family: sans-serif; background: #f5f5f5; padding: 40px; color: #1a1a2e; }
        .card { background: #fff; border-radius: 10px; padding: 30px; max-width: 700px; margin: 0 auto; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        h1 { color: #262261; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; font-size: 13px; }
        td:first-child { color: #6b7280; width: 55%; font-family: monospace; }
        td:last-child { font-weight: 600; }
        .ok { color: #16a34a; }
        .err { color: #dc2626; }
        .warning { background: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; padding: 14px; margin-top: 20px; font-size: 13px; }
        .section { margin-top: 24px; font-weight: 700; color: #262261; font-size: 13px; padding: 8px 0 4px; border-top: 2px solid #e5e7eb; }
    </style>
</head>
<body>
<div class="card">
    <h1>Waterlift Energy — Setup</h1>
    <p style="color:#6b7280;font-size:14px;">Run once, then delete this file from <code>public/setup.php</code>.</p>
    <table>
        <?php
        $section = '';
        foreach ($results as $label => $result):
            $isDir = str_starts_with($label, 'Create:') || str_starts_with($label, 'Dir exists:') || str_starts_with($label, 'Permissions:');
            $isArtisan = !$isDir;
            $isErr = str_contains($result, 'ERROR') || str_contains($result, 'FAILED');
        ?>
        <tr>
            <td><?= htmlspecialchars($label) ?></td>
            <td class="<?= $isErr ? 'err' : 'ok' ?>">
                <?= htmlspecialchars($isErr ? $result : '✓ ' . $result) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div class="warning">
        ⚠️ <strong>Delete this file now.</strong> Go to File Manager → <code>setup.php</code> → Delete.
        Leaving it accessible is a security risk.
    </div>
</div>
</body>
</html>
