<?php use App\Helpers\ProductImageHelper; ?>
<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <span>Kho Voucher & Ưu đãi</span></nav>

    <div class="hero" style="min-height:220px;margin-bottom:26px">
        <div>
            <span style="display:inline-block;background:#38bdf8;color:#082f49;padding:5px 12px;border-radius:999px;font-size:11.5px;font-weight:800">ESFAST VOUCHER HUB</span>
            <h1>Kho Voucher & Ưu Đãi Đặt Xe</h1>
            <p style="color:#e0f2fe;margin:0">Chọn mã ưu đãi hợp lệ để áp dụng trực tiếp vào giỏ hàng trước khi đặt cọc.</p>
        </div>
        <a class="btn" style="background:#fff;color:#0052cc" href="<?= BASE_URL ?>/cart">Đến giỏ hàng (<?= (int)$cartCount ?>)</a>
    </div>

    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Mã giảm giá đang hoạt động</h2>
            <p class="muted">Các mã khuyến mãi được kiểm tra điều kiện trực tiếp từ hệ thống ESFAST.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/promotions">Xem chương trình khuyến mãi</a>
    </div>

    <div class="es-grid-3">
        <?php if (empty($vouchers)): ?>
            <div class="card" style="padding:30px;grid-column:1/-1;text-align:center">Hiện chưa có mã voucher nào đang mở.</div>
        <?php endif; ?>
        <?php foreach ($vouchers as $v): $isApplied = $appliedVoucher && ($appliedVoucher['code'] ?? '') === $v['code']; ?>
        <div class="card" style="padding:22px;display:flex;flex-direction:column;justify-content:space-between;gap:14px;border-top:4px solid #0052cc">
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                    <strong style="font-size:20px;color:#0052cc;letter-spacing:.5px"><?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span class="status-badge badge-green">
                        <?= $v['type'] === 'percentage' ? ('Giảm ' . (float)$v['value'] . '%') : ('Giảm ' . FormatHelper::formatMoney($v['value'])) ?>
                    </span>
                </div>
                <h3 style="margin:10px 0 6px;font-size:16px"><?= htmlspecialchars($v['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                <div class="muted" style="font-size:13px;line-height:1.7">
                    <div>• Đơn tối thiểu: <strong><?= FormatHelper::formatMoney($v['min_order']) ?></strong></div>
                    <?php if (!empty($v['max_discount']) && $v['type'] === 'percentage'): ?>
                        <div>• Giảm tối đa: <strong><?= FormatHelper::formatMoney($v['max_discount']) ?></strong></div>
                    <?php endif; ?>
                    <div>• Lượt đã dùng: <?= (int)$v['used_count'] ?> / <?= (int)($v['usage_limit'] ?: 999) ?></div>
                    <div>• Hiệu lực: <?= htmlspecialchars($v['start_date'] ?: '—', ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars($v['end_date'] ?: '—', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
            <form action="<?= BASE_URL ?>/voucher/apply" method="post">
                <?= CsrfHelper::field() ?>
                <input type="hidden" name="voucher_code" value="<?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?>">
                <button class="btn <?= $isApplied ? 'btn-success' : 'btn-primary' ?>" style="width:100%" type="submit">
                    <?= $isApplied ? '✓ Đang áp dụng trong giỏ' : 'Áp dụng mã này' ?>
                </button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($saleProducts)): ?>
    <div class="section-head">
        <div>
            <h2>Xe đang có giá khuyến mãi</h2>
            <p class="muted">Có thể kết hợp cùng mã Voucher đủ điều kiện.</p>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/products">Showroom</a>
    </div>
    <div class="grid products-grid">
        <?php foreach ($saleProducts as $p): ?>
        <div class="card product-card">
            <a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='<?= ProductImageHelper::localUrl($p['name'] ?? '') ?>';" alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <div class="product-body">
                <h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                <div>
                    <span class="price"><?= FormatHelper::formatMoney($p['sale_price']) ?></span>
                    <span class="old-price"><?= FormatHelper::formatMoney($p['price']) ?></span>
                </div>
                <div style="margin-top:auto;padding-top:12px">
                    <a class="btn btn-primary btn-sm" style="width:100%" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Xem & Đặt cọc</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
