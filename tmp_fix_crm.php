<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "PDO connected to: " . $db . PHP_EOL;

    $sql = file_get_contents(__DIR__ . "/tmp_fix_crm.sql");
    // Remove UTF-8 BOM if present
    $sql = preg_replace("/^\xEF\xBB\xBF/", "", $sql);
    $pdo->exec($sql);
    echo "SQL executed OK" . PHP_EOL;
} catch(Throwable $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
