<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create options_home table
$pdo->exec("
    CREATE TABLE IF NOT EXISTS options_home (
        id INT AUTO_INCREMENT PRIMARY KEY,
        type VARCHAR(50) NOT NULL,
        title VARCHAR(255),
        description TEXT,
        images TEXT,
        products TEXT,
        created_at TIMESTAMP NULL DEFAULT NULL,
        updated_at TIMESTAMP NULL DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "options_home table created" . PHP_EOL;

// Create selections table
$pdo->exec("
    CREATE TABLE IF NOT EXISTS selections (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255),
        description TEXT,
        url VARCHAR(255),
        url_text VARCHAR(255),
        products TEXT,
        images TEXT,
        created_at TIMESTAMP NULL DEFAULT NULL,
        updated_at TIMESTAMP NULL DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");
echo "selections table created" . PHP_EOL;

// Insert sample data for featured banner
$pdo->exec("
    INSERT INTO options_home (type, title, description, images, products) VALUES 
    ('banner', 'Ofertas de Primavera', 'Descubre nuestras mejores ofertas', '[]', '[]'),
    ('featured', 'Productos Destacados', 'Los más vendidos', '[]', '[]')
");
echo "Sample data inserted" . PHP_EOL;

echo "DONE" . PHP_EOL;
