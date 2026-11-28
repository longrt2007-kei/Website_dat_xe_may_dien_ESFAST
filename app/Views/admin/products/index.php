<?php
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">FLEET INVENTORY</span>
        <h1>Quản lý xe máy điện</h1>
        <p>Danh sách mẫu xe, giá niêm yết, tồn kho và trạng thái hiển thị tại Showroom.</p>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <span class="admin-head-chip"><?= count($products) ?> mẫu xe</span>
        <a class="btn btn-primary" href="<?= BASE_URL ?>/admin/products/create">+ Thêm mẫu xe mới</a>
    </div>
</div>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Danh mục xe đang kinh doanh</h3>
            <p>Hình ảnh sản phẩm tự động đồng bộ từ thư viện ảnh thực tế và dự phòng nội bộ.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/admin/variants">Quản lý biến thể màu →</a>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Mẫu xe</th>
                    <th>SKU</th>
                    <th>Danh mục</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="7" class="empty-state">Chưa có mẫu xe nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($products as $p):
                    $finalPrice = (float)($p['sale_price'] ?: $p['price']);
                    $imgUrl = ProductImageHelper::url($p['name'], $p['image'] ?? null);
                    $localUrl = ProductImageHelper::localUrl($p['name']);
                ?>
                <tr>
                    <td>
                        <div class="admin-product-cell">
                            <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>"
                                 onerror="this.onerror=null;this.src='<?= htmlspecialchars($localUrl, ENT_QUOTES, 'UTF-8') ?>';">
                            <div>
                                <strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <small><?= htmlspecialchars($p['brand_name'] ?? 'ESFAST', ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                        </div>
                    </td>
                    <td><span class="status-pill muted"><?= htmlspecialchars($p['sku'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= htmlspecialchars($p['category_name'] ?? 'Xe điện', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <strong><?= FormatHelper::formatMoney($finalPrice) ?></strong>
                        <?php if (!empty($p['sale_price']) && (float)$p['sale_price'] < (float)$p['price']): ?>
                            <br><small class="muted" style="text-decoration:line-through"><?= FormatHelper::formatMoney($p['price']) ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status-pill <?= (int)$p['stock_quantity'] > 5 ? 'success' : 'warning' ?>">
                            <?= (int)$p['stock_quantity'] ?> xe
                        </span>
                    </td>
                    <td>
                        <span class="status-pill <?= !empty($p['is_active']) ? 'success' : 'muted' ?>">
                            <?= !empty($p['is_active']) ? 'Đang bán' : 'Đang ẩn' ?>
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/admin/products/edit/<?= (int)$p['id'] ?>">Sửa</a>
                            <form action="<?= BASE_URL ?>/admin/products/delete/<?= (int)$p['id'] ?>" method="post" style="display:inline">
                                <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
