<?php
require '../config.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    echo "Bạn không có quyền truy cập!";
    exit;
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    // Xử lý thông tin ảnh
    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image);

    try {
        // 1. Chuẩn bị câu lệnh SQL với tham số (Placeholders)
        $sql = "INSERT INTO products (name, price, image, description) 
                VALUES (:name, :price, :image, :desc)";

        $stmt = $conn->prepare($sql);

        // 2. Thực thi và gán giá trị
        $data = [
            ':name' => $name,
            ':price' => $price,
            ':image' => $image,
            ':desc' => $desc
        ];

        if ($stmt->execute($data)) {
            // Nếu insert DB thành công thì mới upload ảnh
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $msg = "Thêm sản phẩm thành công!";
            } else {
                $msg = "Thêm vào Database thành công nhưng lỗi Upload ảnh (kiểm tra quyền thư mục)!";
            }
        }
    } catch (PDOException $e) {
        $msg = "Lỗi Database: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sản Phẩm - Admin</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom Admin CSS -->
    <link href="../css/admin.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar -->
    <nav class="admin-navbar">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="admin-brand" href="index.php">
                <i class="fas fa-user-shield"></i> Admin
            </a>
            <div class="d-flex align-items-center">
                <a href="index.php" class="admin-nav-link active">Sản Phẩm</a>
                <a href="orders.php" class="admin-nav-link">Đơn Hàng</a>
                <a href="../index.php" class="admin-nav-link" target="_blank">Xem Shop <i
                        class="fas fa-external-link-alt"></i></a>
                <a href="../logout.php" class="btn-logout">Đăng Xuất</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2 class="page-title">Thêm Sản Phẩm Mới</h2>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Về danh sách
            </a>
        </div>

        <!-- Hiển thị thông báo -->
        <?php if (isset($msg)): ?>
            <div class="alert <?php echo (strpos($msg, 'Lỗi') !== false) ? 'alert-danger' : 'alert-success'; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label-admin">Tên giày</label>
                    <input type="text" name="name" class="form-control-admin" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-admin">Giá tiền (VNĐ)</label>
                    <input type="number" name="price" class="form-control-admin" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-admin">Hình ảnh</label>
                    <input type="file" name="image" class="form-control-admin" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-admin">Mô tả</label>
                    <textarea name="description" class="form-control-admin description-wide" rows="6"></textarea>
                </div>
                <div class="text-end">
                    <button type="submit" name="add" class="btn btn-primary px-4 py-2 fw-bold">Thêm Sản Phẩm</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>