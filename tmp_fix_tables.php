<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fix options table id column
$pdo->exec("
    ALTER TABLE options 
    MODIFY COLUMN id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
");
echo "options.id fixed to AUTO_INCREMENT PRIMARY KEY" . PHP_EOL;

// Fix countries table id column  
$pdo->exec("
    ALTER TABLE countries
    MODIFY COLUMN id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
");
echo "countries.id fixed to AUTO_INCREMENT PRIMARY KEY" . PHP_EOL;

// Now insert sample data
$pdo->prepare('INSERT INTO options (active, company_name, email, country, province, city, type_management_stock, postal_code) VALUES (1, "Mundo en Verde", "info@verdeyvida.com", "ES", 1, 1, 1, "07001")')->execute();
echo "Option inserted" . PHP_EOL;

// Verify
$opt = $pdo->query("SELECT * FROM options WHERE id=1")->fetch(PDO::FETCH_ASSOC);
echo "Option found: " . ($opt ? "YES (id={$opt["id"]}, company={$opt["company_name"]})" : "NO") . PHP_EOL;
