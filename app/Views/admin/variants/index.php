<?php
use App\Helpers\FormatHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">VEHICLE VARIANTS</span>
        <h1>Quản lý biến thể &amp; Màu sắc xe</h1>
        <p>Thiết lập màu sơn, phiên bản, giá bán riêng và tồn kho cho từng mẫu xe ESFAST.</p>
    </div>
    <span class="admin-head-chip"><?= count($variants) ?> biến thể</span>
</div>

<div class="admin-split-layout">
    <section class="admin-card">
        <div class="admin-card-head">
            <div>
                <h3>Thêm biến thể mới</h3>
                <p>Gắn phiên bản &amp; mã màu cho mẫu xe đang kinh doanh.</p>
            </div>
        </div>
        <form action="<?= BASE_URL ?>/admin/variants/store" method="post">
            <div class="field">
                <label>Mẫu xe *</label>
                <select name="product_id" required>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field" style="margin-top:10px">
                <label>SKU biến thể *</label>
                <input required name="sku" placeholder="VD: THEON-S-BLUE">
            </div>
            <div class="form-grid" style="margin-top:10px">
                <div class="field"><label>Tên màu *</label><input required name="color_name" placeholder="Xanh Titan"></div>
                <div class="field"><label>Mã màu (Hex)</label><input type="color" name="color_code" value="#0052cc" style="height:42px;padding:4px"></div>
            </div>
            <div class="field" style="margin-top:10px"><label>Phiên bản</label><input name="version_name" value="Tiêu chuẩn"></div>
            <div class="form-grid" style="margin-top:10px">
                <div class="field"><label>Giá bán (₫) *</label><input required type="number" name="price" min="0" placeholder="55000000"></div>
                <div class="field"><label>Tồn kho</label><input type="number" name="stock" min="0" value="10"></div>
            </div>
            <button class="btn btn-primary" style="margin-top:14px;width:100%" type="submit">+ Thêm biến thể</button>
        </form>
    </section>

    <section class="admin-card admin-table-card">
        <div class="admin-table-title">
            <div>
                <h3>Danh sách biến thể</h3>
                <p>Hiển thị SKU, màu sắc, phiên bản và số lượng tồn kho.</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table admin-modern-table">
                <thead>
                    <tr>
                        <th>Mẫu xe</th>
                        <th>SKU</th>
                        <th>Màu &amp; Phiên bản</th>
                        <th>Giá bán</th>
                        <th>Kho</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($variants)): ?>
                        <tr><td colspan="6" class="empty-state">Chưa có biến thể nào.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($variants as $v): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($v['product_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td><span class="status-pill muted"><?= htmlspecialchars($v['sku'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:7px">
                                <span style="width:14px;height:14px;border-radius:50%;border:1px solid rgba(0,0,0,.2);background:<?= htmlspecialchars($v['color_code'] ?: '#0052cc', ENT_QUOTES, 'UTF-8') ?>"></span>
                                <strong><?= htmlspecialchars($v['color_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                            </span>
                            <br><small class="muted"><?= htmlspecialchars($v['version_name'] ?? 'Tiêu chuẩn', ENT_QUOTES, 'UTF-8') ?></small>
                        </td>
                        <td><strong><?= FormatHelper::formatMoney((float)$v['price']) ?></strong></td>
                        <td><span class="status-pill <?= (int)$v['stock'] > 3 ? 'success' : 'warning' ?>"><?= (int)$v['stock'] ?></span></td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/variants/delete/<?= (int)$v['id'] ?>" method="post" style="display:inline">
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
