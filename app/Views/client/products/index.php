<?php use App\Helpers\ProductImageHelper; ?>
<?php
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <span>Showroom sản phẩm</span></nav>
    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Showroom xe ESFAST (<?= (int)$totalItems ?> mẫu xe)</h2>
            <p class="muted">Tìm kiếm, lọc theo phân khúc, thương hiệu, tầm giá và đặt cọc trực tuyến.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/compare">⇄ So sánh xe</a>
    </div>

    <form class="card" style="padding:18px;margin-bottom:22px" method="get" action="<?= BASE_URL ?>/products">
        <div class="es-filter-5col">
            <div class="field">
                <label>Từ khóa</label>
                <input name="q" value="<?= htmlspecialchars($keyword ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Tên xe, SKU...">
            </div>
            <div class="field">
                <label>Danh mục</label>
                <select name="category">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (($selectedCat ?? null) == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Thương hiệu</label>
                <select name="brand">
                    <option value="">Tất cả</option>
                    <?php foreach ($brands as $b): ?>
                        <option value="<?= (int)$b['id'] ?>" <?= (($selectedBrand ?? null) == $b['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label>Giá từ / đến (₫)</label>
                <div style="display:flex;gap:6px">
                    <input type="number" name="min_price" placeholder="Từ" value="<?= htmlspecialchars($_GET['min_price'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="number" name="max_price" placeholder="Đến" value="<?= htmlspecialchars($_GET['max_price'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>
            <div class="field">
                <label>Sắp xếp</label>
                <select name="sort">
                    <option value="newest" <?= $currentSort === 'newest' ? 'selected' : '' ?>>Nổi bật / Mới nhất</option>
                    <option value="price_asc" <?= $currentSort === 'price_asc' ? 'selected' : '' ?>>Giá thấp → cao</option>
                    <option value="price_desc" <?= $currentSort === 'price_desc' ? 'selected' : '' ?>>Giá cao → thấp</option>
                    <option value="popular" <?= $currentSort === 'popular' ? 'selected' : '' ?>>Xem nhiều nhất</option>
                    <option value="bestseller" <?= $currentSort === 'bestseller' ? 'selected' : '' ?>>Bán chạy nhất</option>
                </select>
            </div>
        </div>
        <div style="margin-top:14px;display:flex;gap:8px">
            <button class="btn btn-primary btn-sm" type="submit">Áp dụng bộ lọc</button>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/products">Đặt lại</a>
        </div>
    </form>

    <div class="grid products-grid">
        <?php if (empty($products)): ?>
            <div class="card" style="padding:36px;grid-column:1/-1;text-align:center">
                <h3>Không tìm thấy mẫu xe phù hợp</h3>
                <p class="muted">Thử thay đổi bộ lọc hoặc xem toàn bộ showroom ESFAST.</p>
                <a class="btn btn-primary" href="<?= BASE_URL ?>/products">Xem tất cả xe</a>
            </div>
        <?php endif; ?>
        <?php foreach ($products as $p): $price = (float)($p['sale_price'] ?: $p['price']); ?>
        <div class="card product-card">
            <a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='<?= ProductImageHelper::localUrl($p['name'] ?? '') ?>';" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <div class="product-body">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:6px">
                    <span class="muted" style="font-size:11.5px"><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="status-badge <?= (int)$p['stock_quantity'] > 0 ? 'badge-green' : 'badge-red' ?>">
                        <?= (int)$p['stock_quantity'] > 0 ? 'Còn ' . (int)$p['stock_quantity'] . ' xe' : 'Hết hàng' ?>
                    </span>
                </div>
                <h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                <div>
                    <span class="price"><?= FormatHelper::formatMoney($price) ?></span>
                    <?php if (!empty($p['sale_price']) && (float)$p['sale_price'] < (float)$p['price']): ?>
                        <span class="old-price"><?= FormatHelper::formatMoney($p['price']) ?></span>
                    <?php endif; ?>
                </div>
                <div style="display:flex;gap:8px;margin-top:auto;padding-top:14px">
                    <a class="btn btn-primary btn-sm" style="flex:1" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Chi tiết</a>
                    <form action="<?= BASE_URL ?>/cart/add" method="post">
                        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                        <button class="btn btn-secondary btn-sm" type="submit">+ Giỏ hàng</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++):
            $qs = http_build_query(array_merge($_GET, ['page' => $i]));
        ?>
            <a class="<?= $i === $page ? 'active' : '' ?>" href="<?= BASE_URL ?>/products?<?= htmlspecialchars($qs, ENT_QUOTES, 'UTF-8') ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
