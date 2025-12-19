<?php
require '../config.php';

// Kiểm tra quyền Admin (Nên thêm vào để bảo mật)
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    echo "Bạn không có quyền truy cập!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Đơn Hàng - Admin</title>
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
                <a href="index.php" class="admin-nav-link">Sản Phẩm</a>
                <a href="orders.php" class="admin-nav-link active">Đơn Hàng</a>
                <a href="../index.php" class="admin-nav-link" target="_blank">Xem Shop <i
                        class="fas fa-external-link-alt"></i></a>
                <a href="../logout.php" class="btn-logout">Đăng Xuất</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2 class="page-title">Danh Sách Đơn Hàng</h2>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay lại sản phẩm
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-admin align-middle">
                <thead>
                    <tr>
                        <th width="10%">Mã ĐH</th>
                        <th width="20%">Khách hàng</th>
                        <th width="20%">Ngày đặt</th>
                        <th width="15%">Tổng tiền</th>
                        <th width="35%">Chi tiết sản phẩm</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        // 1. CHUẨN BỊ CÂU LỆNH LẤY CHI TIẾT
                        $sql_detail = "SELECT order_details.*, products.name 
                                       FROM order_details 
                                       JOIN products ON order_details.product_id = products.id 
                                       WHERE order_id = :oid";
                        $stmt_detail = $conn->prepare($sql_detail);

                        // 2. LẤY DANH SÁCH ĐƠN HÀNG
                        $sql = "SELECT orders.*, users.fullname 
                                FROM orders 
                                JOIN users ON orders.user_id = users.id 
                                ORDER BY orders.id DESC";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();

                        // 3. DUYỆT QUA TỪNG ĐƠN HÀNG
                        while ($row = $stmt->fetch()) {
                            $order_id = $row['id'];
                            ?>
                            <tr>
                                <td><span class="badge bg-secondary">#<?php echo $row['id']; ?></span></td>
                                <td class="fw-bold">
                                    <?php echo $row['fullname']; ?>
                                </td>
                                <td class="text-muted"><?php echo $row['created_at']; ?></td>
                                <td class="text-accent fw-bold"><?php echo number_format($row['total_money']); ?> ₫</td>
                                <td>
                                    <div style="max-height: 150px; overflow-y: auto;">
                                        <ul class="mb-0 list-unstyled small">
                                            <?php
                                            // Thực thi câu lệnh lấy chi tiết
                                            $stmt_detail->execute(['oid' => $order_id]);

                                            // Duyệt qua các sản phẩm
                                            while ($item = $stmt_detail->fetch()) {
                                                echo "<li class='mb-2 border-bottom border-secondary pb-1'>
                                                <strong class='text-light'>{$item['name']}</strong> <br>
                                                <span class='text-muted'>Size: {$item['size']} | Màu: {$item['color']} | x{$item['quantity']}</span>
                                            </li>";
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        } // Kết thúc vòng lặp while
                    } catch (PDOException $e) {
                        echo "<tr><td colspan='5' class='text-danger'>Lỗi: " . $e->getMessage() . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>