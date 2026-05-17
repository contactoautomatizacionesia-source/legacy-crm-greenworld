<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$opt = $pdo->query("SELECT * FROM options WHERE id=1")->fetch(PDO::FETCH_ASSOC);
echo "Option id=1:" . PHP_EOL;
foreach ($opt as $k => $v) { echo "  $k = " . var_export($v, true) . PHP_EOL; }

echo PHP_EOL . "Provinces with id<=5:" . PHP_EOL;
foreach ($pdo->query("SELECT * FROM provinces WHERE id <= 5")->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "  id={$r["id"]} code={$r["code"]} name={$r["name"]}" . PHP_EOL;
}

echo PHP_EOL . "Cities with id<=5:" . PHP_EOL;
foreach ($pdo->query("SELECT * FROM cities WHERE id <= 5")->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "  id={$r["id"]} code={$r["code"]} name={$r["name"]}" . PHP_EOL;
}

echo PHP_EOL . "Direct JOIN test:" . PHP_EOL;
$result = $pdo->query("SELECT options.*, countries.name as country_name, provinces.name as province_name, cities.name as city_name FROM options INNER JOIN countries ON countries.code = options.country INNER JOIN provinces ON provinces.id = options.province INNER JOIN cities ON cities.id = options.city WHERE options.id = 1")->fetch(PDO::FETCH_ASSOC);
echo "Result: " . ($result ? "FOUND" : "NOT FOUND") . PHP_EOL;
if ($result) { echo "  country_name={$result["country_name"]} province_name={$result["province_name"]} city_name={$result["city_name"]}" . PHP_EOL; }
