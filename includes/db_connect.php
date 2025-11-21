<?php
// includes/db_connect.php
// Cấu hình DB - chỉnh lại theo môi trường của bạn
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_help_forum'  );
define('DB_USER', 'root');
define('DB_PASS', '');

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, $options);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}
