<?php

use Dom\Attr;

$host = "localhost";
$user = "root";
$pass = "";
$db   = "shop_giay_db";


try {
    // DƯới đây là cách kết nối PDO
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=uf8", $user, $pass);
    // cấu hình để debug
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //dùng dể lấy dữ liệu mặc định
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    try {
        $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Lỗi kết nối: " . $e->getMessage());
    }
}

if (session_start() === PHP_SESSION_NONE) {
    session_start();
}

// $conn = mysqli_connect($host, $user, $pass, $db);

// if (!$conn) {
// die("Kết nối Database thất bại: " . mysqli_connect_error());
// }

// mysqli_set_charset($conn, 'UTF8');

// // Kiểm tra xem session đã bật chưa, nếu chưa mới bật
// if (session_status() === PHP_SESSION_NONE) {
// session_start();
// }
