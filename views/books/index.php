<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="content-card">
    <div class="content-header">
        <h2>Danh sách Sách</h2>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'manager'): ?>
            <a href="index.php?action=book_create" class="btn btn-primary"><i data-feather="plus"></i> Thêm sách mới</a>
        <?php endif; ?>
    </div>

    <form method="get" action="index.php" class="filter-form" style="margin-bottom: 20px; display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
        <input type="hidden" name="action" value="books">
        <input type="text" name="search" class="form-control" placeholder="Tìm theo tên sách hoặc tác giả..." value="<?php echo htmlspecialchars($search ?? ''); ?>" style="width: 300px;">
        <select name="category_id" class="form-control" style="width: 200px;">
            <option value="">Tất cả danh mục</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['id']; ?>" <?php echo (isset($category_id) && $category_id == $category['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="sort" class="form-control" style="width: 180px;">
            <option value="">Sắp xếp theo...</option>
            <option value="title_asc" <?php echo (isset($sort) && $sort == 'title_asc') ? 'selected' : ''; ?>>Tên sách A-Z</option>
            <option value="title_desc" <?php echo (isset($sort) && $sort == 'title_desc') ? 'selected' : ''; ?>>Tên sách Z-A</option>
            <option value="year_desc" <?php echo (isset($sort) && $sort == 'year_desc') ? 'selected' : ''; ?>>Năm mới nhất</option>
            <option value="year_asc" <?php echo (isset($sort) && $sort == 'year_asc') ? 'selected' : ''; ?>>Năm cũ nhất</option>
        </select>
        <button type="submit" class="btn btn-primary">Lọc</button>
    </form>

    <table class="data-table">
        <thead>
            <tr>
                <th>Ảnh bìa</th>
                <th>Tên sách</th>
                <th>Tác giả</th>
                <th>Danh mục</th>
                <th>Số lượng</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($books)): ?>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td>
                            <?php if ($book['image']): ?>
                                <img src="../public/uploads/<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" width="50" style="border-radius: 4px;">
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td><?php echo htmlspecialchars($book['category_name'] ?? 'N/A'); ?></td>
                        <td>
                            <?php if ($book['quantity'] <= 0): ?>
                                <span style="color: var(--error-color); font-weight: bold;">Hết sách</span>
                            <?php else: ?>
                                <span style="color: var(--success-color);">Còn <?php echo htmlspecialchars($book['quantity']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="action-buttons">
                            <a href="index.php?action=book_detail&id=<?php echo $book['id']; ?>" class="btn">Xem</a>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'manager'): ?>
                                <a href="index.php?action=book_edit&id=<?php echo $book['id']; ?>" class="btn">Sửa</a>
                                <a href="index.php?action=book_delete&id=<?php echo $book['id']; ?>" class="btn" style="color: var(--error-color);" onclick="return confirm('Bạn có chắc chắn muốn xóa sách này?');">Xóa</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Không tìm thấy sách nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="pagination" style="margin-top: 20px; text-align: center;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="index.php?action=books&page=<?php echo $i; ?>" class="btn <?php echo ($i == $page) ? 'btn-primary' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>
</div>

<script>
    feather.replace();
</script>