<?php
session_start();

// Bảo vệ trang: chưa đăng nhập thì về index
if (empty($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào mừng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="welcome-wrap">
        <div class="status-label">● Phiên hoạt động</div>
        <h1>Đăng nhập<br>thành công!</h1>
        <p class="welcome-sub">Chào mừng bạn trở lại.</p>
        <div class="user-badge">user / <span><?= $username ?></span></div>
        <br>
        <form method="POST" action="logout.php">
            <button type="submit" class="logout-btn">Đăng xuất</button>
        </form>
    </div>

</body>
</html>