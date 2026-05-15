<?php
// DELETE THIS FILE after testing — it exposes your DB credentials
if (($_GET['key'] ?? '') !== 'wl-setup-2026') { http_response_code(403); die('Forbidden.'); }

$host = 'localhost';
$db   = 'waterlif_waterlift_store';
$user = 'waterlif_store';
$pass = $_GET['pass'] ?? '';

if (!$pass) {
    echo '<form>Password: <input name="pass" type="password"> <input name="key" type="hidden" value="wl-setup-2026"> <button>Test</button></form>';
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    echo "<p style='color:green;font-family:sans-serif;font-size:18px'>✓ Connected successfully to <strong>$db</strong> as <strong>$user</strong></p>";
} catch (PDOException $e) {
    echo "<p style='color:red;font-family:sans-serif;font-size:18px'>✗ " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<hr><p style='font-family:sans-serif'>Check:<br>
    1. Database <code>$db</code> exists in cPanel → MySQL Databases<br>
    2. User <code>$user</code> exists<br>
    3. User is <strong>added to the database</strong> with All Privileges (the 'Add User To Database' section)<br>
    4. Password matches exactly</p>";
}
