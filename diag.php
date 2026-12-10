<?php
// Lab 7 diagnostic page: shows what this hosting environment supports.
// Edit the four DB settings to match the environment you are testing.
$dbHost = getenv('DB_HOST') ?: '127.0.0.1';   // XAMPP: 127.0.0.1 | VU hosting compose: db
$dbName = getenv('DB_NAME') ?: 'lab7';
$dbUser = getenv('DB_USER') ?: 'root';        // XAMPP default user
$dbPass = getenv('DB_PASS') ?: '';            // XAMPP default: empty password

$checks = [];
$checks['Date and time'] = date('Y-m-d H:i:s T');
$checks['Server software'] = $_SERVER['SERVER_SOFTWARE'] ?? 'unknown';
$checks['PHP version'] = PHP_VERSION;
$checks['Operating system'] = PHP_OS_FAMILY;
$checks['HTTPS'] = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'yes' : 'no';
$checks['PDO MySQL driver'] = extension_loaded('pdo_mysql') ? 'loaded' : 'NOT loaded';

// Database test: connect, create a table, write one row, count rows.
try {
    $opts = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
    try {
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, $opts);
    } catch (PDOException $e) {
        // Database does not exist yet (e.g. fresh XAMPP): create it, then use it.
        $pdo = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass, $opts);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName`");
        $pdo->exec("USE `$dbName`");
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS visits (id INT AUTO_INCREMENT PRIMARY KEY, at DATETIME)");
    $pdo->exec("INSERT INTO visits (at) VALUES (NOW())");
    $count = $pdo->query("SELECT COUNT(*) FROM visits")->fetchColumn();
    $checks['Database server'] = $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
    $checks['Database test'] = "OK – $count visit(s) stored";
} catch (Throwable $e) {
    $checks['Database test'] = 'FAILED – ' . $e->getMessage();
}

// File persistence test: append a line to a file next to this script.
$file = __DIR__ . '/visits.txt';
$ok = @file_put_contents($file, date('c') . PHP_EOL, FILE_APPEND);
$checks['Writable files'] = $ok === false ? 'NOT writable'
    : 'OK – ' . count(file($file)) . ' line(s) in visits.txt';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lab 7 – Hosting diagnostic</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 40rem; margin: 2rem auto; padding: 0 1rem; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: .5rem; text-align: left; }
    th { background: #f2f2f2; width: 40%; }
  </style>
</head>
<body>
  <h1>Hosting diagnostic</h1>
  <table>
    <?php foreach ($checks as $name => $value): ?>
      <tr><th><?= htmlspecialchars($name) ?></th><td><?= htmlspecialchars((string)$value) ?></td></tr>
    <?php endforeach; ?>
  </table>
  <p>Reload the page: the visit counts should go up. If they reset after a restart, storage is not persistent.</p>
</body>
</html>
