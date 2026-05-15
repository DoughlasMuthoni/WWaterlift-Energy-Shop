<?php
/**
 * Database migration runner — Waterlift Energy
 * Runs only the pending migrations that aren't in the DB yet.
 *
 * SECURITY: Delete or rename this file after running.
 * ACCESS:   Visit  https://store.waterliftsolar.africa/run-migrate.php
 */

// ── Load .env credentials ─────────────────────────────────────────────────────
$envPath = dirname(__DIR__) . '/.env';
if (!file_exists($envPath)) {
    die('<b style="color:red">ERROR:</b> .env file not found at ' . $envPath);
}

$env = [];
foreach (file($envPath) as $line) {
    $line = trim($line);
    if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
    [$key, $val] = explode('=', $line, 2);
    $env[trim($key)] = trim($val, " \t\n\r\"'");
}

$host   = $env['DB_HOST']     ?? '127.0.0.1';
$port   = $env['DB_PORT']     ?? '3306';
$dbname = $env['DB_DATABASE'] ?? '';
$user   = $env['DB_USERNAME'] ?? '';
$pass   = $env['DB_PASSWORD'] ?? '';

// ── Connect ───────────────────────────────────────────────────────────────────
try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('<b style="color:red">Connection failed:</b> ' . htmlspecialchars($e->getMessage()));
}

// ── Migrations to run ────────────────────────────────────────────────────────
// Each entry: [ 'name' => migration name, 'sqls' => array of SQL statements ]
$migrations = [

    [
        'name' => '2026_05_12_070725_add_compare_at_price_to_products_table',
        'sqls' => [
            "ALTER TABLE `products`
             ADD COLUMN `compare_at_price` DECIMAL(10,2) NULL AFTER `price`",
        ],
    ],

    [
        'name' => '2026_05_13_114232_create_product_reviews_table',
        'sqls' => [
            "CREATE TABLE `product_reviews` (
                `id`             BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
                `product_id`     BIGINT UNSIGNED  NOT NULL,
                `user_id`        BIGINT UNSIGNED  NULL,
                `reviewer_name`  VARCHAR(255)     NOT NULL,
                `reviewer_email` VARCHAR(255)     NOT NULL,
                `rating`         TINYINT UNSIGNED NOT NULL,
                `title`          VARCHAR(255)     NULL,
                `body`           TEXT             NOT NULL,
                `is_approved`    TINYINT(1)       NOT NULL DEFAULT 0,
                `created_at`     TIMESTAMP        NULL,
                `updated_at`     TIMESTAMP        NULL,
                PRIMARY KEY (`id`),
                INDEX `product_reviews_product_id_is_approved_index` (`product_id`, `is_approved`),
                CONSTRAINT `product_reviews_product_id_foreign`
                    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
                CONSTRAINT `product_reviews_user_id_foreign`
                    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ],
    ],

    [
        'name' => '2026_05_14_000001_create_faqs_table',
        'sqls' => [
            "CREATE TABLE `faqs` (
                `id`         BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
                `question`   VARCHAR(500)      NOT NULL,
                `answer`     TEXT              NOT NULL,
                `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
                `is_active`  TINYINT(1)        NOT NULL DEFAULT 1,
                `created_at` TIMESTAMP         NULL,
                `updated_at` TIMESTAMP         NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        ],
    ],

];

// ── Check which migrations have already run ────────────────────────────────────
$ran = [];
try {
    $stmt = $pdo->query("SELECT migration FROM migrations");
    $ran  = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    // migrations table may not exist on a brand-new DB — that's fine
}

// ── Get next batch number ─────────────────────────────────────────────────────
try {
    $batch = (int) $pdo->query("SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations")->fetchColumn();
} catch (PDOException $e) {
    $batch = 1;
}

// ── HTML output ───────────────────────────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Run Migrations — Waterlift Energy</title>
<style>
  body { font-family: monospace; background: #f5f5f5; padding: 2rem; }
  h1   { font-family: sans-serif; color: #262261; }
  .box { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px;
         padding: 1.2rem 1.5rem; margin-bottom: 1rem; }
  .ok     { color: #16a34a; font-weight: bold; }
  .skip   { color: #6b7280; }
  .error  { color: #dc2626; font-weight: bold; }
  .label  { font-family: sans-serif; font-size: 0.78rem; color: #6b7280;
            text-transform: uppercase; letter-spacing: .05em; margin-bottom: .3rem; }
  pre    { background: #f9fafb; border: 1px solid #e5e7eb; padding: .6rem 1rem;
           border-radius: 6px; white-space: pre-wrap; font-size: 0.8rem; }
  .warn  { background: #fef9c3; border: 1px solid #fde047; border-radius: 8px;
           padding: .8rem 1.2rem; margin-top: 1.5rem; font-family: sans-serif;
           font-size: 0.875rem; }
</style>
</head>
<body>
<h1>Waterlift Energy — Database Migration Runner</h1>
<p style="font-family:sans-serif;color:#6b7280">
    Connected to <strong><?= htmlspecialchars($dbname) ?></strong>
    on <strong><?= htmlspecialchars($host) ?></strong>
</p>

<?php
$anyRan = false;

foreach ($migrations as $migration) {
    $name    = $migration['name'];
    $already = in_array($name, $ran);

    echo '<div class="box">';
    echo '<div class="label">Migration</div>';
    echo '<strong>' . htmlspecialchars($name) . '</strong><br><br>';

    if ($already) {
        echo '<span class="skip">⏭ Already ran — skipped.</span>';
        echo '</div>';
        continue;
    }

    $failed = false;
    foreach ($migration['sqls'] as $sql) {
        echo '<pre>' . htmlspecialchars(trim($sql)) . '</pre>';
        try {
            $pdo->exec($sql);
            echo '<span class="ok">✔ Executed successfully.</span><br>';
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            // Treat "already exists" / "duplicate column" as a soft skip
            if (
                str_contains($msg, 'already exists') ||
                str_contains($msg, 'Duplicate column')
            ) {
                echo '<span class="skip">⏭ Already exists — skipped.</span><br>';
            } else {
                echo '<span class="error">✘ Error: ' . htmlspecialchars($msg) . '</span><br>';
                $failed = true;
            }
        }
    }

    if (!$failed) {
        try {
            $pdo->prepare("INSERT INTO migrations (migration, batch) VALUES (?, ?)")
                ->execute([$name, $batch]);
            echo '<span class="ok" style="font-size:.8rem">✔ Recorded in migrations table (batch ' . $batch . ').</span>';
        } catch (PDOException $e) {
            echo '<span class="skip" style="font-size:.8rem">Could not record in migrations table: '
                 . htmlspecialchars($e->getMessage()) . '</span>';
        }
        $anyRan = true;
    }

    echo '</div>';
}

if (!$anyRan) {
    echo '<div class="box"><span class="ok">✔ All migrations already up to date. Nothing to run.</span></div>';
}
?>

<div class="warn">
    ⚠️ <strong>Security reminder:</strong>
    Delete or rename <code>public/run-migrate.php</code> after you have finished running migrations.
</div>
</body>
</html>
