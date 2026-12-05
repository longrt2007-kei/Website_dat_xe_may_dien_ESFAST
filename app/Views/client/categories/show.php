<?php use App\Helpers\ProductImageHelper; ?>
<?php
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-container">
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> /
        <a href="<?= BASE_URL ?>/category">Danh mục</a> /
        <span><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></span>
    </nav>

    <div class="card" style="padding:24px;margin-bottom:22px;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap">
        <div>
            <span class="status-badge badge-blue">Phân khúc xe điện</span>
            <h1 style="margin:8px 0 6px;font-size:28px"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="muted" style="margin:0"><?= htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <form method="get" style="display:flex;gap:8px;align-items:center">
            <select name="sort" style="padding:9px 12px;border:1px solid #cbd5e1;border-radius:10px;font:inherit">
                <option value="newest" <?= $currentSort === 'newest' ? 'selected' : '' ?>>Nổi bật nhất</option>
                <option value="price_asc" <?= $currentSort === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                <option value="price_desc" <?= $currentSort === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                <option value="popular" <?= $currentSort === 'popular' ? 'selected' : '' ?>>Xem nhiều nhất</option>
            </select>
            <button class="btn btn-primary btn-sm" type="submit">Sắp xếp</button>
        </form>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px">
        <a class="btn btn-sm btn-outline" href="<?= BASE_URL ?>/category">Tất cả danh mục</a>
        <?php foreach ($categories as $c): ?>
            <a class="btn btn-sm <?= (int)$c['id'] === (int)$category['id'] ? 'btn-primary' : 'btn-outline' ?>"
               href="<?= BASE_URL ?>/category/<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
    </div>

    <div class="grid products-grid">
        <?php if (empty($products)): ?>
            <div class="card" style="padding:36px;grid-column:1/-1;text-align:center">
                <p class="muted">Hiện chưa có mẫu xe nào trong danh mục này.</p>
                <a class="btn btn-primary" href="<?= BASE_URL ?>/products">Xem tất cả xe</a>
            </div>
        <?php endif; ?>
        <?php foreach ($products as $p): $price = (float)($p['sale_price'] ?: $p['price']); ?>
        <div class="card product-card">
            <a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='<?= ProductImageHelper::localUrl($p['name'] ?? '') ?>';" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <div class="product-body">
                <div class="muted" style="font-size:11.5px"><?= htmlspecialchars($p['brand_name'] ?? 'ESFAST', ENT_QUOTES, 'UTF-8') ?></div>
                <h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                <div class="price"><?= FormatHelper::formatMoney($price) ?></div>
                <div style="display:flex;gap:8px;margin-top:auto;padding-top:14px">
                    <a class="btn btn-primary btn-sm" style="flex:1" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Chi tiết</a>
                    <form action="<?= BASE_URL ?>/cart/add" method="post">
                        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                        <button class="btn btn-secondary btn-sm" type="submit">+ Giỏ</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
