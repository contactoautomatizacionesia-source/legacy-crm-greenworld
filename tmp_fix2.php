<?php
$host = "127.0.0.1";
$port = 3306;
$db   = "crm_mundoverde";
$user = "root";
$pass = "";

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Make all optional fields nullable in options table
$fields = ["address","telephone","whatsapp","postal_code","banking_entity","account_number","facebook","x","instagram","linkedin","youtube","type_management_stock","notif_toolbar_status","notif_toolbar_text","sales_rules","suscriber_newletter","blog_config","invoice_number","province","city"];
foreach ($fields as $f) {
    try {
        $pdo->exec("ALTER TABLE options MODIFY COLUMN $f VARCHAR(255) NULL");
        echo "  $f -> nullable OK" . PHP_EOL;
    } catch(Throwable $e) {
        echo "  $f -> SKIP: " . $e->getMessage() . PHP_EOL;
    }
}

$pdo->exec("ALTER TABLE options MODIFY COLUMN notif_toolbar_text TEXT NULL");
echo "  notif_toolbar_text -> nullable OK" . PHP_EOL;

$pdo->exec("ALTER TABLE options MODIFY COLUMN sales_rules TEXT NULL");
echo "  sales_rules -> nullable OK" . PHP_EOL;

$pdo->exec("ALTER TABLE options MODIFY COLUMN suscriber_newletter TEXT NULL");
echo "  suscriber_newletter -> nullable OK" . PHP_EOL;

$pdo->exec("ALTER TABLE options MODIFY COLUMN blog_config LONGTEXT NULL");
echo "  blog_config -> nullable OK" . PHP_EOL;

// Now insert sample data
$pdo->prepare('INSERT INTO options (active, company_name, email, country, province, city, type_management_stock, postal_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute([1, "Mundo en Verde", "info@verdeyvida.com", "ES", 1, 1, 1, "07001"]);
echo "Option inserted" . PHP_EOL;

$opt = $pdo->query("SELECT * FROM options WHERE id=1")->fetch(PDO::FETCH_ASSOC);
echo "Option id=1 found: " . ($opt ? "YES" : "NO") . PHP_EOL;
echo "suscriber_newletter value: " . ($opt["suscriber_newletter"] ?? "NULL") . PHP_EOL;
