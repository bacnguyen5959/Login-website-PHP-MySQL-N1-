<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm  = trim($_POST['confirm_password'] ?? '');

// Kiểm tra rỗng
if (empty($username) || empty($password) || empty($confirm)) {
    header('Location: index.php?reg_error=' . urlencode('Vui lòng điền đầy đủ thông tin.'));
    exit;
}

// Kiểm tra độ dài
if (strlen($username) < 3 || strlen($username) > 50) {
    header('Location: index.php?reg_error=' . urlencode('Tên đăng nhập phải từ 3–50 ký tự.'));
    exit;
}

if (strlen($password) < 6) {
    header('Location: index.php?reg_error=' . urlencode('Mật khẩu phải ít nhất 6 ký tự.'));
    exit;
}

// Kiểm tra mật khẩu khớp
if ($password !== $confirm) {
    header('Location: index.php?reg_error=' . urlencode('Mật khẩu xác nhận không khớp.'));
    exit;
}

// Kiểm tra username đã tồn tại
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    header('Location: index.php?reg_error=' . urlencode('Tên đăng nhập đã tồn tại.'));
    exit;
}

// Hash mật khẩu và lưu vào database
$hashed = password_hash($password, PASSWORD_BCRYPT);
$stmt   = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->execute([$username, $hashed]);

// Thành công → quay về trang login với thông báo
header('Location: index.php?success=' . urlencode('Tạo tài khoản thành công! Hãy đăng nhập.'));
exit;
?>