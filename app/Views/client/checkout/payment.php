<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$bankOwner   = defined('MB_BANK_OWNER') ? MB_BANK_OWNER : 'ĐINH TIẾN ĐỨC';
$bankAccount = defined('MB_BANK_ACCOUNT') ? MB_BANK_ACCOUNT : '099999999';
$bankName    = defined('MB_BANK_NAME') ? MB_BANK_NAME : 'MBBank';
$orderCode   = $order['order_code'] ?? '';
$remainAmt   = (float)($order['remaining_amount'] ?? 0);
$transferContent = 'TATTOAN-' . strtoupper($orderCode);

$qrUrl = 'https://img.vietqr.io/image/MB-' . rawurlencode($bankAccount) . '-compact2.png'
    . '?amount=' . (int)$remainAmt
    . '&addInfo=' . rawurlencode($transferContent)
    . '&accountName=' . rawurlencode($bankOwner);
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/orders">Đơn hàng</a> / <span>Tất toán nhận xe</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn xe &amp; Pin</b></div>
        <div class="step done"><span>✓</span><b>2. Đã duyệt cọc 30%</b></div>
        <div class="step active"><span>3</span><b>3. Tất toán 70%</b></div>
        <div class="step"><span>4</span><b>4. Hoàn tất bàn giao</b></div>
    </div>

    <div class="pin-pay-pro-grid">
        <section class="card" style="padding:28px">
            <span class="status-badge badge-blue">TẤT TOÁN PHẦN CÒN LẠI (70%)</span>
            <h1 style="margin:12px 0 6px;font-size:26px">Đơn hàng #<?= htmlspecialchars($orderCode, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="muted">Hoàn tất số tiền còn lại để nhận xe và xuất hóa đơn VAT chính thức.</p>

            <div class="deposit-highlight-box" style="margin:18px 0">
                <small>SỐ TIỀN CÒN LẠI CẦN TẤT TOÁN (70%)</small>
                <strong><?= FormatHelper::formatMoney($remainAmt) ?></strong>
                <span>Tổng giá trị đơn (100%): <?= FormatHelper::formatMoney($order['total_amount']) ?> · Đã đặt cọc (30%): <?= FormatHelper::formatMoney($order['deposit_amount']) ?></span>
            </div>

            <!-- Tabs đồng bộ 2 phương thức (cả 2 đều hiện QR + nút xác nhận) -->
            <div style="display:flex;gap:0;margin:14px 0 0;border:1.5px solid #2563eb;border-radius:12px;overflow:hidden">
                <button type="button" id="settle-tab-qr" onclick="switchSettleTab('qr')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:#2563eb;color:#fff;border:none;cursor:pointer">
                    📱 Quét mã QR
                </button>
                <button type="button" id="settle-tab-bank" onclick="switchSettleTab('bank')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:#fff;color:#2563eb;border:none;cursor:pointer">
                    🏦 Chuyển khoản ngân hàng
                </button>
            </div>

            <div style="margin-top:16px;padding:18px;border:1.5px solid #bfdbfe;border-radius:14px;background:#f8fbff">
                <div style="margin-bottom:10px">
                    <span id="settle-method-label" class="status-badge badge-blue">📱 Quét mã QR VietQR — Tất toán 70%</span>
                </div>
                <div class="deposit-qr-panel">
                    <div class="deposit-qr-box" style="text-align:center;background:#fff">
                        <img src="<?= htmlspecialchars($qrUrl, ENT_QUOTES, 'UTF-8') ?>"
                             alt="QR Tất toán ESFAST"
                             style="width:150px;height:150px;border-radius:12px;border:2px solid #2563eb;background:#fff;display:block;margin:0 auto"
                             onerror="this.style.display='none';document.getElementById('settle-qr-fallback').style.display='flex'">
                        <div id="settle-qr-fallback" style="display:none;width:150px;height:150px;background:#0f172a;border-radius:12px;flex-direction:column;align-items:center;justify-content:center;color:#fff;font-size:12px;padding:10px;margin:0 auto">
                            <strong style="color:#60a5fa">VietQR <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></strong>
                            <span style="margin-top:6px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></span>
                            <span style="margin-top:4px;color:#34d399;font-weight:700"><?= FormatHelper::formatMoney($remainAmt) ?></span>
                        </div>
                        <small style="display:block;margin-top:6px">VietQR · <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <div class="bank-transfer-box" style="flex:1;margin:0">
                        <div style="font-size:12px;font-weight:800;color:#0052cc;text-transform:uppercase">Thông tin tất toán qua <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></div>
                        <p style="margin:8px 0 4px">Chủ TK: <strong><?= htmlspecialchars($bankOwner, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                            Số TK: <strong style="font-size:18px;letter-spacing:1.5px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></strong>
                            <button type="button" onclick="copySettleText('<?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?>')"
                                style="padding:3px 9px;font-size:11.5px;background:#fff;border:1px solid #93c5fd;border-radius:6px;cursor:pointer;color:#1d4ed8">📋 Copy STK</button>
                        </p>
                        <p style="margin:4px 0">Số tiền: <strong style="font-size:17px;color:#0052cc"><?= FormatHelper::formatMoney($remainAmt) ?></strong></p>
                        <p style="margin:6px 0 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                            Nội dung: <strong style="color:#dc2626;background:#fee2e2;padding:3px 8px;border-radius:6px"><?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?></strong>
                            <button type="button" onclick="copySettleText('<?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?>')"
                                style="padding:3px 9px;font-size:11.5px;background:#fff;border:1px solid #fca5a5;border-radius:6px;cursor:pointer;color:#b91c1c">📋 Copy nội dung</button>
                        </p>
                    </div>
                </div>

                <?php if ($order['payment_status'] === 'paid_deposit'): ?>
                    <form action="<?= BASE_URL ?>/orders/settle/<?= (int)$order['id'] ?>" method="post" style="margin-top:16px">
                        <?= CsrfHelper::field() ?>
                        <input type="hidden" name="payment_method" id="settle_payment_method" value="vnpay_qr">
                        <button class="btn btn-primary" style="width:100%;min-height:48px;font-size:15px" type="submit">✓ Xác nhận thanh toán <?= FormatHelper::formatMoney($remainAmt) ?> — Hoàn tất 100%</button>
                    </form>
                <?php elseif ($order['payment_status'] === 'paid'): ?>
                    <div class="flash flash-success" style="margin:16px 0 0">Đơn hàng đã hoàn tất thanh toán 100%.</div>
                <?php else: ?>
                    <div class="flash flash-info" style="margin:16px 0 0">Admin cần phê duyệt tiền cọc 30% trước khi bạn thực hiện tất toán.</div>
                <?php endif; ?>
            </div>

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
<script>
function switchSettleTab(tab) {
    var isQr = tab === 'qr';
    document.getElementById('settle-tab-qr').style.background = isQr ? '#2563eb' : '#fff';
    document.getElementById('settle-tab-qr').style.color = isQr ? '#fff' : '#2563eb';
    document.getElementById('settle-tab-bank').style.background = isQr ? '#fff' : '#2563eb';
    document.getElementById('settle-tab-bank').style.color = isQr ? '#2563eb' : '#fff';
    var hiddenMethod = document.getElementById('settle_payment_method');
    if (hiddenMethod) hiddenMethod.value = isQr ? 'vnpay_qr' : 'bank_transfer';
    document.getElementById('settle-method-label').textContent = isQr
        ? '📱 Quét mã QR VietQR — Tất toán 70%'
        : '🏦 Chuyển khoản ngân hàng — Kèm mã QR đồng bộ';
}
function copySettleText(txt) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(txt).then(function(){ alert('Đã copy: ' + txt); });
    } else {
        var ta = document.createElement('textarea');
        ta.value = txt; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
        alert('Đã copy: ' + txt);
    }
}
</script>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
