<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="content-card">
    <div class="content-header">
        <h2>Chào mừng bạn đến với LibSmart!</h2>
    </div>
    <p style="font-size: 1.1rem; color: #555; margin-bottom: 25px;">Khám phá kho sách phong phú, quản lý mượn trả và trải nghiệm các tiện ích thông minh dành cho bạn.</p>
    
    <div style="background: var(--secondary-color); border-radius: 10px; padding: 25px; margin-bottom: 24px;">
        <h3 style="color: var(--primary-color); font-size: 1.4rem; margin-bottom: 15px;">Các chức năng chính:</h3>
        <ul style="font-size: 1.1rem; color: #444; line-height: 1.8; list-style: none;">
            <li><i data-feather="home" style="vertical-align: middle; margin-right: 8px;"></i><strong>Trang chủ:</strong> Tìm kiếm và khám phá sách mới.</li>
            <li><i data-feather="shopping-cart" style="vertical-align: middle; margin-right: 8px;"></i><strong>Giỏ sách:</strong> Quản lý các cuốn sách bạn muốn mượn.</li>
            <li><i data-feather="archive" style="vertical-align: middle; margin-right: 8px;"></i><strong>Phiếu mượn:</strong> Theo dõi lịch sử và trạng thái mượn sách.</li>
            <li><i data-feather="message-circle" style="vertical-align: middle; margin-right: 8px;"></i><strong>Chatbot AI:</strong> Hỏi đáp và tra cứu thông tin nhanh chóng.</li>
        </ul>
    </div>

    <div style="margin-top: 25px; text-align: center;">
        <a href="index.php?action=books" class="btn btn-primary" style="font-size: 1.1rem; padding: 12px 32px;">Khám phá danh sách sách</a>
    </div>
</div>

<script>
    feather.replace();
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>