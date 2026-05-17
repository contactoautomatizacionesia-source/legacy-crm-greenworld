<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== OPTIONS TABLE ===" . PHP_EOL;
foreach ($pdo->query("DESCRIBE options")->fetchAll() as $col) {
    echo $col["Field"] . " | " . $col["Type"] . " | " . $col["Key"] . PHP_EOL;
}
echo PHP_EOL . "=== COUNTRIES TABLE ===" . PHP_EOL;
foreach ($pdo->query("DESCRIBE countries")->fetchAll() as $col) {
    echo $col["Field"] . " | " . $col["Type"] . " | " . $col["Key"] . PHP_EOL;
}
