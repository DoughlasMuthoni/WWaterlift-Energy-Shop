<?php
/**
 * Cache clearing script — Waterlift Energy
 * Equivalent to: php artisan view:clear + cache:clear + config:clear + route:clear
 *
 * SECURITY: Delete this file after running.
 * ACCESS:   https://store.waterliftsolar.africa/clear-cache.php
 */

$base = dirname(__DIR__);

$results = [];

// ── 1. Clear compiled Blade views ─────────────────────────────────────────────
$viewsDir = $base . '/storage/framework/views';
$deleted  = 0;
if (is_dir($viewsDir)) {
    foreach (glob($viewsDir . '/*.php') as $file) {
        if (@unlink($file)) $deleted++;
    }
}
$results[] = ['label' => 'Blade view cache cleared', 'detail' => "{$deleted} file(s) deleted", 'ok' => true];

// ── 2. Clear application cache (file driver) ──────────────────────────────────
$cacheDir = $base . '/storage/framework/cache/data';
$cacheDeleted = 0;
if (is_dir($cacheDir)) {
    $iter = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($cacheDir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($iter as $f) {
        if ($f->isFile() && @unlink($f->getPathname())) $cacheDeleted++;
    }
}
$results[] = ['label' => 'Application cache cleared', 'detail' => "{$cacheDeleted} file(s) deleted", 'ok' => true];

// ── 3. Clear config cache ─────────────────────────────────────────────────────
$configCache = $base . '/bootstrap/cache/config.php';
if (file_exists($configCache) && @unlink($configCache)) {
    $results[] = ['label' => 'Config cache cleared', 'detail' => 'bootstrap/cache/config.php deleted', 'ok' => true];
} else {
    $results[] = ['label' => 'Config cache', 'detail' => 'No cached config found (already clear)', 'ok' => true];
}

// ── 4. Clear route cache ──────────────────────────────────────────────────────
$routeCache = $base . '/bootstrap/cache/routes-v7.php';
if (file_exists($routeCache) && @unlink($routeCache)) {
    $results[] = ['label' => 'Route cache cleared', 'detail' => 'routes-v7.php deleted', 'ok' => true];
} else {
    $results[] = ['label' => 'Route cache', 'detail' => 'No cached routes found (already clear)', 'ok' => true];
}

// ── 5. Clear events cache ─────────────────────────────────────────────────────
$eventsCache = $base . '/bootstrap/cache/events.php';
if (file_exists($eventsCache) && @unlink($eventsCache)) {
    $results[] = ['label' => 'Events cache cleared', 'detail' => 'events.php deleted', 'ok' => true];
} else {
    $results[] = ['label' => 'Events cache', 'detail' => 'Already clear', 'ok' => true];
}

// ── 6. Clear services cache ───────────────────────────────────────────────────
$servicesCache = $base . '/bootstrap/cache/services.php';
if (file_exists($servicesCache) && @unlink($servicesCache)) {
    $results[] = ['label' => 'Services cache cleared', 'detail' => 'services.php deleted', 'ok' => true];
} else {
    $results[] = ['label' => 'Services cache', 'detail' => 'Already clear', 'ok' => true];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Clear Cache — Waterlift Energy</title>
<style>
  body { font-family: monospace; background: #f5f5f5; padding: 2rem; }
  h1   { font-family: sans-serif; color: #262261; margin-bottom: 0.25rem; }
  p.sub { font-family: sans-serif; color: #6b7280; font-size: 0.875rem; margin-bottom: 1.5rem; }
  .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px;
         padding: 0.9rem 1.2rem; margin-bottom: 0.6rem;
         display: flex; align-items: center; gap: 0.75rem; }
  .icon { font-size: 1rem; }
  .label { font-family: sans-serif; font-size: 0.875rem; font-weight: 600; color: #1a1a2e; }
  .detail { font-family: sans-serif; font-size: 0.75rem; color: #6b7280; margin-top: 0.1rem; }
  .warn  { background: #fef9c3; border: 1px solid #fde047; border-radius: 8px;
           padding: .8rem 1.2rem; margin-top: 1.5rem; font-family: sans-serif;
           font-size: 0.875rem; }
</style>
</head>
<body>
<h1>Waterlift Energy — Cache Cleared</h1>
<p class="sub">All Laravel caches have been flushed.</p>

<?php foreach ($results as $r): ?>
<div class="box">
    <span class="icon"><?= $r['ok'] ? '✅' : '❌' ?></span>
    <div>
        <div class="label"><?= htmlspecialchars($r['label']) ?></div>
        <div class="detail"><?= htmlspecialchars($r['detail']) ?></div>
    </div>
</div>
<?php endforeach; ?>

<div class="warn">
    ⚠️ <strong>Security reminder:</strong> Delete <code>public/clear-cache.php</code> after use.
</div>
</body>
</html>
