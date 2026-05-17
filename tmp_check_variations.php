<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== variations table columns ===" . PHP_EOL;
foreach ($pdo->query("SHOW COLUMNS FROM variations")->fetchAll(PDO::FETCH_ASSOC) as $col) {
    echo "  {$col["Field"]} | {$col["Type"]}" . PHP_EOL;
}

echo PHP_EOL . "=== inventories table columns ===" . PHP_EOL;
foreach ($pdo->query("SHOW COLUMNS FROM inventories")->fetchAll(PDO::FETCH_ASSOC) as $col) {
    echo "  {$col["Field"]} | {$col["Type"]}" . PHP_EOL;
}
