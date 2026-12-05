<?php
use App\Helpers\ProductImageHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
$isEdit = isset($product);
$previewImg = $isEdit
    ? ProductImageHelper::url($product['name'] ?? '', $product['image'] ?? null)
    : (ASSETS_URL . '/images/ai_admin_command.jpg');
$fallbackImg = $isEdit
    ? ProductImageHelper::localUrl($product['name'] ?? '')
    : ProductImageHelper::url('ESFAST Theon S');
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">VEHICLE CATALOG</span>
        <h1><?= $isEdit ? 'Cập nhật mẫu xe' : 'Thêm mẫu xe điện mới' ?></h1>
        <p>Thiết lập thông tin thương mại, giá bán và hình ảnh hiển thị trên Showroom.</p>
    </div>
    <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/admin/products">← Quay lại danh sách xe</a>
</div>

<div class="admin-split-layout" style="grid-template-columns:1.25fr 0.75fr">
    <section class="admin-card">
        <div class="admin-card-head">
            <div>
                <h3>Thông tin mẫu xe</h3>
                <p>Nhập đầy đủ các trường bắt buộc trước khi lưu vào hệ thống.</p>
            </div>
        </div>
        <form action="<?= BASE_URL ?>/admin/products/<?= $isEdit ? 'update/' . (int)$product['id'] : 'store' ?>" method="post">
            <div class="form-grid">
                <div class="field">
                    <label>Tên xe *</label>
                    <input required name="name" value="<?= htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="VD: ESFAST Theon S">
                </div>
                <div class="field">
                    <label>Mã SKU</label>
                    <input name="sku" value="<?= htmlspecialchars($product['sku'] ?? '', ENT_QUOTES, 'UTF-8') ?>" <?= $isEdit ? 'readonly style="background:#f8fafc"' : 'placeholder="Tự sinh nếu để trống"' ?>>
                </div>
                <div class="field">
                    <label>Danh mục</label>
                    <select name="category_id">
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" <?= (($product['category_id'] ?? 0) == $c['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Tồn kho</label>
                    <input type="number" name="stock_quantity" min="0" value="<?= htmlspecialchars((string)($product['stock_quantity'] ?? 10), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="field">
                    <label>Giá niêm yết (₫) *</label>
                    <input type="number" name="price" required min="0" value="<?= htmlspecialchars((string)($product['price'] ?? 0), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="field">
                    <label>Giá khuyến mãi (₫)</label>
                    <input type="number" name="sale_price" min="0" value="<?= htmlspecialchars((string)($product['sale_price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Để trống nếu không giảm">
                </div>
            </div>
            <div class="field" style="margin-top:14px">
                <label>Đường dẫn ảnh (URL mạng hoặc nội bộ)</label>
                <input name="image" value="<?= htmlspecialchars($product['image'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="https://... hoặc /images/products/...">
            </div>
            <div class="field" style="margin-top:14px">
                <label>Mô tả ngắn</label>
                <textarea name="description" placeholder="Đặc điểm nổi bật về động cơ, pin LFP, công nghệ..."><?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div style="margin-top:18px;display:flex;gap:10px">
                <button class="btn btn-primary" type="submit">💾 Lưu mẫu xe</button>
                <a class="btn btn-outline" href="<?= BASE_URL ?>/admin/products">Hủy bỏ</a>
            </div>
        </form>
    </section>

    <aside class="admin-card">
        <div class="admin-card-head">
            <div>
                <span class="admin-kicker">PREVIEW</span>
                <h3>Xem trước hiển thị</h3>
            </div>
        </div>
        <div style="border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;background:#f8fafc">
            <img src="<?= htmlspecialchars($previewImg, ENT_QUOTES, 'UTF-8') ?>"
                 alt="Preview xe ESFAST"
                 style="width:100%;height:240px;object-fit:cover"
                 onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallbackImg, ENT_QUOTES, 'UTF-8') ?>';">
            <div style="padding:16px;background:#fff">
                <strong style="display:block;font-size:16px"><?= htmlspecialchars($product['name'] ?? 'Mẫu xe ESFAST mới', ENT_QUOTES, 'UTF-8') ?></strong>
                <small class="muted">Hệ thống tự động ưu tiên ảnh thực tế từ URL hoặc bộ ảnh chuẩn của ESFAST.</small>
            </div>
        </div>
    </aside>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
