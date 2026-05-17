<?php
/**
 * SEEDER — Datos faltantes del CRM
 *
 * Crea las tablas faltantes y las puebla con datos realistas si están vacías.
 *
 * Cobertura:
 *   suppliers         — 10 proveedores de jardinería
 *   suppliers_brands  — 90 relaciones proveedores × marcas
 *   selections        — 3 selecciones (más vendidos, ofertas, novedades)
 *   variations        — 5 variaciones de productos variables
 *
 * Uso:  php database/seeders/MissingTablesSeeder.php
 */

$host = "127.0.0.1";
$port = 3306;
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=crm_mundoverde;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("ERROR conectando a BD: " . $e->getMessage() . "\n");
}

$xlog = function($msg) { echo $msg . "\n"; };

// ── 0. Datos de referencia ───────────────────────────────────────
$brandIds   = $pdo->query("SELECT id FROM brands ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
$brandCount = count($brandIds);
$xlog("Marcas disponibles: $brandCount");

$publicProds = $pdo->query("SELECT id FROM products WHERE publish = 1 ORDER BY created_at DESC LIMIT 50")
    ->fetchAll(PDO::FETCH_COLUMN);
$xlog("Productos publicados: " . count($publicProds));

// ════════════════════════════════════════════════════════════════
// 1. suppliers — crear tabla si no existe
// ════════════════════════════════════════════════════════════════
if (!$pdo->query("SHOW TABLES LIKE 'suppliers'")->fetchColumn()) {
    $xlog("\n▶ Creando tabla 'suppliers'...");
    $pdo->exec("
        CREATE TABLE suppliers (
            id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name            TEXT,
            slug            TEXT,
            publish         TEXT,
            supplier_editor TEXT,
            created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $xlog("  'suppliers' creada");
}

// ════════════════════════════════════════════════════════════════
// 2. suppliers_brands — crear tabla si no existe
//    NOTA: no se definen FKs porque la tabla 'brands' no tiene índice PK
//    sobre 'id' (pero los valores sí son únicos).
// ════════════════════════════════════════════════════════════════
if (!$pdo->query("SHOW TABLES LIKE 'suppliers_brands'")->fetchColumn()) {
    $xlog("\n▶ Creando tabla 'suppliers_brands'...");
    $pdo->exec("
        CREATE TABLE suppliers_brands (
            id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            brand_id    BIGINT UNSIGNED NOT NULL,
            supplier_id BIGINT UNSIGNED NOT NULL,
            created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_brand    (brand_id),
            INDEX idx_supplier (supplier_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $xlog("  'suppliers_brands' creada (sin FK — brands.id sin PK index)");
}

// ════════════════════════════════════════════════════════════════
// 3. Seed suppliers (solo si filas == 0)
// ════════════════════════════════════════════════════════════════
$supCnt = (int)$pdo->query("SELECT COUNT(*) FROM suppliers")->fetchColumn();
if ($supCnt === 0) {
    $xlog("\n▶ Sembrando 'suppliers'...");
    $rows = [
        ['Jardín Verde Proveedores',          'jardin-verde'],
        ['AgroGarden Distribuciones',         'agrogarden'],
        ['Plantas y Macetas S.L.',            'plantas-macetas'],
        ['Decoración Natural España',         'decoracion-natural'],
        ['Maquinaria Jardín Profesional',     'maquinaria-jardin'],
        ['Riego System Import',               'riego-system'],
        ['Suelo y Abono Distribuidora',       'suelo-abono'],
        ['Mobiliario de Jardín Mediterráneo', 'mobiliario-jardin'],
        ['Herramientas de Cultivo Exclusive', 'herramientas-cultivo'],
        ['Semillas y Bulbos Herrera',         'semillas-bulbos'],
    ];
    $st = $pdo->prepare(
        "INSERT INTO suppliers (name, slug, publish, supplier_editor, created_at, updated_at)
         VALUES (:n, :s, '1', 'admin', NOW(), NOW())"
    );
    foreach ($rows as $r) { $st->execute([':n'=>$r[0], ':s'=>$r[1]]); }
    $xlog("  " . count($rows) . " proveedores insertados");
} else {
    $xlog("\n'suppliers' ya tiene $supCnt filas — se omite");
}

// Actualizar lista de IDs
$supIds = $pdo->query("SELECT id FROM suppliers ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);

// ════════════════════════════════════════════════════════════════
// 4. Seed suppliers_brands (solo si filas == 0)
// ════════════════════════════════════════════════════════════════
$sbCnt = (int)$pdo->query("SELECT COUNT(*) FROM suppliers_brands")->fetchColumn();
if ($sbCnt === 0) {
    $xlog("\n▶ Sembrando 'suppliers_brands'...");
    if (!empty($supIds) && !empty($brandIds)) {
        $st = $pdo->prepare(
            "INSERT INTO suppliers_brands (brand_id, supplier_id, created_at, updated_at)
             VALUES (:b, :s, NOW(), NOW())"
        );
        $perSup = (int)ceil($brandCount / max(1, count($supIds)));
        $idx = 0; $ins = 0;
        foreach ($supIds as $sid) {
            for ($i = 0; $i < $perSup && $idx < $brandCount; $i++, $idx++) {
                $st->execute([':b' => $brandIds[$idx], ':s' => $sid]);
                $ins++;
            }
        }
        $xlog("  $ins relaciones insertadas ($brandCount marcas / " . count($supIds) . " proveedores)");
    } else {
        $xlog("  Saltado: faltan suppliers o brands");
    }
} else {
    $xlog("\n'suppliers_brands' ya tiene $sbCnt filas — se omite");
}

// ════════════════════════════════════════════════════════════════
// 5. Seed selections (solo si filas == 0)
// ════════════════════════════════════════════════════════════════
$selCnt = (int)$pdo->query("SELECT COUNT(*) FROM selections")->fetchColumn();
if ($selCnt === 0) {
    $xlog("\n▶ Sembrando 'selections'...");
    if (!empty($publicProds)) {
        $selections = [
            [
                'title'       => 'Productos Más Vendidos',
                'description' => 'Nuestros artículos más populares, elegidos por nuestros clientes.',
                'url'         => 'mas-vendidos',
                'url_text'    => 'Ver más vendidos',
                'products'    => array_slice($publicProds, 0, 10),
            ],
            [
                'title'       => 'Ofertas de Temporada',
                'description' => 'Descubre nuestras ofertas destacadas en productos de jardinería.',
                'url'         => 'ofertas',
                'url_text'    => 'Ver ofertas',
                'products'    => array_slice($publicProds, 5, 10),
            ],
            [
                'title'       => 'Novedades del Catálogo',
                'description' => 'Los últimos productos añadidos a la tienda.',
                'url'         => 'novedades',
                'url_text'    => 'Explorar novedades',
                'products'    => array_slice($publicProds, 0, 8),
            ],
        ];
        $st = $pdo->prepare(
            "INSERT INTO selections (title, description, url, url_text, products, images, created_at, updated_at)
             VALUES (:t, :d, :u, :ut, :p, NULL, NOW(), NOW())"
        );
        foreach ($selections as $s) {
            $st->execute([
                ':t'   => $s['title'],
                ':d'   => $s['description'],
                ':u'   => $s['url'],
                ':ut'  => $s['url_text'],
                ':p'   => json_encode($s['products']),
            ]);
        }
        $xlog("  " . count($selections) . " selecciones insertadas");
    } else {
        $xlog("  Saltado: no hay productos publicados");
    }
} else {
    $xlog("\n'selections' ya tiene $selCnt filas — se omite");
}

// ════════════════════════════════════════════════════════════════
// 6. Seed variations (solo si filas == 0)
// ════════════════════════════════════════════════════════════════
$varCnt = (int)$pdo->query("SELECT COUNT(*) FROM variations")->fetchColumn();
if ($varCnt === 0) {
    $xlog("\n▶ Sembrando 'variations'...");
    $vp = $pdo->query("
        SELECT sku FROM products
        WHERE product_type = 'variable' AND publish = 1
        ORDER BY id LIMIT 5
    ")->fetchAll(PDO::FETCH_COLUMN);
    if (!empty($vp)) {
        $stv = $pdo->prepare("
            INSERT INTO variations
            (parent_sku, sku, name, position, images, short_description,
             attributes, variations, shipping_class, inventory_id, created_at, updated_at)
            VALUES (:ps, :sku, :nm, 1, :img, NULL, :att, :var, NULL, NULL, NOW(), NOW())
        ");
        foreach ($vp as $sku) {
            $stv->execute([
                ':ps'  => $sku,
                ':sku' => $sku . '-VAR',
                ':nm'  => "Variación de $sku",
                ':img' => json_encode([["$sku.jpg"]]),
                ':att' => json_encode([['name' => 'Talla', 'option' => 'M', 'slug' => 'm']]),
                ':var' => json_encode([[
                    'attributes'    => ['Talla' => ['slug' => 'm', 'name' => 'M']],
                    'regular_price' => '29.99',
                    'sale_price'    => '24.99',
                ]]),
            ]);
        }
        $xlog("  " . count($vp) . " variaciones insertadas");
    } else {
        $xlog("  Saltado: no hay productos variables publicados");
    }
} else {
    $xlog("\n'variations' ya tiene $varCnt filas — se omite");
}

// ════════════════════════════════════════════════════════════════
// 7. Resumen
// ════════════════════════════════════════════════════════════════
$xlog("\n╔═══════════════════════════╦══════╗");
$xlog("║        RESUMEN            ║      ║");
$xlog("╠═══════════════════════════╬══════╣");
foreach (['suppliers', 'suppliers_brands', 'selections', 'variations'] as $t) {
    $c = $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
    $ok = $pdo->query("SHOW TABLES LIKE '$t'")->fetchColumn();
    if ($ok) {
        $xlog(sprintf("║  %-25s ║%5s  ║", $t, $c ?: 0));
    } else {
        $xlog(sprintf("║  %-25s ║  —  ║", $t));
    }
}
$xlog("╚═══════════════════════════╩══════╝");
$xlog("\nSeeder terminado.");
