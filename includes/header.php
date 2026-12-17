<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa hàng linh kiện điện tử</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="index.php" class="logo">LKDT Store</a>
        <nav class="nav-links">
            <a href="index.php">Trang chủ</a>
            <a href="cart.php">Giỏ hàng (<?= (int)$cart_count ?>)</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <span>Xin chào, <strong><?= h($_SESSION['full_name'] ?? $_SESSION['username']) ?></strong></span>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin/index.php">Quản trị</a>
                <?php endif; ?>
                <a href="logout.php">Đăng xuất</a>
            <?php else: ?>
                <a href="login.php">Đăng nhập</a>
                <a href="register.php">Đăng ký</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
