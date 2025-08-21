<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibSmart - Thư viện Thông minh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <link rel="stylesheet" href="../public/style.css">
</head>
<body>

    <header class="header">
        <a href="index.php?action=home" class="logo">LibSmart</a>
        <div class="search-bar" style="flex-grow: 1; margin: 0 40px; max-width: 600px;">
            <form method="get" action="index.php" style="width:100%;">
                <input type="hidden" name="action" value="books">
                <input type="text" name="search" placeholder="Tìm kiếm sách, tác giả..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </form>
        </div>
        <div class="header-icons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?action=cart" title="Giỏ sách"><i data-feather="shopping-cart"></i></a>
                <a href="index.php?action=profile" title="Hồ sơ"><i data-feather="user"></i></a>
                <a href="index.php?action=logout" title="Đăng xuất"><i data-feather="log-out"></i></a>
            <?php else: ?>
                <a href="index.php?action=login" class="btn btn-secondary">Đăng nhập</a>
                <a href="index.php?action=register" class="btn btn-primary" style="margin-left: 10px;">Đăng ký</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="main-wrapper">
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'manager'): ?>
                    <li><a href="index.php?action=manager_dashboard"><i data-feather="home"></i>Trang chủ</a></li>
                    <li><a href="index.php?action=books"><i data-feather="book"></i>Quản lý sách</a></li>
                    <li><a href="index.php?action=categories"><i data-feather="grid"></i>Quản lý danh mục</a></li>
                    <li><a href="index.php?action=admin_borrows"><i data-feather="archive"></i>Quản lý mượn trả</a></li>
                    <li><a href="index.php?action=admin_fines"><i data-feather="alert-octagon"></i>Quản lý phiếu phạt</a></li>
                    <li><a href="index.php?action=admin_report"><i data-feather="bar-chart-2"></i>Báo cáo thống kê</a></li>
                    <li><a href="index.php?action=user_manage"><i data-feather="users"></i>Quản lý tài khoản</a></li>
                    <li><a href="index.php?action=chatbot"><i data-feather="message-circle"></i>Chatbot AI</a></li>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'reader'): ?>
                    <li><a href="index.php?action=home"><i data-feather="home"></i>Trang chủ</a></li>
                    <li><a href="index.php?action=books"><i data-feather="book-open"></i>Danh sách sách</a></li>
                    <li><a href="index.php?action=cart"><i data-feather="shopping-cart"></i>Giỏ sách</a></li>
                    <li><a href="index.php?action=my_borrows"><i data-feather="archive"></i>Phiếu mượn của tôi</a></li>
                    <li><a href="index.php?action=my_fines"><i data-feather="alert-octagon"></i>Phiếu phạt của tôi</a></li>
                    <li><a href="index.php?action=chatbot"><i data-feather="message-circle"></i>Chatbot AI</a></li>
                <?php else: ?>
                    <li><a href="index.php?action=about"><i data-feather="info"></i>Giới thiệu LibSmart</a></li>
                    <li><a href="index.php?action=books"><i data-feather="book-open"></i>Tất cả sách</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <main class="main-content">