<?php

require '../config.php';

// Kiểm tra quyền Admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    header("Location: ../login.php");
    exit();
}

// Xử lý XÓA sản phẩm (Chuyển sang PDO)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    try {
        // Dùng Prepare Statement để xóa an toàn
        $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);

        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        echo "Lỗi xóa sản phẩm: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Sản Phẩm - Admin</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom Admin CSS -->
    <link href="../css/admin.css" rel="stylesheet">
</head>

<body>
    <!-- 2. ADMIN NAVBAR -->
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
        <!-- 3. DASHBOARD HEADER -->
        <div class="page-header">
            <h2 class="page-title">Danh Sách Sản Phẩm</h2>
            <a href="add_product.php" class="btn-add-new">
                <i class="fas fa-plus"></i> Thêm Sản Phẩm Mới
            </a>
        </div>

        <!-- 4. ADMIN TABLE -->
        <div class="table-responsive">
            <table class="table table-admin align-middle">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="15%">Hình ảnh</th>
                        <th width="40%">Tên sản phẩm</th>
                        <th width="20%">Giá</th>
                        <th width="20%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        // Lấy danh sách sản phẩm (PDO)
                        $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC");
                        $stmt->execute();

                        // Duyệt qua từng dòng dữ liệu
                        while ($row = $stmt->fetch()) {
                            ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td>
                                    <?php if (!empty($row['image'])): ?>
                                        <img src="../uploads/<?php echo $row['image']; ?>" width="60" height="60"
                                            class="img-thumbnail-dark" style="object-fit: cover;">
                                    <?php else: ?>
                                        <span class="text-muted">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?php echo $row['name']; ?></td>
                                <td class="text-accent"><?php echo number_format($row['price']); ?> ₫</td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn-action btn-edit"
                                        title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Nút xóa -->
                                    <a href="index.php?delete_id=<?php echo $row['id']; ?>" class="btn-action btn-delete"
                                        title="Xóa"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không? Hành động này không thể hoàn tác!')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        } // Kết thúc vòng lặp while
                    } catch (PDOException $e) {
                        echo "<tr><td colspan='5' class='text-center text-danger'>Lỗi lấy dữ liệu: " . $e->getMessage() . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>