<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "=== Options table ===" . PHP_EOL;
$rows = $pdo->query("SELECT * FROM options")->fetchAll(PDO::FETCH_ASSOC);
echo "Count: " . count($rows) . PHP_EOL;
foreach ($rows as $r) {
    echo "  id={$r["id"]} company={$r["company_name"]} country={$r["country"]} province={$r["province"]} city={$r["city"]}" . PHP_EOL;
}

echo PHP_EOL . "=== Provinces ===" . PHP_EOL;
foreach ($pdo->query("SELECT * FROM provinces")->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "  id={$r["id"]} code={$r["code"]} name={$r["name"]}" . PHP_EOL;
}

echo PHP_EOL . "=== Cities ===" . PHP_EOL;
foreach ($pdo->query("SELECT * FROM cities")->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "  id={$r["id"]} code={$r["code"]} name={$r["name"]}" . PHP_EOL;
}

echo PHP_EOL . "=== Countries ===" . PHP_EOL;
foreach ($pdo->query("SELECT * FROM countries")->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "  id={$r["id"]} code={$r["code"]} name={$r["name"]}" . PHP_EOL;
}

// Try simple query without JOIN to see if options.id=1 works
$opt = $pdo->query("SELECT * FROM options WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
echo PHP_EOL . "Simple options.id=1: " . ($opt ? "FOUND" : "NOT FOUND") . PHP_EOL;
