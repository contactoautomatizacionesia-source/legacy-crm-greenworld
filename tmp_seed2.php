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
    echo "ERROR CONNECT: " . $e->getMessage() . PHP_EOL; exit(1);
}

$provinces = [
    ["code" => "B", "name" => "Barcelona"],
    ["code" => "M", "name" => "Madrid"],
    ["code" => "V", "name" => "Valencia"],
];
foreach ($provinces as $p) {
    $pdo->prepare("INSERT INTO provinces (code, name) VALUES (?, ?)")->execute([$p["code"], $p["name"]]);
}
echo "Provinces: " . count($provinces) . " inserted" . PHP_EOL;

$cities = [
    ["code" => "B", "name" => "Barcelona"],
    ["code" => "M", "name" => "Madrid"],
    ["code" => "V", "name" => "Valencia"],
    ["code" => "GI", "name" => "Girona"],
];
foreach ($cities as $c) {
    $pdo->prepare("INSERT INTO cities (code, name) VALUES (?, ?)")->execute([$c["code"], $c["name"]]);
}
echo "Cities: " . count($cities) . " inserted" . PHP_EOL;

$countries = [
    ["code" => "ES", "name" => "Espana", "icon" => "es"],
    ["code" => "FR", "name" => "Francia", "icon" => "fr"],
    ["code" => "PT", "name" => "Portugal", "icon" => "pt"],
];
foreach ($countries as $c) {
    $pdo->prepare("INSERT INTO countries (code, name, icon) VALUES (?, ?, ?)")->execute([$c["code"], $c["name"], $c["icon"]]);
}
echo "Countries: " . count($countries) . " inserted" . PHP_EOL;

$pdo->prepare('INSERT INTO options (active, company_name, email, country, province, city, type_management_stock) VALUES (1, "Mundo en Verde", "info@verdeyvida.com", "ES", 1, 1, 1)')->execute();
echo "Option inserted" . PHP_EOL;

echo PHP_EOL . "---" . PHP_EOL;
echo "Now test /get_controller endpoint..." . PHP_EOL;

$ch = curl_init("http://127.0.0.1:8001/api/get_controller");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 10,
    CURLOPT_HTTPHEADER => ["Accept: application/json"],
]);
$response = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Status: " . $code . PHP_EOL;
echo "Response: " . substr($response, 0, 500) . PHP_EOL;
