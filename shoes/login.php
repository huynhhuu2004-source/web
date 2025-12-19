<?php
require 'config.php';

// Cấu hình Google Login 
//https://console.cloud.google.com/
$client_id = '93201631700-g9p4jljagfs70fictr6ofkibc253qarv.apps.googleusercontent.com';
$redirect_uri = 'http://localhost/shoes/google_login.php';
$google_login_url = "https://accounts.google.com/o/oauth2/auth?response_type=code&access_type=online&client_id={$client_id}&redirect_uri={$redirect_uri}&scope=email+profile";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // PDO Select
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email AND oauth_provider = 'local'");
    $stmt->execute(['email' => $email]);

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(); // Lấy dữ liệu
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user'] = $row;
            // 1. Lấy dữ liệu từ bảng cart
            $stmt_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = :uid");
            $stmt_cart->execute(['uid' => $row['id']]);

            // 2. Khởi tạo session cart nếu chưa có
            if (!isset($_SESSION['cart']))
                $_SESSION['cart'] = [];

            // 3. Đổ dữ liệu vào
            while ($item = $stmt_cart->fetch(PDO::FETCH_ASSOC)) {
                $key = $item['product_id'] . "_" . $item['size'] . "_" . $item['color'];
                // Ghi đè hoặc cộng dồn (ở đây mình chọn ghi đè để đồng bộ)
                $_SESSION['cart'][$key] = [
                    'id' => $item['product_id'],
                    'qty' => $item['quantity'],
                    'size' => $item['size'],
                    'color' => $item['color']
                ];
            }
            if ($row['role'] == 1)
                header("Location: admin/index.php");
            else
                header("Location: index.php");
            exit();
        }
    }
    $error = "Sai email hoặc mật khẩu!";
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - SneakerStore</title>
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
            <h3 class="login-title">Đăng Nhập</h3>

            <?php if (isset($error)): ?>
                <div class="alert-custom">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group-custom">
                    <label class="form-label-login">Email</label>
                    <input type="email" name="email" class="form-control-login" placeholder="bạn@domain.com" required>
                </div>
                <div class="input-group-custom">
                    <label class="form-label-login">Mật khẩu</label>
                    <input type="password" name="password" class="form-control-login" placeholder="••••••••" required>
                </div>

                <button type="submit" name="login" class="btn-login-submit">
                    ĐĂNG NHẬP
                </button>
            </form>

            <div class="divider-custom">
                <span class="divider-text">HOẶC</span>
            </div>

            <!-- Nút đăng nhập Google -->
            <a href="<?php echo $google_login_url; ?>" class="btn-google-login">
                <i class="fab fa-google"></i> Tiếp tục với Google
            </a>

            <div class="login-footer">
                Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>