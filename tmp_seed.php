<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Throwable $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
    exit(1);
}

$provinces = [
    ["code" => "B", "name" => "Barcelona"],
    ["code" => "M", "name" => "Madrid"],
    ["code" => "V", "name" => "Valencia"],
];
foreach ($provinces as $p) {
    $pdo->prepare("INSERT INTO provinces (code, name) VALUES (?, ?)")->execute([$p["code"], $p["name"]]);
}
echo "Inserted " . count($provinces) . " provinces" . PHP_EOL;

$cities = [
    ["code" => "B", "name" => "Barcelona", "province_id" => 1],
    ["code" => "M", "name" => "Madrid", "province_id" => 2],
    ["code" => "V", "name" => "Valencia", "province_id" => 3],
    ["code" => "O", "name" => "Oviedo", "province_id" => 1],
];
foreach ($cities as $c) {
    $pdo->prepare("INSERT INTO cities (code, name) VALUES (?, ?)")->execute([$c["code"], $c["name"]]);
}
echo "Inserted " . count($cities) . " cities" . PHP_EOL;

$countries = [
    ["code" => "ES", "name" => "Spain", "icon" => "es"],
    ["code" => "FR", "name" => "France", "icon" => "fr"],
    ["code" => "PT", "name" => "Portugal", "icon" => "pt"],
];
foreach ($countries as $c) {
    $pdo->prepare("INSERT INTO countries (code, name) VALUES (?, ?)")->execute([$c["code"], $c["name"]]);
}
echo "Inserted " . count($countries) . " countries" . PHP_EOL;

$pdo->prepare("INSERT INTO options (active, company_name, email, country, province, city, type_management_stock) VALUES (1, 'Mundo en Verde', 'info@verdeyvida.com', 'ES', 1, 1, 1)")->execute();
echo "Inserted sample option" . PHP_EOL;

echo "Seed data OK" . PHP_EOL;
