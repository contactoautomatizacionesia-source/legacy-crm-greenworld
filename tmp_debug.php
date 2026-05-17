<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Check what getOptions(1) returns
$result = $pdo->query("SELECT options.*, countries.name as country_name, provinces.name as province_name, cities.name as city_name FROM options INNER JOIN countries ON countries.code = options.country INNER JOIN provinces ON provinces.id = options.province INNER JOIN cities ON cities.id = options.city WHERE options.id = 1")->fetch(PDO::FETCH_ASSOC);
echo "getOptions(1) result: " . ($result ? "FOUND" : "NOT FOUND") . PHP_EOL;
if ($result) {
    echo "suscriber_newletter: " . substr($result["suscriber_newletter"] ?? "NULL", 0, 80) . PHP_EOL;
}

// Check if contact.getOptions does the same query
require __DIR__ . "/crmmundoverde-master/vendor/autoload.php";
$app = require __DIR__ . "/crmmundoverde-master/bootstrap/app.php";
$app->boot();
$cc = new App\Http\Controllers\ContactController();
$opts = $cc->getOptions(1);
echo PHP_EOL . "ContactController::getOptions(1) raw: " . substr($opts, 0, 200) . PHP_EOL;
$optsArr = json_decode($opts, true);
echo "As array: " . ($optsArr ? "OK" : "NULL") . PHP_EOL;
echo "suscriber_newletter: " . ($optsArr["suscriber_newletter"] ?? "KEY NOT FOUND") . PHP_EOL;
