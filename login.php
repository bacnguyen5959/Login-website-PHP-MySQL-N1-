<?php
session_start();
require_once 'db.php';

// Chỉ xử lý POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Kiểm tra rỗng
if (empty($username) || empty($password)) {
    header('Location: index.php?error=' . urlencode('Vui lòng nhập đầy đủ thông tin.'));
    exit;
}

// Truy vấn database
$stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

// Kiểm tra mật khẩu
if ($user && password_verify($password, $user['password'])) {
    // ── ĐĂNG NHẬP THÀNH CÔNG ──
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];

    // Chuyển hướng sang trang chào mừng
    header('Location: welcome.php');
    exit;
} else {
    // ── ĐĂNG NHẬP THẤT BẠI ──
    header('Location: index.php?error=' . urlencode('Đăng nhập thất bại!'));
    exit;
}
?>