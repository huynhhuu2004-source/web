<?php
require 'config.php';
$error = '';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // 1. Kiểm tra email tồn tại (Dùng PDO)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);

    // rowCount() thay cho mysqli_num_rows()
    if ($stmt->rowCount() > 0) {
        $error = "Email này đã được sử dụng!";
    } else {
        $pass_hash = password_hash($pass, PASSWORD_DEFAULT);

        // 2. Thêm mới (Dùng tham số :name, :email...)
        $sql = "INSERT INTO users (fullname, email, password, oauth_provider) 
                VALUES (:name, :email, :pass, 'local')";
        $stmt = $conn->prepare($sql);

        if ($stmt->execute(['name' => $name, 'email' => $email, 'pass' => $pass_hash])) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Lỗi đăng ký!";
        }
    }
}
?>
<!-- HTML Form dùng Bootstrap -->
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - SneakerStore</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <link href="css/login.css" rel="stylesheet">
</head>

<body>
    <!-- Navbar (Minimal) -->
    <nav class="navbar-custom">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="brand-logo" href="index.php">
                <i class="fas fa-running"></i> SneakerStore
            </a>
            <a href="index.php" class="text-secondary"><i class="fas fa-arrow-left"></i> Về trang chủ</a>
        </div>
    </nav>

    <div class="login-container">
        <div class="login-card">
            <h3 class="login-title">Đăng Ký Tài Khoản</h3>

            <?php if ($error): ?>
                <div class="alert-custom">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group-custom">
                    <label class="form-label-login">Họ tên</label>
                    <input type="text" name="name" class="form-control-login" placeholder="Nhập họ tên của bạn"
                        required>
                </div>
                <div class="input-group-custom">
                    <label class="form-label-login">Email</label>
                    <input type="email" name="email" class="form-control-login" placeholder="bạn@domain.com" required>
                </div>
                <div class="input-group-custom">
                    <label class="form-label-login">Mật khẩu</label>
                    <input type="password" name="password" class="form-control-login" placeholder="••••••••" required>
                </div>

                <button type="submit" name="register" class="btn-login-submit">
                    ĐĂNG KÝ
                </button>
            </form>

            <div class="login-footer">
                Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>