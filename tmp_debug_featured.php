<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check if options_home has data
$rows = $pdo->query("SELECT * FROM options_home")->fetchAll(PDO::FETCH_ASSOC);
echo "options_home rows: " . count($rows) . PHP_EOL;
foreach ($rows as $r) {
    echo "  type={$r["type"]} title={$r["title"]}" . PHP_EOL;
}

// Try the query that getConfigFeatured does
try {
    $result = $pdo->query("SELECT * FROM options_home WHERE type = 'featured'")->fetch(PDO::FETCH_ASSOC);
    echo "featured query result: " . ($result ? "FOUND" : "NOT FOUND") . PHP_EOL;
} catch(Throwable $e) {
    echo "featured query ERROR: " . $e->getMessage() . PHP_EOL;
}
