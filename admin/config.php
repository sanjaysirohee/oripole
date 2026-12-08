<?php
error_reporting(E_ALL);
// Production par errors hide rakhne ke liye neeche wali line uncomment karein:
// error_reporting(0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set("Asia/Kolkata");

$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$isLocal  = ($host === 'localhost' || $host === '127.0.0.1');
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';

define('APP_NAME', 'OriPole Admin');

if ($isLocal) {
    define('PROJECT_FOLDER_NAME', '/ktpl/oripole/');
    define('DB_HOSTNAME', 'localhost');
    define('DB_DATABASE', 'oripole_bodb');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');
} else {
    define('PROJECT_FOLDER_NAME', '/');
    define('DB_HOSTNAME', 'localhost');
    define('DB_DATABASE', 'oripole_bodb');
    define('DB_USERNAME', 'oripole_bodb');
    define('DB_PASSWORD', 'vRuZABw3pLFbWU2FkBW2');
}

define('ROOT', rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . PROJECT_FOLDER_NAME);
define('BASE_URL', $protocol . $host . PROJECT_FOLDER_NAME);
define('BASE_ADMIN_URL', BASE_URL . 'admin/');
define('LOGO', BASE_URL . 'img/Logo Oripole.png');

if (file_exists(__DIR__ . '/phpmailer/class.phpmailer.php')) {
    include_once __DIR__ . '/phpmailer/class.phpmailer.php';
}

if (file_exists(__DIR__ . '/connection.php')) {
    include_once __DIR__ . '/connection.php';
} elseif (file_exists(ROOT . 'connection.php')) {
    include_once ROOT . 'connection.php';
}

if (file_exists(__DIR__ . '/function.php')) {
    include_once __DIR__ . '/function.php';
} elseif (file_exists(ROOT . 'function.php')) {
    include_once ROOT . 'function.php';
}
?>