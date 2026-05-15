<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

echo "<h2>PHP Version: " . PHP_VERSION . "</h2>";
echo "<h3>Memory Limit: " . ini_get('memory_limit') . "</h3>";

// Required Laravel extensions
$required = ['bcmath','ctype','curl','dom','fileinfo','json','mbstring','openssl','pcre','pdo','pdo_mysql','tokenizer','xml','zip'];
echo "<h3>Extensions:</h3><ul>";
foreach ($required as $ext) {
    $loaded = extension_loaded($ext);
    echo "<li style='color:" . ($loaded ? 'green' : 'red') . "'>" . $ext . ": " . ($loaded ? '✓' : '✗ MISSING') . "</li>";
}
echo "</ul>";

// Check key files exist
echo "<h3>File Paths:</h3><ul>";
$paths = [
    'vendor/autoload.php'  => __DIR__ . '/../vendor/autoload.php',
    'bootstrap/app.php'    => __DIR__ . '/../bootstrap/app.php',
    '.env'                 => __DIR__ . '/../.env',
];
foreach ($paths as $label => $path) {
    $exists = file_exists($path);
    echo "<li style='color:" . ($exists ? 'green' : 'red') . "'>" . $label . ": " . ($exists ? '✓ Found' : '✗ NOT FOUND') . "</li>";
}
echo "</ul>";

// Try loading autoload
echo "<h3>Autoload test:</h3>";
try {
    require __DIR__ . '/../vendor/autoload.php';
    echo "<p style='color:green'>✓ vendor/autoload.php loaded OK</p>";
} catch (\Throwable $e) {
    echo "<p style='color:red'>✗ " . $e->getMessage() . "</p>";
}
