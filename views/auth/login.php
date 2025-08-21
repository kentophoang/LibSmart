<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - LibSmart</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="logo">LibSmart</div>
            <h3 style="margin-bottom: 20px; font-weight: 500; color: var(--text-light-color);">Đăng nhập vào tài khoản của bạn</h3>

            <?php if (!empty($error)): ?>
                <p style="color: var(--error-color); margin-bottom: 15px;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form action="../public/index.php?action=login" method="post">
                <div class="form-group">
                    <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                </div>
                <button type="submit" class="btn btn-primary">Đăng nhập</button>
            </form>

            <p style="margin-top: 20px;">
                <a href="../public/index.php?action=forgot_password">Quên mật khẩu?</a>
            </p>
            <p style="margin-top: 10px;">
                Chưa có tài khoản? <a href="../public/index.php?action=register">Đăng ký ngay</a>
            </p>
        </div>
    </div>
</body>
</html>