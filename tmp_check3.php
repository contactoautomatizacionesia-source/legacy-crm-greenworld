<?php
$host = "127.0.0.1"; $port = 3306; $db = "crm_mundoverde"; $user = "root"; $pass = "";
$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "=== Columns in ===" . PHP_EOL;
foreach ($pdo->query("SHOW COLUMNS FROM migrations")->fetchAll(PDO::FETCH_ASSOC) as $col) {
    echo "  {$col["Field"]} | {$col["Type"]} | Key={$col["Key"]} | Extra={$col["Extra"]}" . PHP_EOL;
}
echo PHP_EOL;
// Show actual CREATE TABLE 
$row = $pdo->query("SHOW CREATE TABLE migrations")->fetch(PDO::FETCH_ASSOC);
echo $row["Create Table"] . PHP_EOL;
