<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $missing = [];
    foreach (["provinces", "cities", "options"] as $t) {
        if (!in_array($t, $tables)) $missing[] = $t;
    }
    echo $missing ? "MISSING: " . implode(", ", $missing) . PHP_EOL : "ALL TABLES FOUND" . PHP_EOL;
    echo "Total tables: " . count($tables) . PHP_EOL;
} catch(Throwable $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
