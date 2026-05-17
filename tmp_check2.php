<?php
$host = "127.0.0.1"; $port = 3306; $db = "crm_mundoverde"; $user = "root"; $pass = "";
$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "=== migrations table ===" . PHP_EOL;
foreach ($pdo->query("DESCRIBE migrations")->fetchAll() as $c) { echo "  {$c["Field"]} | {$c["Type"]} | {$c["Key"]} | {$c["Extra"]}" . PHP_EOL; }
echo PHP_EOL . "=== migrations content ===" . PHP_EOL;
foreach ($pdo->query("SELECT * FROM migrations LIMIT 5")->fetchAll(PDO::FETCH_ASSOC) as $r) { echo "  {$r["id"]}: {$r["migration"]} (batch={$r["batch"]})" . PHP_EOL; }
