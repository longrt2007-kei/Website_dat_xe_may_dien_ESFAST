<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/orders">Đơn hàng</a> / <span>Tất toán nhận xe</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn xe &amp; Pin</b></div>
        <div class="step done"><span>✓</span><b>2. Đã duyệt cọc</b></div>
        <div class="step active"><span>3</span><b>3. Tất toán nhận xe</b></div>
        <div class="step"><span>4</span><b>4. Hoàn tất bàn giao</b></div>
    </div>

    <div class="pin-pay-pro-grid">
        <section class="card" style="padding:28px">
            <span class="status-badge badge-blue">TẤT TOÁN PHẦN CÒN LẠI</span>
            <h1 style="margin:12px 0 6px;font-size:26px">Đơn hàng #<?= htmlspecialchars($order['order_code'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="muted">Hoàn tất số tiền còn lại để nhận xe và xuất hóa đơn VAT chính thức.</p>

            <div class="deposit-highlight-box" style="margin:18px 0">
                <small>SỐ TIỀN CÒN LẠI CẦN TẤT TOÁN</small>
                <strong><?= FormatHelper::formatMoney($order['remaining_amount']) ?></strong>
                <span>Tổng giá trị đơn: <?= FormatHelper::formatMoney($order['total_amount']) ?> · Đã đặt cọc: <?= FormatHelper::formatMoney($order['deposit_amount']) ?></span>
            </div>

            <div class="bank-transfer-box">
                <div style="font-size:12px;font-weight:800;color:#0052cc;text-transform:uppercase">Thông tin tất toán qua <?= htmlspecialchars(MB_BANK_NAME, ENT_QUOTES, 'UTF-8') ?></div>
                <p style="margin:8px 0 4px">Chủ TK: <strong><?= htmlspecialchars(COMPANY_NAME, ENT_QUOTES, 'UTF-8') ?></strong></p>
                <p style="margin:4px 0">Số TK: <strong><?= htmlspecialchars(MB_BANK_ACCOUNT, ENT_QUOTES, 'UTF-8') ?></strong></p>
                <p style="margin:4px 0 0">Nội dung: <strong style="color:#dc2626">TATTOAN-<?= htmlspecialchars($order['order_code'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            </div>

            <?php if ($order['payment_status'] === 'paid_deposit'): ?>
                <form action="<?= BASE_URL ?>/orders/settle/<?= (int)$order['id'] ?>" method="post" style="margin-top:18px">
                    <?= CsrfHelper::field() ?>
                    <button class="btn btn-primary" style="width:100%;min-height:48px;font-size:15px" type="submit">✓ Xác nhận tất toán <?= FormatHelper::formatMoney($order['remaining_amount']) ?></button>
                </form>
            <?php elseif ($order['payment_status'] === 'paid'): ?>
                <div class="flash flash-success" style="margin:18px 0">Đơn hàng đã hoàn tất thanh toán 100%.</div>
            <?php else: ?>
                <div class="flash flash-info" style="margin:18px 0">Admin cần phê duyệt tiền cọc trước khi bạn thực hiện tất toán.</div>
            <?php endif; ?>

            <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap">
                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders/detail/<?= (int)$order['id'] ?>">← Quay lại chi tiết đơn</a>
                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/payment">Lịch sử thanh toán</a>
            </div>
        </section>

        <aside class="card pin-pay-summary">
            <h3 style="margin-top:0">Chi tiết xe trong đơn</h3>
            <?php foreach ($order['items'] ?? [] as $item): ?>
            <div class="co-item-row" style="margin-bottom:12px">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($item['product_name'], $item['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?>">
                <div style="flex:1">
                    <strong><?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <div class="muted" style="font-size:12px"><?= htmlspecialchars($item['variant_name'] ?? '', ENT_QUOTES, 'UTF-8') ?> × <?= (int)$item['quantity'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="pin-pay-rows">
                <div><span>Trạng thái cọc</span><strong style="color:#059669"><?= htmlspecialchars($order['payment_status'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <div><span>Địa điểm giao xe</span><strong><?= htmlspecialchars($order['shipping_address'], ENT_QUOTES, 'UTF-8') ?></strong></div>
            </div>
        </aside>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
