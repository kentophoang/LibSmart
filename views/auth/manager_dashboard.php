<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="content-card">
    <div class="content-header">
        <h2>Chào mừng, Quản lý!</h2>
    </div>
    <p style="font-size: 1.1rem; color: #555; margin-bottom: 25px;">Đây là trang tổng quan dành cho quản lý. Bạn có thể sử dụng các chức năng ở thanh bên trái để quản lý hệ thống.</p>
    
    <div style="background: var(--secondary-color); border-radius: 10px; padding: 25px; margin-bottom: 24px;">
        <h3 style="color: var(--primary-color); font-size: 1.4rem; margin-bottom: 15px;">Các chức năng chính:</h3>
        <ul style="font-size: 1.1rem; color: #444; line-height: 1.8; list-style: none;">
            <li><i data-feather="book" style="vertical-align: middle; margin-right: 8px;"></i><strong>Quản lý sách:</strong> Thêm, sửa, xóa và tìm kiếm sách.</li>
            <li><i data-feather="grid" style="vertical-align: middle; margin-right: 8px;"></i><strong>Quản lý danh mục:</strong> Tổ chức sách theo các danh mục.</li>
            <li><i data-feather="archive" style="vertical-align: middle; margin-right: 8px;"></i><strong>Quản lý mượn trả:</strong> Duyệt và quản lý các yêu cầu mượn/trả.</li>
            <li><i data-feather="users" style="vertical-align: middle; margin-right: 8px;"></i><strong>Quản lý người dùng:</strong> Xem thông tin và quản lý tài khoản.</li>
        </ul>
    </div>
    
    <div style="margin-top: 25px; text-align: center;">
        <a href="index.php?action=books" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 32px;">Đi đến Quản lý sách</a>
    </div>
</div>

<script>
    feather.replace();
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>