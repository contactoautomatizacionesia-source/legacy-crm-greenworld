<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check if province_id=9 exists
$p = $pdo->query("SELECT * FROM provinces WHERE id=9")->fetch(PDO::FETCH_ASSOC);
echo "Province id=9: " . ($p ? "FOUND ({$p["name"]})" : "NOT FOUND") . PHP_EOL;

// Check if city_id=154517 exists
$c = $pdo->query("SELECT * FROM cities WHERE id=154517")->fetch(PDO::FETCH_ASSOC);
echo "City id=154517: " . ($c ? "FOUND ({$c["name"]})" : "NOT FOUND") . PHP_EOL;

// Check total rows in each table
echo PHP_EOL . "Total provinces: " . $pdo->query("SELECT COUNT(*) FROM provinces")->fetchColumn() . PHP_EOL;
echo "Total cities: " . $pdo->query("SELECT COUNT(*) FROM cities")->fetchColumn() . PHP_EOL;
echo "Total countries: " . $pdo->query("SELECT COUNT(*) FROM countries")->fetchColumn() . PHP_EOL;
