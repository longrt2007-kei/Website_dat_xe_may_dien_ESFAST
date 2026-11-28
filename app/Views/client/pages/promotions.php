<?php
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;
$isAdmin=false; require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-page-shell">
    <section class="es-promo-hero">
        <div><span class="es-eyebrow">ESFAST SPECIAL OFFERS</span><h1>Ưu đãi đúng lúc.<br><span>Giá trị đúng nhu cầu.</span></h1><p>Khám phá các chương trình dành cho khách hàng đặt xe, lái thử và sử dụng hệ sinh thái ESFAST.</p><div class="es-banner-actions"><a class="btn btn-primary" href="<?= BASE_URL ?>/products">Chọn xe ngay</a><a class="btn btn-light" href="#voucher">Xem voucher</a></div></div>
        <div class="promo-vehicle"><img src="<?= ProductImageHelper::url('ESFAST Vento S') ?>" alt="Xe máy điện ESFAST" loading="lazy"></div>
    </section>

    <section id="voucher" class="es-promo-vouchers"><div class="es-section-head"><div><span class="es-section-kicker">Voucher Center</span><h2>Mã ưu đãi đang có</h2><p>Áp dụng theo điều kiện hiển thị tại thời điểm đặt hàng.</p></div></div>
        <div class="promo-voucher-grid">
        <?php if (!empty($vouchers)): foreach ($vouchers as $v): ?>
            <article><div class="voucher-code"><?= htmlspecialchars($v['code']) ?></div><h3><?= htmlspecialchars($v['name'] ?? 'Ưu đãi ESFAST') ?></h3><p><?= $v['type']==='percentage' ? 'Giảm '.(float)$v['value'].'%' : 'Giảm '.FormatHelper::formatMoney($v['value']) ?></p><small>Đơn tối thiểu <?= FormatHelper::formatMoney($v['min_order']) ?> · HSD <?= htmlspecialchars($v['end_date'] ?: '31/12/2026') ?></small><a href="<?= BASE_URL ?>/voucher">Xem điều kiện →</a></article>
        <?php endforeach; else: ?>
            <article class="promo-empty"><div class="voucher-code">ESFAST</div><h3>Ưu đãi đang được cập nhật</h3><p>Hệ thống sẽ hiển thị voucher ngay khi chương trình mới được kích hoạt.</p><a href="<?= BASE_URL ?>/products">Khám phá xe →</a></article>
        <?php endif; ?>
        </div>
    </section>

    <section class="es-promo-benefits"><div><span class="es-section-kicker">Ưu đãi theo hành trình</span><h2>Không chỉ là giảm giá</h2></div><div class="benefit-grid"><div><span>01</span><h3>Đặt cọc minh bạch</h3><p>Theo dõi tiền cọc, trạng thái thanh toán và đơn hàng trên tài khoản.</p></div><div><span>02</span><h3>Lái thử dễ dàng</h3><p>Đăng ký trước để đội ngũ showroom chuẩn bị đúng mẫu xe bạn quan tâm.</p></div><div><span>03</span><h3>Đổi pin linh hoạt</h3><p>Chọn gói pin theo tháng và cập nhật cho chu kỳ tiếp theo.</p></div></div></section>

    <section class="es-promo-products"><div class="es-section-head"><div><span class="es-section-kicker">Selected Models</span><h2>Mẫu xe đang được quan tâm</h2></div><a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/products">Xem tất cả</a></div><div class="grid products-grid"><?php foreach (($saleProducts ?? []) as $p): $price=(float)($p['sale_price'] ?: $p['price']); ?><article class="card product-card"><a class="product-thumb" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><img src="<?= htmlspecialchars(ProductImageHelper::url($p['name'], $p['image'] ?? null),ENT_QUOTES,'UTF-8') ?>" alt="<?= htmlspecialchars($p['name']) ?>"></a><div class="product-body"><span class="status-badge badge-red">Ưu đãi</span><h3><a href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3><div class="price"><?= FormatHelper::formatMoney($price) ?></div><a class="btn btn-primary btn-sm" style="width:100%;margin-top:auto" href="<?= BASE_URL ?>/products/detail/<?= (int)$p['id'] ?>">Xem xe</a></div></article><?php endforeach; ?></div></section>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
