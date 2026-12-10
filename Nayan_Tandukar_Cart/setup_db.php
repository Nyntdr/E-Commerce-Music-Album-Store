<?php
/**
 * Database & Table Setup Script
 *
 * Run via CLI:     php setup_db.php
 * Or via browser:  http://localhost/Nayan_Tandukar_Cart/setup_db.php
 */

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'ecomm_user';
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'ECommmerce@123';
$dbName = getenv('DB_NAME') ?: 'ecomm';
$dbPort = (int)(getenv('DB_PORT') ?: 3306);

$isCli = (php_sapi_name() === 'cli');
$br = $isCli ? PHP_EOL : "<br>" . PHP_EOL;

$conn = mysqli_connect($dbHost, $dbUser, $dbPass, '', $dbPort);
if (!$conn) {
    die('MySQL connection failed: ' . mysqli_connect_error() . $br);
}
mysqli_set_charset($conn, 'utf8mb4');

$escapedDb = mysqli_real_escape_string($conn, $dbName);
if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `{$escapedDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die('Failed to create database: ' . mysqli_error($conn) . $br);
}
if (!mysqli_select_db($conn, $dbName)) {
    die('Failed to select database: ' . mysqli_error($conn) . $br);
}

$tables = [
    'users' => "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(255) NOT NULL,
        `email` VARCHAR(255) NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uniq_users_email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'products' => "CREATE TABLE IF NOT EXISTS `products` (
        `product_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(255) NOT NULL,
        `description` TEXT NOT NULL,
        `price` DECIMAL(10, 2) NOT NULL,
        `stock` INT NOT NULL DEFAULT 0,
        `image` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`product_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'cart' => "CREATE TABLE IF NOT EXISTS `cart` (
        `cart_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `user_email` VARCHAR(255) NOT NULL,
        `product_id` INT UNSIGNED NOT NULL,
        `quantity` INT NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`cart_id`),
        KEY `idx_cart_user_email` (`user_email`),
        KEY `idx_cart_product_id` (`product_id`),
        CONSTRAINT `fk_cart_product`
            FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
            ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'wishlist' => "CREATE TABLE IF NOT EXISTS `wishlist` (
        `wishlist_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `user_email` VARCHAR(255) NOT NULL,
        `product_id` INT UNSIGNED NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`wishlist_id`),
        KEY `idx_wishlist_user_email` (`user_email`),
        KEY `idx_wishlist_product_id` (`product_id`),
        CONSTRAINT `fk_wishlist_product`
            FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
            ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'transactions' => "CREATE TABLE IF NOT EXISTS `transactions` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `reference_id` VARCHAR(100) NOT NULL,
        `amount` DECIMAL(10, 2) NOT NULL,
        `status` VARCHAR(50) NOT NULL DEFAULT 'pending',
        `user_email` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        UNIQUE KEY `uniq_transactions_reference_id` (`reference_id`),
        KEY `idx_transactions_user_email` (`user_email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'admin_orders' => "CREATE TABLE IF NOT EXISTS `admin_orders` (
        `order_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `user_email` VARCHAR(255) NOT NULL,
        `total_amount` DECIMAL(10, 2) NOT NULL,
        `order_status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
        `transaction_id` INT UNSIGNED NULL DEFAULT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`order_id`),
        KEY `idx_admin_orders_user_email` (`user_email`),
        KEY `idx_admin_orders_transaction_id` (`transaction_id`),
        CONSTRAINT `fk_admin_orders_transaction`
            FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`)
            ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

    'user_orders' => "CREATE TABLE IF NOT EXISTS `user_orders` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `order_id` INT UNSIGNED NOT NULL,
        `product_id` INT UNSIGNED NOT NULL,
        `quantity` INT NOT NULL DEFAULT 1,
        `price` DECIMAL(10, 2) NOT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `idx_user_orders_order_id` (`order_id`),
        KEY `idx_user_orders_product_id` (`product_id`),
        CONSTRAINT `fk_user_orders_order`
            FOREIGN KEY (`order_id`) REFERENCES `admin_orders` (`order_id`)
            ON DELETE CASCADE,
        CONSTRAINT `fk_user_orders_product`
            FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
            ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
];

echo "Database `{$dbName}` is ready." . $br;

foreach ($tables as $name => $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "[OK] Table `{$name}` created/verified." . $br;
    } else {
        echo "[ERROR] Table `{$name}`: " . mysqli_error($conn) . $br;
    }
}

mysqli_close($conn);
?>
