<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Find a valid province for Spain (ES)
$prov = $pdo->query("SELECT * FROM provinces LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$provId = $prov ? $prov["id"] : 1;
echo "Using province id=$provId ({$prov["name"]})" . PHP_EOL;

// Find a valid city (use the existing city 1 or a Spanish one)
$city = $pdo->query("SELECT * FROM cities WHERE code LIKE 'B%' OR code LIKE 'M%' OR code LIKE 'V%' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$cityId = $city ? $city["id"] : 1;
echo "Using city id=$cityId ({$city["name"]})" . PHP_EOL;

// Update option id=1 with valid foreign keys
$pdo->prepare("UPDATE options SET province = ?, city = ? WHERE id = 1")->execute([$provId, $cityId]);
echo "Option id=1 updated: province=$provId, city=$cityId" . PHP_EOL;

// Verify
$opt = $pdo->query("SELECT id, country, province, city FROM options WHERE id=1")->fetch(PDO::FETCH_ASSOC);
echo "Verify: country={$opt["country"]} province={$opt["province"]} city={$opt["city"]}" . PHP_EOL;

// Test JOIN
$result = $pdo->query("SELECT options.id, countries.name as country_name, provinces.name as province_name, cities.name as city_name FROM options INNER JOIN countries ON countries.code = options.country INNER JOIN provinces ON provinces.id = options.province INNER JOIN cities ON cities.id = options.city WHERE options.id = 1")->fetch(PDO::FETCH_ASSOC);
echo "JOIN test: " . ($result ? "OK ({$result["country_name"]}, {$result["province_name"]}, {$result["city_name"]})" : "STILL FAILS") . PHP_EOL;
