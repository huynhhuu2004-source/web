<?php

require '../config.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    echo "Bạn không có quyền truy cập!";
    exit;
}

// 1. LẤY THÔNG TIN SẢN PHẨM CŨ ĐỂ HIỆN LÊN FORM
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();

    if (!$row) {
        die("Sản phẩm không tồn tại!");
    }
} else {
    die("Thiếu ID sản phẩm!");
}

// 2. XỬ LÝ CẬP NHẬT
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    try {
        // Kiểm tra xem người dùng có chọn ảnh mới không
        if (!empty($_FILES['image']['name'])) {
            // --- TRƯỜNG HỢP 1: CÓ THAY ẢNH ---
            $image = $_FILES['image']['name'];
            $target = "../uploads/" . basename($image);

            $sql = "UPDATE products SET name=:name, price=:price, description=:desc, image=:image WHERE id=:id";
            $stmt = $conn->prepare($sql);

            $params = [
                ':name' => $name,
                ':price' => $price,
                ':desc' => $desc,
                ':image' => $image,
                ':id' => $id
            ];

            // Upload ảnh trước, nếu ok thì update DB
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $stmt->execute($params);
                header("Location: index.php");
                exit();
            } else {
                echo "<script>alert('Lỗi upload ảnh mới!');</script>";
            }
        } else {
            // --- TRƯỜNG HỢP 2: KHÔNG THAY ẢNH (GIỮ NGUYÊN) ---
            $sql = "UPDATE products SET name=:name, price=:price, description=:desc WHERE id=:id";
            $stmt = $conn->prepare($sql);

            $params = [
                ':name' => $name,
                ':price' => $price,
                ':desc' => $desc,
                ':id' => $id
            ];

            $stmt->execute($params);
            header("Location: index.php");
            exit();
        }
    } catch (PDOException $e) {
        echo "Lỗi Cập nhật: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Sản Phẩm - Admin</title>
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
            <h2 class="page-title">Sửa Sản Phẩm</h2>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Về danh sách
            </a>
        </div>

        <div class="form-card">
            <div class="mb-4 border-bottom pb-2">
                <h5 class="text-accent">Đang sửa: <?php echo $row['name']; ?></h5>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label-admin">Tên sản phẩm</label>
                    <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control-admin"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label-admin">Giá tiền</label>
                    <input type="number" name="price" value="<?php echo $row['price']; ?>" class="form-control-admin"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label-admin">Hình ảnh hiện tại:</label>
                    <div class="mb-2">
                        <img src="../uploads/<?php echo $row['image']; ?>" width="100" class="img-thumbnail-dark">
                    </div>

                    <label class="form-label-admin">Chọn ảnh mới (Nếu muốn thay đổi):</label>
                    <input type="file" name="image" class="form-control-admin">
                </div>

                <div class="mb-3">
                    <label class="form-label-admin">Mô tả</label>
                    <textarea name="description" class="form-control-admin"
                        rows="4"><?php echo $row['description']; ?></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" name="update" class="btn btn-primary px-4 py-2">
                        <i class="fas fa-save"></i> Cập nhật sản phẩm
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>