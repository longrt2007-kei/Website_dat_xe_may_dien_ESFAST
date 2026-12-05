<?php
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <span>Danh mục xe</span></nav>
    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Danh mục xe máy điện ESFAST</h2>
            <p class="muted">Khám phá từng phân khúc xe điện thông minh được thiết kế riêng cho nhu cầu của bạn.</p>
        </div>
        <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/products">Xem tất cả xe</a>
    </div>

    <div class="es-grid-2">
        <?php foreach ($categories as $cat): ?>
        <div class="card" style="padding:26px;display:flex;flex-direction:column;justify-content:space-between;gap:14px">
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                    <span class="status-badge badge-blue">⚡ <?= htmlspecialchars($cat['slug'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="status-badge badge-gray"><?= (int)($cat['product_count'] ?? 0) ?> mẫu xe đang bán</span>
                </div>
                <h3 style="margin:0 0 8px;font-size:21px"><?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="muted" style="margin:0"><?= htmlspecialchars($cat['description'] ?? 'Phân khúc xe điện thông minh ESFAST.', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <div style="display:flex;gap:10px">
                <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/category/<?= (int)$cat['id'] ?>">Xem mẫu xe thuộc danh mục</a>
                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/products?category=<?= (int)$cat['id'] ?>">Lọc nâng cao</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
