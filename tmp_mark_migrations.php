<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Migrations that already ran in production but show as pending
// They fail because columns already exist or tables already exist
// Just mark them as done in the migrations table
$applied = [
    "2025_05_17_011746_add_shipping_details_to_orders_table",
    "2025_05_17_020737_add_device_type_to_orders_table",
    "2025_07_20_222733_create_coupon_usages_table",
    "2025_07_20_225508_add_estado_to_coupons_table",
    "2025_07_21_220025_pages",
    "2025_07_23_233944_create_menus_table",
    "2025_08_19_201945_logistics_group",
    "2025_08_26_031952_create_order_status_transitions_table",
    "2025_08_26_041104_create_delivery_notes_table",
    "2025_08_26_041146_create_delivery_note_products_table",
    "2025_08_26_041217_add_shipped_quantity_to_order_products_table",
    "2025_08_27_214915_create_events_table",
    "2025_09_10_121004_create_downloads_table",
    "2025_09_12_235445_create_historicals_table",
];

$batch = (int)$pdo->query("SELECT MAX(batch) FROM migrations")->fetchColumn() + 1;
$inserted = 0;
foreach ($applied as $migration) {
    try {
        $pdo->prepare("INSERT INTO migrations (migration, batch) VALUES (?, ?)")->execute([$migration, $batch]);
        $inserted++;
    } catch(Throwable $e) {
        echo "SKIP $migration: " . $e->getMessage() . PHP_EOL;
    }
}
echo "Marked $inserted migrations as applied (batch=$batch)" . PHP_EOL;
