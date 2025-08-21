<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="content-card">
    <div class="content-header">
        <h2>Danh sách Danh mục</h2>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'manager'): ?>
        <a href="index.php?action=category_create" class="btn btn-primary"><i data-feather="plus"></i> Thêm danh mục</a>
        <?php endif; ?>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'manager'): ?>
                <th>Hành động</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                        <td><?php echo htmlspecialchars($category['description']); ?></td>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'manager'): ?>
                        <td class="action-buttons">
                            <a href="index.php?action=category_edit&id=<?php echo $category['id']; ?>" class="btn">Sửa</a>
                            <a href="index.php?action=category_delete&id=<?php echo $category['id']; ?>" class="btn" style="color: var(--error-color);" onclick="return confirm('Bạn có chắc chắn muốn xóa?');">Xóa</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">Không có danh mục nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    feather.replace();
</script>