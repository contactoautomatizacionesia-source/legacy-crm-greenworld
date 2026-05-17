<?php
/**
 * SEEDER COMPLETO — Crea y puebla las tablas faltantes/vacías del CRM
 *
 * Ejecutar: php database/seeders/PoblarBDCompleta.php
 */

$host = "127.0.0.1";
$port = 3306;
$user = "root";
$pass = "";
$db   = "crm_mundoverde";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("ERROR conectando a BD: " . $e->getMessage() . "\n");
}

$xlog = function($msg) { echo $msg . "\n"; };

// Utilidades
function tableExists($pdo, $table) {
    return $pdo->query("SHOW TABLES LIKE '$table'")->fetchColumn() !== false;
}

function countRows($pdo, $table) {
    return (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}

// ────────────────────────────────────────────────────────────────────────
// 1. CREACIÓN DE TABLAS FALTANTES (según las migraciones inspeccionadas)
// ────────────────────────────────────────────────────────────────────────

$tablesSchema = [
    'product_orders' => "CREATE TABLE `product_orders` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `qty` int NOT NULL,
        `name` varchar(255) NOT NULL,
        `sku` varchar(255) NOT NULL,
        `order_id` bigint unsigned NOT NULL,
        `created_at` timestamp NULL DEFAULT NULL,
        `updated_at` timestamp NULL DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    'shipping_promotions' => "CREATE TABLE `shipping_promotions` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `type` text, `template` text, `promotion_code` text, `flash_products` text,
        `banner` text, `scheduled_date` text, `allow_professionals` text,
        `belong_groups` text, `bought_clients` text, `not_bought_clients` text,
        `allow_no_purchase` text, `created_at` timestamp NULL, `updated_at` timestamp NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    'shipping_agency_methods' => "CREATE TABLE `shipping_agency_methods` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `title` varchar(255) NOT NULL,
        `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
        `created_at` timestamp NULL, `updated_at` timestamp NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    'shipping_sedes' => "CREATE TABLE `shipping_sedes` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `provider_name` varchar(255) NOT NULL,
        `pickup_address` varchar(255) NOT NULL,
        `pickup_city` varchar(255) NOT NULL,
        `pickup_province` varchar(255) NOT NULL,
        `postal_code` varchar(10) NOT NULL,
        `country` varchar(2) NOT NULL,
        `phone` varchar(20) NOT NULL,
        `created_at` timestamp NULL, `updated_at` timestamp NULL, `deleted_at` timestamp NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    'tags' => "CREATE TABLE `tags` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `slug` varchar(255) NOT NULL,
        `publish` tinyint(1) DEFAULT '1',
        `created_at` timestamp NULL, `updated_at` timestamp NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    'teams' => "CREATE TABLE `teams` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `user_id` bigint unsigned NOT NULL,
        `name` varchar(255) NOT NULL,
        `personal_team` tinyint(1) NOT NULL,
        `created_at` timestamp NULL, `updated_at` timestamp NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
];

foreach ($tablesSchema as $tableName => $schema) {
    if (!tableExists($pdo, $tableName)) {
        $xlog("Creando tabla $tableName...");
        $pdo->exec($schema);
    }
}

// ────────────────────────────────────────────────────────────────────────
// 2. POBLAR DATOS DE PRUEBA
// ────────────────────────────────────────────────────────────────────────

// 2.1 product_orders
if (countRows($pdo, 'product_orders') === 0) {
    $xlog("Sembrando product_orders...");
    $orders = $pdo->query("SELECT id FROM orders LIMIT 5")->fetchAll(PDO::FETCH_COLUMN);
    $products = $pdo->query("SELECT sku, name FROM products WHERE publish = 1 LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    
    if ($orders && $products) {
        $st = $pdo->prepare("INSERT INTO product_orders (qty, name, sku, order_id, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
        foreach ($orders as $oid) {
            foreach ($products as $p) {
                $st->execute([rand(1, 3), $p['name'], $p['sku'], $oid]);
            }
        }
    }
}

// 2.2 shipping_promotions
if (countRows($pdo, 'shipping_promotions') === 0) {
    $xlog("Sembrando shipping_promotions...");
    $pdo->exec("INSERT INTO shipping_promotions (type, promotion_code, created_at) VALUES ('general', 'ENVIO-GRATIS-2026', NOW())");
}

// 2.3 shipping_agency_methods
if (countRows($pdo, 'shipping_agency_methods') === 0) {
    $xlog("Sembrando shipping_agency_methods...");
    $pdo->exec("INSERT INTO shipping_agency_methods (title, is_enabled, created_at) VALUES 
        ('SEUR 24h', 1, NOW()), ('Correos Express', 1, NOW()), ('Recogida Local', 1, NOW())");
}

// 2.4 shipping_sedes
if (countRows($pdo, 'shipping_sedes') === 0) {
    $xlog("Sembrando shipping_sedes...");
    $pdo->exec("INSERT INTO shipping_sedes (provider_name, pickup_address, pickup_city, pickup_province, postal_code, country, phone, created_at) 
        VALUES ('Sede Central Madrid', 'Calle de Alcalá 123', 'Madrid', 'Madrid', '28009', 'ES', '+34910000000', NOW())");
}

// 2.5 tags
if (countRows($pdo, 'tags') === 0) {
    $xlog("Sembrando tags...");
    $pdo->exec("INSERT INTO tags (name, slug, publish, created_at) VALUES 
        ('Plantas de Interior', 'plantas-interior', 1, NOW()),
        ('Herramientas', 'herramientas', 1, NOW()),
        ('Ofertas Primavera', 'ofertas-primavera', 1, NOW())");
}

// 2.6 teams
if (countRows($pdo, 'teams') === 0) {
    $xlog("Sembrando teams...");
    $userExists = $pdo->query("SELECT id FROM users LIMIT 1")->fetchColumn();
    if ($userExists) {
        $pdo->exec("INSERT INTO teams (user_id, name, personal_team, created_at) VALUES ($userExists, 'Admin Team', 1, NOW())");
    }
}

// 2.7 events
if (tableExists($pdo, 'events') && countRows($pdo, 'events') === 0) {
    $xlog("Sembrando events...");
    $maxId = (int)$pdo->query("SELECT MAX(id) FROM events")->fetchColumn() ?: 0;
    $newId = $maxId + 1;
    $pdo->exec("INSERT INTO events (id, title, start, end, created_at) VALUES ($newId, 'Revisión de Inventario', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 DAY), NOW())");
}

// 2.8 delivery_date_brands
if (tableExists($pdo, 'delivery_date_brands') && countRows($pdo, 'delivery_date_brands') === 0) {
    $xlog("Sembrando delivery_date_brands...");
    $brandExists = $pdo->query("SELECT id FROM brands LIMIT 1")->fetchColumn();
    if ($brandExists) {
        $maxId = (int)$pdo->query("SELECT MAX(id) FROM delivery_date_brands")->fetchColumn() ?: 0;
        $newId = $maxId + 1;
        $pdo->exec("INSERT INTO delivery_date_brands (id, brand_id, country, delivery_day, end_delivery_day, created_at) 
            VALUES ($newId, $brandExists, 'ES', '2', '4', NOW())");
    }
}

$xlog("✅ Seeder completado exitosamente.");
