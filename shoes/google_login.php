<?php
// Bật hiển thị lỗi PHP
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'config.php';

// --- CẤU HÌNH ---
$client_id = '93201631700-g9p4jljagfs70fictr6ofkibc253qarv.apps.googleusercontent.com';
$client_secret = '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';

// 2. QUAN TRỌNG: Đường dẫn này phải khớp Y HỆT trên Google Console và thanh địa chỉ
// Theo ảnh bạn gửi, thư mục là 'shoes', nên link phải là:
$redirect_uri = 'http://localhost/shoes/google_login.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // --- BƯỚC 1: LẤY ACCESS TOKEN ---
    $url = 'https://oauth2.googleapis.com/token';
    $data = [
        'code' => $code,
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // --- FIX LỖI SSL TRÊN LOCALHOST ---
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Tắt kiểm tra chứng chỉ SSL
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);

    // Kiểm tra lỗi kết nối cURL
    if ($response === false) {
        die('Lỗi cURL (Không kết nối được Google): ' . curl_error($ch));
    }

    curl_close($ch);
    $token_data = json_decode($response, true);

    // Kiểm tra xem Google có báo lỗi không
    if (isset($token_data['error'])) {
        echo "<h3 style='color:red'>Google trả về lỗi:</h3>";
        echo "Error: " . $token_data['error'] . "<br>";
        echo "Description: " . $token_data['error_description'] . "<br>";
        echo "<hr>Kiểm tra lại Client Secret và Redirect URI trong code xem đã đúng chưa.";
        die();
    }

    if (isset($token_data['access_token'])) {
        // --- BƯỚC 2: LẤY THÔNG TIN USER ---
        $access_token = $token_data['access_token'];
        $url_info = "https://www.googleapis.com/oauth2/v2/userinfo?access_token={$access_token}";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url_info);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Cũng tắt SSL ở bước này luôn
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $info_response = curl_exec($ch);
        curl_close($ch);
        $user_info = json_decode($info_response, true);

        // --- BƯỚC 3: LƯU VÀO DATABASE (PDO) ---
        $g_email = $user_info['email'];
        $g_name = $user_info['name'];
        $g_id = $user_info['id'];

        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $g_email]);
            $existing_user = $stmt->fetch();

            if ($existing_user) {
                $_SESSION['user'] = $existing_user;
            } else {
                $sql = "INSERT INTO users (fullname, email, oauth_provider, oauth_uid, role) 
                        VALUES (:name, :email, 'google', :uid, 0)";
                $stmt_insert = $conn->prepare($sql);
                $stmt_insert->execute([
                    'name' => $g_name,
                    'email' => $g_email,
                    'uid' => $g_id
                ]);

                $new_id = $conn->lastInsertId();
                $_SESSION['user'] = [
                    'id' => $new_id,
                    'fullname' => $g_name,
                    'email' => $g_email,
                    'role' => 0,
                    'oauth_provider' => 'google'
                ];
            }

            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            die("Lỗi Database: " . $e->getMessage());
        }
    } else {
        echo "Không tìm thấy Access Token trong phản hồi của Google.";
        echo "<pre>";
        print_r($token_data);
        echo "</pre>";
    }
} else {
    echo "Không nhận được mã Code từ Google.";
}
