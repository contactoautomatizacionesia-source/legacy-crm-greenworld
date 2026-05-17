<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create variations table without foreign key first
$pdo->exec("
    CREATE TABLE IF NOT EXISTS variations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        parent_sku VARCHAR(191),
        sku VARCHAR(191),
        name VARCHAR(191),
        position INT,
        images TEXT,
        short_description TEXT,
        description TEXT,
        inventory_id BIGINT UNSIGNED NULL,
        attributes TEXT,
        variations TEXT,
        additional_id BIGINT UNSIGNED NULL,
        weight VARCHAR(191),
        shipping_class VARCHAR(191),
        internal_data TEXT,
        dimensions TEXT,
        tax_class VARCHAR(191),
        publish INT,
        created_at TIMESTAMP NULL DEFAULT NULL,
        updated_at TIMESTAMP NULL DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "variations table created" . PHP_EOL;

echo "DONE" . PHP_EOL;
