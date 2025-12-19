<?php
require 'config.php';

// XỬ LÝ TÌM KIẾM
$keyword = '';
$sql = "SELECT * FROM products";
$params = [];

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $keyword = $_GET['q'];
    $sql .= " WHERE name LIKE :keyword";
    $params['keyword'] = "%$keyword%";
}

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SneakerStore - Cửa hàng giày thể thao</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-custom">
        <div class="container d-flex align-items-center justify-content-between">
            <!-- Brand -->
            <a class="brand-logo" href="index.php">
                <i class="fas fa-running"></i> SneakerStore
            </a>

            <!-- Menu (Desktop) -->
            <div class="d-none d-md-flex align-items-center">
                <a href="index.php" class="nav-link-custom">Nam</a>
                <a href="index.php" class="nav-link-custom">Nữ</a>
                <a href="index.php" class="nav-link-custom">Trẻ em</a>
                <a href="index.php" class="nav-link-custom">Giảm giá</a>
                <a href="index.php" class="nav-link-custom">Thương hiệu</a>
            </div>

            <!-- Search & Actions -->
            <div class="d-flex align-items-center gap-3">
                <form action="index.php" method="GET" class="search-form d-none d-sm-block">
                    <button type="submit" class="search-icon-btn"><i class="fas fa-search"></i></button>
                    <input type="text" name="q" class="search-input" placeholder="Tìm kiếm sản phẩm..."
                        value="<?php echo htmlspecialchars($keyword); ?>">
                </form>

                <div class="nav-icons text-white">
                    <a href="cart.php">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <span class="cart-badge"><?php echo count($_SESSION['cart']); ?></span>
                        <?php endif; ?>
                    </a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="#" title="<?php echo $_SESSION['user']['fullname']; ?>"><i
                                class="fas fa-user-circle"></i></a>
                        <a href="logout.php" title="Đăng xuất" style="font-size: 1rem; margin-left: 5px;"><i
                                class="fas fa-sign-out-alt"></i></a>
                    <?php else: ?>
                        <a href="login.php" title="Đăng nhập"><i class="far fa-user"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- HEADER / HERO SECTION -->
        <?php if (empty($keyword)): ?>
            <div class="hero-section">
                <div class="hero-content">
                    <span class="hero-badge">BỘ SƯU TẬP MỚI</span>
                    <h1 class="hero-title">Khai Phá Tiềm Năng Của Bạn</h1>
                    <p class="hero-desc">Trải nghiệm sự thoải mái và tốc độ tối đa với dòng giày chạy bộ mới nhất của chúng
                        tôi.</p>
                    <a href="#products" class="btn btn-primary-custom">Mua Ngay</a>
                </div>
            </div>
        <?php else: ?>
            <div class="mt-4 mb-2">
                <h4>Kết quả tìm kiếm cho: "<strong><?php echo htmlspecialchars($keyword); ?></strong>"</h4>
            </div>
        <?php endif; ?>

        <!-- FILTER BAR -->
        <div id="products" class="filter-bar mt-5">
            <h2 class="filter-title">Giày xu hướng</h2>
            <div class="d-flex align-items-center gap-2 text-secondary">
                <span>Hiển thị <?php echo count($products); ?> kết quả</span>
            </div>

            <!-- Fake Filters for Visual Matching -->
            <div class="d-none d-md-flex gap-2">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle text-light border-secondary"
                        type="button">Size</button>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle text-light border-secondary"
                        type="button">Màu sắc</button>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle text-light border-secondary"
                        type="button">Thương hiệu</button>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle text-light border-secondary"
                        type="button">Giá</button>
                </div>
            </div>
        </div>

        <!-- PRODUCT GRID -->
        <div class="row g-4 mb-5">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $row): ?>
                    <div class="col-6 col-md-3">
                        <div class="product-card h-100">
                            <!-- Image -->
                            <div class="card-img-wrapper">
                                <span class="tag-new">MỚI</span>
                                <a href="detail.php?id=<?php echo $row['id']; ?>">
                                    <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top"
                                        alt="<?php echo $row['name']; ?>">
                                </a>
                            </div>

                            <!-- Body -->
                            <div class="card-body-custom d-flex flex-column h-100">
                                <a href="detail.php?id=<?php echo $row['id']; ?>">
                                    <h5 class="product-name"><?php echo $row['name']; ?></h5>
                                </a>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i> 4.8
                                </div>

                                <div class="mt-auto price-row">
                                    <span class="product-price"><?php echo number_format($row['price']); ?> ₫</span>
                                    <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-add-cart">
                                        <i class="fas fa-shopping-bag"></i> Thêm
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted py-5">
                    <h3>Không tìm thấy sản phẩm nào!</h3>
                    <a href="index.php" class="btn btn-outline-light mt-3">Quay lại trang chủ</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination (Visual Only) -->
        <div class="d-flex justify-content-center mb-5">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item disabled"><a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="brand-logo mb-3">
                        <i class="fas fa-running"></i> SneakerStore
                    </div>
                    <p class="text-secondary">
                        Điểm đến cao cấp cho giày thể thao và thời trang đường phố. Sản phẩm chính hãng, giao hàng nhanh
                        chóng.
                    </p>
                </div>
                <div class="col-6 col-md-2 mb-4">
                    <h5 class="footer-heading">Cửa hàng</h5>
                    <a href="#" class="footer-link">Hàng mới về</a>
                    <a href="#" class="footer-link">Nam</a>
                    <a href="#" class="footer-link">Nữ</a>
                    <a href="#" class="footer-link">Giảm giá</a>
                </div>
                <div class="col-6 col-md-2 mb-4">
                    <h5 class="footer-heading">Hỗ trợ</h5>
                    <a href="#" class="footer-link">Trung tâm trợ giúp</a>
                    <a href="#" class="footer-link">Đổi trả</a>
                    <a href="#" class="footer-link">Tình trạng đơn hàng</a>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="footer-heading">Công ty</h5>
                    <a href="#" class="footer-link">Về chúng tôi</a>
                    <a href="#" class="footer-link">Sự nghiệp</a>
                    <a href="#" class="footer-link">Liên hệ</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>