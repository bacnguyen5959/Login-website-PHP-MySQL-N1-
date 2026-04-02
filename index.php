<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-wrap">

    <!-- LEFT PANEL -->
    <aside class="left-panel">
        <div>
            <div class="brand-mark"><div class="brand-mark-inner"></div></div>
            <span class="brand-name">AuthSystem</span>
            <h1>Xác<br>thực<br><em>danh tính.</em></h1>
            <p class="left-description">
                Quản lý tài khoản của bạn.<br>
                Mật khẩu được bảo vệ bằng bcrypt hash.
            </p>
        </div>
        <div class="side-meta">
            v1.0.0<br>
            PHP · MySQL<br>
            bcrypt / PDO
        </div>
    </aside>

    <!-- RIGHT PANEL -->
    <main class="right-panel">

        <!-- TABS -->
        <div class="tab-switch">
            <button class="tab-btn active" id="tab-login" onclick="switchTab('login')">Đăng nhập</button>
            <div class="tab-divider"></div>
            <button class="tab-btn inactive" id="tab-register" onclick="switchTab('register')">Tạo tài khoản mới</button>
        </div>

        <!-- ── LOGIN FORM (POST truyền thống) ── -->
        <div class="form-panel active" id="form-login">

            <?php if (!empty($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="field">
                    <label for="l-username">Tên đăng nhập</label>
                    <input
                        type="text"
                        id="l-username"
                        name="username"
                        placeholder="nhập username"
                        autocomplete="username"
                        required
                    >
                </div>
                <div class="field">
                    <label for="l-password">Mật khẩu</label>
                    <input
                        type="password"
                        id="l-password"
                        name="password"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                </div>
                <button type="submit" class="submit-btn">Đăng nhập</button>
            </form>
        </div>

        <!-- ── REGISTER FORM (POST truyền thống) ── -->
        <div class="form-panel" id="form-register">

            <?php if (!empty($_GET['reg_error'])): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($_GET['reg_error']) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($_GET['reg_success'])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_GET['reg_success']) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="field">
                    <label for="r-username">Tên đăng nhập</label>
                    <input
                        type="text"
                        id="r-username"
                        name="username"
                        placeholder="tối thiểu 3 ký tự"
                        autocomplete="username"
                        required
                    >
                </div>
                <div class="field">
                    <label for="r-password">Mật khẩu</label>
                    <input
                        type="password"
                        id="r-password"
                        name="password"
                        placeholder="tối thiểu 6 ký tự"
                        autocomplete="new-password"
                        required
                    >
                </div>
                <div class="field">
                    <label for="r-confirm">Xác nhận mật khẩu</label>
                    <input
                        type="password"
                        id="r-confirm"
                        name="confirm_password"
                        placeholder="nhập lại mật khẩu"
                        autocomplete="new-password"
                        required
                    >
                </div>
                <button type="submit" class="submit-btn">Tạo tài khoản</button>
            </form>
        </div>

    </main>
</div>

<script>
// Tự động mở tab đúng nếu có thông báo lỗi/thành công từ register
function switchTab(tab) {
    const isLogin = tab === 'login';
    document.getElementById('tab-login').className    = 'tab-btn ' + (isLogin  ? 'active' : 'inactive');
    document.getElementById('tab-register').className = 'tab-btn ' + (!isLogin ? 'active' : 'inactive');
    document.getElementById('form-login').classList.toggle('active', isLogin);
    document.getElementById('form-register').classList.toggle('active', !isLogin);
}

// Nếu URL có tham số liên quan đến register → mở tab register
const params = new URLSearchParams(window.location.search);
if (params.has('reg_error') || params.has('reg_success')) {
    switchTab('register');
}
</script>

</body>
</html>