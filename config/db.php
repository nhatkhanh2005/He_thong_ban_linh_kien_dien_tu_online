<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ban_linh_kien';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die('Lỗi kết nối CSDL: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function format_price($price) {
    return number_format((float)$price, 0, ',', '.') . ' đ';
}
?>