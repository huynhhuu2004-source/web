<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'config.php';

if (session_status() == PHP_SESSION_NONE)
    session_start();

// --- HÀM HỖ TRỢ ĐỒNG BỘ SESSION -> DATABASE ---
function syncCartToDB($conn)
{
    if (isset($_SESSION['user']) && isset($_SESSION['cart'])) {
        $uid = $_SESSION['user']['id'];

        //  Xóa sạch giỏ cũ của user này trong DB
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = :uid");
        $stmt->execute(['uid' => $uid]);

        // Lưu lại toàn bộ giỏ hàng hiện tại vào DB
        $stmt_insert = $conn->prepare("INSERT INTO cart (user_id, product_id, size, color, quantity) VALUES (:uid, :pid, :size, :color, :qty)");

        foreach ($_SESSION['cart'] as $item) {
            $stmt_insert->execute([
                'uid' => $uid,
                'pid' => $item['id'],
                'size' => $item['size'],
                'color' => $item['color'],
                'qty' => $item['qty']
            ]);
        }
    }
}


// 1. LOGIC THÊM VÀO GIỎ
if (isset($_POST['add_to_cart'])) {

    // --- KIỂM TRA ĐĂNG NHẬP ---
    if (!isset($_SESSION['user'])) {
        echo "<script>
            alert('Bạn cần ĐĂNG NHẬP để thêm sản phẩm vào giỏ hàng!');
            window.location.href = 'login.php';
        </script>";
        exit(); // Dừng ngay lập tức, không cho chạy code phía dưới
    }


    // lấy dữ liệu
    $id = $_POST['id'];
    $size = $_POST['size'];
    $color = $_POST['color'];
    $qty = (int) $_POST['quantity'];
    $key = $id . "_" . $size . "_" . $color;

    if (!isset($_SESSION['cart']))
        $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$key] = [
            'id' => $id,
            'qty' => $qty,
            'size' => $size,
            'color' => $color
        ];
    }

    // ĐỒNG BỘ NGAY LẬP TỨC
    syncCartToDB($conn);

    echo "<script>window.location.href = 'cart.php';</script>";
    exit();
}

// ---------------------------------------------------------
// 2. LOGIC XÓA SẢN PHẨM
// ---------------------------------------------------------
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $key = $_GET['key'];
    unset($_SESSION['cart'][$key]);

    // ĐỒNG BỘ NGAY LẬP TỨC
    syncCartToDB($conn);

    echo "<script>window.location.href = 'cart.php';</script>";
    exit();
}

// ---------------------------------------------------------
// 3. LOGIC THANH TOÁN
// ---------------------------------------------------------
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    if (!isset($_SESSION['user'])) {
        echo "<script>alert('Bạn cần đăng nhập!'); window.location.href = 'login.php';</script>";
        exit();
    }

    $user_id = $_SESSION['user']['id'];
    $total_money = $_POST['total_money'];

    try {
        // Tạo đơn hàng
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_money) VALUES (:uid, :total)");
        $stmt->execute(['uid' => $user_id, 'total' => $total_money]);
        $order_id = $conn->lastInsertId();

        // Lưu chi tiết
        $stmt_detail = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price, size, color) VALUES (:oid, :pid, :qty, :price, :size, :color)");
        $stmt_price = $conn->prepare("SELECT price FROM products WHERE id = :pid");

        foreach ($_SESSION['cart'] as $item) {
            $stmt_price->execute(['pid' => $item['id']]);
            $prod = $stmt_price->fetch();
            if ($prod) {
                $stmt_detail->execute([
                    'oid' => $order_id,
                    'pid' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $prod['price'],
                    'size' => $item['size'],
                    'color' => $item['color']
                ]);
            }
        }

        // Đặt hàng xong thì XÓA GIỎ HÀNG (Cả session và DB)
        unset($_SESSION['cart']);
        syncCartToDB($conn); // Gọi hàm này khi session trống nó sẽ xóa sạch DB

        echo "<script>alert('Đặt hàng thành công!'); window.location.href = 'index.php';</script>";
        exit();
    } catch (PDOException $e) {
        echo "Lỗi thanh toán: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - SneakerStore</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/cart.css" rel="stylesheet">
</head>

<body>

    <!-- NAVBAR (Reused from index.php) -->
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

    <div class="container mt-5">

        <?php if (!empty($_SESSION['cart'])): ?>
            <!-- ACTIVE CART -->
            <h2 class="mb-4 fw-bold">Giỏ Hàng Của Bạn</h2>
            <div class="row">
                <div class="col-lg-8">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Giá</th>
                                <th>Tổng</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            $stmt_prod = $conn->prepare("SELECT * FROM products WHERE id = :id");
                            foreach ($_SESSION['cart'] as $key => $item):
                                $stmt_prod->execute(['id' => $item['id']]);
                                $product = $stmt_prod->fetch();
                                if (!$product)
                                    continue;
                                $subtotal = $product['price'] * $item['qty'];
                                $total += $subtotal;
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="uploads/<?php echo $product['image']; ?>"
                                                style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                                            <div>
                                                <div class="cart-item-title"><?php echo $product['name']; ?></div>
                                                <div class="cart-item-desc">Size: <?php echo $item['size']; ?> | Màu:
                                                    <?php echo $item['color']; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $item['qty']; ?></span>
                                    </td>
                                    <td><?php echo number_format($product['price']); ?> ₫</td>
                                    <td class="fw-bold text-info"><?php echo number_format($subtotal); ?> ₫</td>
                                    <td>
                                        <a href="cart.php?action=delete&key=<?php echo $key; ?>" class="btn-remove" title="Xóa">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="index.php" class="btn btn-outline-secondary text-light mt-3"><i class="fas fa-arrow-left"></i>
                        Tiếp tục mua sắm</a>
                </div>
                <div class="col-lg-4">
                    <div class="checkout-summary">
                        <h4 class="mb-3">Tổng cộng</h4>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="text-secondary">Tạm tính:</span>
                            <span class="fw-bold fs-4"><?php echo number_format($total); ?> ₫</span>
                        </div>
                        <form method="POST">
                            <input type="hidden" name="total_money" value="<?php echo $total; ?>">
                            <button type="submit" name="checkout" class="btn btn-primary-custom w-100 p-3">THANH TOÁN
                                NGAY</button>
                        </form>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- EMPTY CART -->
            <div class="empty-cart-container">
                <!-- Shopping Cart Icon / Image -->
                <div class="d-flex justify-content-center">
                    <div style="background-color: #1e293b; padding: 2rem; border-radius: 50%;">
                        <i class="fas fa-shopping-cart fa-5x text-secondary"></i>
                    </div>
                </div>

                <h2 class="empty-cart-title mt-4">Giỏ hàng của bạn đang trống</h2>
                <p class="empty-cart-desc">
                    Có vẻ như bạn chưa chọn được đôi giày nào. Hãy xem các mẫu mới nhất của chúng tôi để tìm đôi giày ưng ý.
                </p>
                <a href="index.php" class="btn btn-primary-custom">Tiếp tục mua sắm</a>
            </div>

            <!-- SUGGESTIONS -->
            <div class="suggestion-section">
                <div class="suggestion-header">
                    <h3 class="suggestion-title">Có thể bạn sẽ thích</h3>
                    <a href="index.php" class="link-view-all">Xem tất cả <i class="fas fa-arrow-right"></i></a>
                </div>

                <div class="row g-4">
                    <?php
                    $stmt_rand = $conn->prepare("SELECT * FROM products ORDER BY RAND() LIMIT 4");
                    $stmt_rand->execute();
                    while ($row = $stmt_rand->fetch()):
                        ?>
                        <div class="col-6 col-md-3">
                            <div class="product-card h-100">
                                <div class="card-img-wrapper">
                                    <a href="detail.php?id=<?php echo $row['id']; ?>">
                                        <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top"
                                            alt="<?php echo $row['name']; ?>">
                                    </a>
                                </div>
                                <div class="card-body-custom d-flex flex-column h-100">
                                    <a href="detail.php?id=<?php echo $row['id']; ?>">
                                        <h5 class="product-name"><?php echo $row['name']; ?></h5>
                                    </a>
                                    <div class="mt-auto price-row">
                                        <span class="product-price text-info"><?php echo number_format($row['price']); ?>
                                            ₫</span>
                                        <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-add-cart">
                                            <i class="fas fa-shopping-bag"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- FOOTER (Simple version) -->
    <footer class="footer-custom mt-5">
        <div class="container text-center text-secondary">
            &copy; 2024 SneakerStore. All rights reserved.
        </div>
    </footer>

</body>

</html>