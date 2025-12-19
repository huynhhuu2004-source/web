<?php
require 'config.php'; // Đảm bảo file này có session_start()

// Lấy ID từ URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Dùng id để giữ chỗ
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    // Gán giá trị an toàn
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch();
}

if (!$product) {
    die("Sản phẩm không tồn tại");
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - SneakerStore</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/detail.css" rel="stylesheet">
</head>

<body>
    <!-- NAVBAR (Reused) -->
    <nav class="navbar-custom">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="brand-logo" href="index.php">
                <i class="fas fa-running"></i> SneakerStore
            </a>
            <div class="d-none d-md-flex align-items-center">
                <a href="index.php" class="nav-link-custom">Nam</a>
                <a href="index.php" class="nav-link-custom">Nữ</a>
                <a href="index.php" class="nav-link-custom">Trẻ em</a>
                <a href="index.php" class="nav-link-custom">Giảm giá</a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="nav-icons text-white">
                    <a href="cart.php">
                        <i class="fas fa-shopping-cart"></i>
                        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                            <span class="cart-badge"><?php echo count($_SESSION['cart']); ?></span>
                        <?php endif; ?>
                    </a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
                    <?php else: ?>
                        <a href="login.php"><i class="far fa-user"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container product-detail-container">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-secondary">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-secondary">Sản phẩm</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $product['name']; ?></li>
            </ol>
        </nav>

        <div class="row">
            <!-- Left: Image -->
            <div class="col-md-6 mb-4">
                <div class="product-image-container">
                    <img src="uploads/<?php echo $product['image']; ?>" class="product-detail-img"
                        alt="<?php echo $product['name']; ?>">
                </div>
            </div>

            <!-- Right: Info -->
            <div class="col-md-6">
                <div class="product-info-container">
                    <h1 class="product-detail-title"><?php echo $product['name']; ?></h1>
                    <div class="product-detail-price"><?php echo number_format($product['price']); ?> ₫</div>

                    <div class="mb-4">
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star text-warning"></i>
                        <i class="fas fa-star-half-alt text-warning"></i>
                        <span class="text-secondary ms-2">(4.8/5 đánh giá)</span>
                    </div>

                    <p class="product-detail-desc"><?php echo $product['description']; ?></p>

                    <form action="cart.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

                        <div class="specs-grid mb-4">
                            <div class="spec-item">
                                <label class="form-label-custom">Kích cỡ (Size)</label>
                                <select name="size" class="form-select-custom" required>
                                    <option value="">Chọn size</option>
                                    <option value="37">37</option>
                                    <option value="38">38</option>
                                    <option value="39">39</option>
                                    <option value="40">40</option>
                                    <option value="41">41</option>
                                    <option value="42">42</option>
                                    <option value="43">43</option>
                                </select>
                            </div>
                            <div class="spec-item">
                                <label class="form-label-custom">Màu sắc</label>
                                <select name="color" class="form-select-custom" required>
                                    <option value="">Chọn màu</option>
                                    <option value="Đen">Đen</option>
                                    <option value="Trắng">Trắng</option>
                                    <option value="Đỏ">Đỏ</option>
                                    <option value="Xanh">Xanh</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom">Số lượng</label>
                            <div class="quantity-input-wrapper">
                                <input type="number" name="quantity" value="1" min="1"
                                    class="form-control-custom text-center" required>
                            </div>
                        </div>

                        <?php if (isset($_SESSION['user'])): ?>
                            <button type="submit" name="add_to_cart" class="btn-add-cart-lg">
                                <i class="fas fa-shopping-bag"></i> Thêm vào giỏ
                            </button>
                        <?php else: ?>
                            <button type="button"
                                onclick="alert('Bạn cần đăng nhập trước!'); window.location.href='login.php'"
                                class="btn-login-to-buy">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập để mua hàng
                            </button>
                        <?php endif; ?>

                        <div class="mt-3 text-center">
                            <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Quay lại cửa hàng</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER (Simple) -->
    <footer class="footer-custom mt-5">
        <div class="container text-center text-secondary">
            &copy; 2024 SneakerStore. All rights reserved.
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>