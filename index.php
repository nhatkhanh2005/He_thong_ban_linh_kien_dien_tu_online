<?php
require_once __DIR__ . '/config/db.php';

// Lấy danh sách danh mục để làm bộ lọc
$categories = [];
$catResult = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Nhận tham số tìm kiếm & lọc danh mục từ URL
$search = trim($_GET['q'] ?? '');
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Xây dựng câu truy vấn sản phẩm linh hoạt
$sql = "SELECT p.id, p.name, p.price, p.stock, p.image, p.specs, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE 1=1";
$params = [];
$types = '';

if ($categoryId > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $categoryId;
    $types .= 'i';
}

if ($search !== '') {
    $sql .= " AND (p.name LIKE ? OR p.specs LIKE ? OR p.description LIKE ?)";
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= 'sss';
}

$sql .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Xử lý thêm nhanh vào giỏ hàng nếu có POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = (int)($_POST['product_id'] ?? 0);
    if ($pid > 0) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
    }
    header('Location: cart.php');
    exit;
}

$pageTitle = 'Trang chủ - Cửa hàng Linh kiện Điện tử';
require_once __DIR__ . '/includes/header.php';
?>

<main class="container">
    <section class="filter-bar">
        <h1>Linh kiện điện tử</h1>
        <form method="GET" action="index.php" class="search-form">
            <input
                type="text"
                name="q"
                placeholder="Tìm Arduino, ESP32, cảm biến..."
                value="<?= h($search) ?>"
            >
            <select name="category">
                <option value="0">-- Tất cả danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= h($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Tìm kiếm</button>
            <?php if ($search !== '' || $categoryId > 0): ?>
                <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
            <?php endif; ?>
        </form>
    </section>

    <section class="product-grid">
        <?php if ($products && $products->num_rows > 0): ?>
            <?php while ($item = $products->fetch_assoc()): ?>
                <?php
                $imgPath = 'assets/uploads/products/' . ($item['image'] ?: '');
                $hasImage = !empty($item['image']) && file_exists(__DIR__ . '/' . $imgPath);
                ?>
                <article class="product-card">
                    <a href="product_detail.php?id=<?= (int)$item['id'] ?>" class="product-thumb">
                        <?php if ($hasImage): ?>
                            <img src="<?= h($imgPath) ?>" alt="<?= h($item['name']) ?>">
                        <?php else: ?>
                            <div class="no-image">Chưa có ảnh</div>
                        <?php endif; ?>
                    </a>

                    <div class="product-info">
                        <span class="product-category"><?= h($item['category_name'] ?? 'Chưa phân loại') ?></span>
                        <h2 class="product-title">
                            <a href="product_detail.php?id=<?= (int)$item['id'] ?>"><?= h($item['name']) ?></a>
                        </h2>
                        <p class="product-price"><?= format_price($item['price']) ?></p>
                        <p class="product-stock">
                            <?= (int)$item['stock'] > 0 ? 'Còn hàng: ' . (int)$item['stock'] : 'Hết hàng' ?>
                        </p>

                        <div class="product-actions">
                            <a href="product_detail.php?id=<?= (int)$item['id'] ?>" class="btn btn-secondary">Chi tiết</a>
                            <?php if ((int)$item['stock'] > 0): ?>
                                <form method="POST" action="index.php" style="display:inline;">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <button type="submit" name="add_to_cart" class="btn">Thêm giỏ</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty-message">Không tìm thấy linh kiện phù hợp.</p>
        <?php endif; ?>
    </section>
</main>

<?php
$stmt->close();
require_once __DIR__ . '/includes/footer.php';
?>