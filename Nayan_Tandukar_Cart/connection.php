<?php
// Database configuration (supports environment variables or defaults for local XAMPP/LAMP)
if (!defined('host')) {
    define('host', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('duser')) {
    define('duser', getenv('DB_USER') ?: 'ecomm_user');
}
if (!defined('dpass')) {
    define('dpass', getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'ECommmerce@123');
}
if (!defined('ddb')) {
    define('ddb', getenv('DB_NAME') ?: 'ecomm');
}
if (!defined('dport')) {
    define('dport', (int)(getenv('DB_PORT') ?: 3306));
}

$conn = mysqli_connect(host, duser, dpass, ddb, dport);

if (!$conn) {
    die('Unable to connect to the database: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>
