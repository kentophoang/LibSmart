<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - LibSmart</title>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box" style="max-width: 450px;">
            <div class="logo">LibSmart</div>
            <h3 style="margin-bottom: 20px; font-weight: 500; color: var(--text-light-color);">Tạo tài khoản mới</h3>
            
            <?php if (!empty($error)): ?>
                <p style="color: var(--error-color); margin-bottom: 15px;"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form action="../public/index.php?action=register" method="post">
                <div class="form-group">
                    <input type="text" id="fullname" name="fullname" class="form-control" placeholder="Họ và tên">
                </div>
                <div class="form-group">
                    <input type="text" id="username" name="username" class="form-control" placeholder="Tên đăng nhập" required>
                </div>
                <div class="form-group">
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                </div>
                <button type="submit" class="btn btn-primary">Đăng ký</button>
            </form>

            <p style="margin-top: 20px;">
                Đã có tài khoản? <a href="../public/index.php?action=login">Đăng nhập</a>
            </p>
        </div>
    </div>
</body>
</html>