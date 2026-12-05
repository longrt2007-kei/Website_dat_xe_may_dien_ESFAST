<?php
$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">CATEGORIES</span>
        <h1>Quản lý danh mục phân khúc xe</h1>
        <p>Phân loại các dòng xe điện ESFAST giúp khách hàng tìm kiếm nhanh trên Showroom.</p>
    </div>
    <span class="admin-head-chip"><?= count($categories) ?> phân khúc</span>
</div>

<div class="admin-split-layout">
    <section class="admin-card">
        <div class="admin-card-head">
            <div>
                <h3>Thêm danh mục mới</h3>
                <p>Tạo phân khúc sản phẩm hiển thị ở trang chủ.</p>
            </div>
        </div>
        <form action="<?= BASE_URL ?>/admin/categories/store" method="post">
            <div class="field"><label>Tên danh mục *</label><input required name="name" placeholder="VD: Xe Máy Điện Thể Thao"></div>
            <div class="field" style="margin-top:12px"><label>Mô tả ngắn</label><textarea name="description" placeholder="Mô tả đặc trưng phân khúc xe..."></textarea></div>
            <div class="field" style="margin-top:12px"><label>Mã Icon</label><input name="icon" value="fa-bolt"></div>
            <button class="btn btn-primary" style="margin-top:14px;width:100%" type="submit">+ Thêm danh mục</button>
        </form>
    </section>

    <section class="admin-card admin-table-card">
        <div class="admin-table-title">
            <div>
                <h3>Danh sách phân khúc hiện có</h3>
                <p>Slug tự động sinh theo chuẩn URL tiếng Việt không dấu.</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table admin-modern-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Danh mục</th>
                        <th>Slug</th>
                        <th>Mô tả</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $c): ?>
                    <tr>
                        <td>#<?= (int)$c['id'] ?></td>
                        <td><strong><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td><span class="status-pill muted"><?= htmlspecialchars($c['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= htmlspecialchars($c['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/categories/delete/<?= (int)$c['id'] ?>" method="post" style="display:inline">
                                <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
