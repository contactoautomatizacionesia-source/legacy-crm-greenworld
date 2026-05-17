<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=crm_mundoverde;charset=utf8mb4', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = [
        'suppliers', 'suppliers_brands', 'selections', 'variations',
        'orders', 'order_products', 'order_notes', 'order_statuses',
        'coupons', 'coupon_usages', 'shipping_promotions',
        'shipping_zones', 'shipping_sedes', 'shipping_agency_methods',
        'shipping_methods', 'shipping_zone_methods', 'shipping_zone_locations',
        'shipping_conditions', 'shipping_classes', 'shipping_types',
        'delivery_date_brands', 'delivery_notes', 'delivery_note_products',
        'events', 'manifiestos', 'products', 'inventories',
        'categories', 'brands', 'customers', 'contacts',
        'blogs', 'blog_categories', 'blog_sliders', 'pages',
        'options', 'options_home', 'options_homes', 'countries', 'provinces', 'cities',
        'users', 'teams', 'personal_access_tokens', 'password_resets',
        'languajes', 'coins', 'media', 'libraries',
        'logistics', 'logistics_groups', 'logistics_fields',
        'form_imports', 'form_columns', 'export_configs', 'export_logs', 'product_imports',
        'attributes', 'attribute_values', 'additional_fields',
        'menus', 'notifys_types', 'notifys_clients', 'templates',
        'historicals', 'calendars', 'downloads', 'invoices',
        'settings_stores', 'translations', 'memberships', 'tags', 'meta_data',
        'order_status_transitions'
    ];

    echo "Tabla                          Filas   Estado\n";
    echo str_repeat('─', 70) . "\n";

    foreach ($tables as $t) {
        $exists = $pdo->query("SHOW TABLES LIKE '{$t}'")->fetchColumn();
        if ($exists) {
            $cnt = (int)$pdo->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
            $status = $cnt > 0 ? 'OK ' . $cnt : 'VACIA';
            printf("%-30s %6s  %s", $t, $cnt ?: 0, $status) . "\n";
        } else {
            printf("%-30s %6s  %s", $t, '—', 'NO EXISTE') . "\n";
        }
    }
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
