<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="content-card">
    <?php if ($book): ?>
        <div class="product-detail-container">

            <div class="product-gallery">
                <div class="main-image">
                    <img id="mainBookImage" src="../public/uploads/<?php echo htmlspecialchars($book['image'] ?? 'default.png'); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                </div>
                
                <?php
                // Không hiển thị thumbnail nếu chỉ có 1 ảnh
                // Có thể bỏ phần này nếu database chỉ lưu 1 ảnh
                ?>
            </div>

            <div class="product-info">
                <h1 class="book-title-fahasa"><?php echo htmlspecialchars($book['title']); ?></h1>
                
                <div class="book-meta-fahasa">
                    <span>Tác giả: <a href="#"><?php echo htmlspecialchars($book['author']); ?></a></span>
                    <span>Năm XB: <a href="#"><?php echo htmlspecialchars($book['published_year']); ?></a></span>
                </div>
                
                <div class="book-status-panel">
                    <div class="status-item">
                        <span class="status-label">Tình trạng:</span>
                        <?php if ($book['quantity'] > 0): ?>
                            <span class="status-value available">Còn sách</span>
                        <?php else: ?>
                            <span class="status-value unavailable">Hết sách</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="product-actions">
                    <?php if ($book['quantity'] > 0): ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="index.php?action=add_to_cart&book_id=<?php echo $book['id']; ?>" class="btn btn-add-to-cart">
                                <i data-feather="plus-circle" style="vertical-align: middle; margin-right: 8px;"></i>
                                <span>Thêm vào giỏ mượn</span>
                            </a>
                        <?php else: ?>
                            <a href="index.php?action=login" class="btn btn-add-to-cart">
                                <i data-feather="log-in" style="vertical-align: middle; margin-right: 8px;"></i>
                                <span>Đăng nhập để mượn</span>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="book-full-description">
                <div class="description-header">
                    Thông tin chi tiết
                </div>
                <div class="description-content">
                    <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                </div>
            </div>

        </div>
    <?php else: ?>
        <h2>Không tìm thấy thông tin sách.</h2>
        <a href="index.php?action=home" class="btn btn-secondary">Quay về trang chủ</a>
    <?php endif; ?>
</div>

<script>
    feather.replace();

    function changeMainImage(thumbnailElement) {
        // Lấy ảnh chính
        const mainImage = document.getElementById('mainBookImage');
        // Thay đổi nguồn ảnh chính thành nguồn của thumbnail được nhấp
        mainImage.src = thumbnailElement.src;

        // Xóa lớp 'active' khỏi tất cả các thumbnail
        document.querySelectorAll('.thumbnail').forEach(thumb => {
            thumb.classList.remove('active');
        });

        // Thêm lớp 'active' cho thumbnail vừa được nhấp
        thumbnailElement.classList.add('active');
    }
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>