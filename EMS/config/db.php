<?php
// config/db.php
if (session_status() === PHP_SESSION_NONE) session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'ems_inventory';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

date_default_timezone_set('Asia/Karachi');

// small escape helper
function esc($v) {
    global $conn;
    return htmlspecialchars(mysqli_real_escape_string($conn, trim($v)), ENT_QUOTES, 'UTF-8');
}
?>

