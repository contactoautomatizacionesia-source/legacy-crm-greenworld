CREATE TABLE IF NOT EXISTS provinces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    active TINYINT(1) DEFAULT 1,
    company_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(255) NULL,
    whatsapp VARCHAR(255) NULL,
    country VARCHAR(255) NOT NULL,
    province BIGINT UNSIGNED NULL,
    city BIGINT UNSIGNED NULL,
    address VARCHAR(255) NULL,
    postal_code VARCHAR(255) NULL,
    banking_entity VARCHAR(255) NULL,
    account_number VARCHAR(255) NULL,
    facebook VARCHAR(255) NULL,
    x VARCHAR(255) NULL,
    instagram VARCHAR(255) NULL,
    linkedin VARCHAR(255) NULL,
    youtube VARCHAR(255) NULL,
    type_management_stock INT UNSIGNED NULL,
    notif_toolbar_status VARCHAR(255) NULL,
    notif_toolbar_text VARCHAR(255) NULL,
    sales_rules TEXT NULL,
    suscriber_newletter TEXT NULL,
    blog_config TEXT NULL,
    invoice_number INT UNSIGNED NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (province) REFERENCES provinces(id) ON DELETE SET NULL,
    FOREIGN KEY (city) REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
