<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$bankOwner   = defined('MB_BANK_OWNER') ? MB_BANK_OWNER : 'ĐINH TIẾN ĐỨC';
$bankAccount = defined('MB_BANK_ACCOUNT') ? MB_BANK_ACCOUNT : '099999999';
$bankName    = defined('MB_BANK_NAME') ? MB_BANK_NAME : 'MBBank';

$totalOrder  = (float)($order['total_amount'] ?? 0);
// Đảm bảo tiền đặt cọc luôn đúng 30% của 100% đơn
$depositAmt  = (float)($order['deposit_amount'] ?? 0);
if ($totalOrder > 0 && $depositAmt <= 0) {
    $depositAmt = (float)ceil($totalOrder * 0.30);
}
$remaining70 = (float)($order['remaining_amount'] ?? max(0.0, $totalOrder - $depositAmt));
$orderCode   = $order['order_code'] ?? '';
$transferContent = 'ESFAST-COC-' . strtoupper($orderCode);

$qrUrl = 'https://img.vietqr.io/image/MB-' . rawurlencode($bankAccount) . '-compact2.png'
    . '?amount=' . (int)$depositAmt
    . '&addInfo=' . rawurlencode($transferContent)
    . '&accountName=' . rawurlencode($bankOwner);

$activeMethod = (($order['payment_method'] ?? 'vnpay_qr') === 'bank_transfer') ? 'bank' : 'qr';
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/orders">Đơn hàng</a> / <span>Thanh toán cọc 30%</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn xe &amp; Pin</b></div>
        <div class="step done"><span>✓</span><b>2. Thông tin nhận xe</b></div>
        <div class="step active"><span>3</span><b>3. Thanh toán cọc 30%</b></div>
        <div class="step"><span>4</span><b>4. Duyệt &amp; Nhận xe</b></div>
    </div>

    <div class="pin-pay-pro-grid">
        <section class="card" style="padding:28px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
                <span class="status-badge badge-blue">THANH TOÁN TIỀN CỌC 30%</span>
                <span class="status-badge badge-amber">Mã đơn: <?= htmlspecialchars($orderCode, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <h1 style="margin:12px 0 6px;font-size:26px">Thanh toán đặt cọc giữ xe (30%)</h1>
            <p class="muted" style="margin-top:0">Quét mã QR hoặc chuyển khoản theo thông tin đồng bộ bên dưới, sau đó nhấn nút <strong>Xác nhận thanh toán</strong> để Admin đối soát.</p>

            <!-- Tổng quan 30% / 100% -->
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;margin:16px 0;padding:12px 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px">
                <div>
                    <small class="muted" style="display:block;font-size:11.5px;font-weight:700">100% TỔNG ĐƠN HÀNG</small>
                    <strong style="font-size:16px;color:#0f172a"><?= FormatHelper::formatMoney($totalOrder) ?></strong>
                </div>
                <div>
                    <small style="display:block;font-size:11.5px;font-weight:800;color:#0052cc">CỌC NGAY (30%)</small>
                    <strong style="font-size:18px;color:#0052cc"><?= FormatHelper::formatMoney($depositAmt) ?></strong>
                </div>
                <div>
                    <small class="muted" style="display:block;font-size:11.5px;font-weight:700">CÒN LẠI (70%)</small>
                    <strong style="font-size:16px;color:#059669"><?= FormatHelper::formatMoney($remaining70) ?></strong>
                </div>
            </div>

            <!-- Chọn phương thức thanh toán đồng bộ (cả 2 đều hiển thị QR + nút xác nhận) -->
            <div style="display:flex;gap:0;margin:14px 0 0;border:1.5px solid #2563eb;border-radius:12px;overflow:hidden">
                <button type="button" id="tab-qr" onclick="switchTab('qr')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:<?= $activeMethod === 'qr' ? '#2563eb' : '#fff' ?>;color:<?= $activeMethod === 'qr' ? '#fff' : '#2563eb' ?>;border:none;cursor:pointer;transition:.2s">
                    📱 Quét mã QR
                </button>
                <button type="button" id="tab-bank" onclick="switchTab('bank')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:<?= $activeMethod === 'bank' ? '#2563eb' : '#fff' ?>;color:<?= $activeMethod === 'bank' ? '#fff' : '#2563eb' ?>;border:none;cursor:pointer;transition:.2s">
                    🏦 Chuyển khoản ngân hàng
                </button>
            </div>

            <!-- Khung thanh toán đồng bộ cho cả 2 phương thức -->
            <div style="margin-top:18px;padding:18px;border:1.5px solid #bfdbfe;border-radius:14px;background:#f8fbff">
                <div style="margin-bottom:10px">
                    <span id="deposit-method-label" class="status-badge badge-blue">
                        <?= $activeMethod === 'bank' ? '🏦 Chuyển khoản ngân hàng — Kèm mã QR đồng bộ' : '📱 Quét mã QR VietQR — Tự động điền số tiền 30%' ?>
                    </span>
                </div>

                <div class="deposit-qr-panel">
                    <div class="deposit-qr-box" style="text-align:center;background:#fff">
                        <img src="<?= htmlspecialchars($qrUrl, ENT_QUOTES, 'UTF-8') ?>"
                             alt="QR Chuyển khoản ESFAST"
                             style="width:160px;height:160px;border-radius:12px;border:2px solid #2563eb;background:#fff;display:block;margin:0 auto"
                             onerror="this.style.display='none';document.getElementById('qr-fallback').style.display='flex'">
                        <div id="qr-fallback" style="display:none;width:160px;height:160px;background:#0f172a;border-radius:12px;flex-direction:column;align-items:center;justify-content:center;color:#fff;font-size:12px;text-align:center;padding:10px;margin:0 auto">
                            <strong style="color:#60a5fa">VietQR <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></strong>
                            <span style="margin-top:6px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></span>
                            <span style="margin-top:4px;color:#34d399;font-weight:700"><?= FormatHelper::formatMoney($depositAmt) ?></span>
                        </div>
                        <small style="display:block;margin-top:6px">VietQR · <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <div class="bank-transfer-box" style="flex:1;margin:0">
                        <div style="font-size:12px;font-weight:800;color:#0052cc;letter-spacing:0.6px;text-transform:uppercase"><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?> — Thông tin nhận cọc 30%</div>
                        <p style="margin:8px 0 4px">Chủ tài khoản: <strong><?= htmlspecialchars($bankOwner, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                            Số tài khoản: <strong style="font-size:18px;color:#0f172a;letter-spacing:2px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></strong>
                            <button type="button" onclick="copyText('<?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?>')"
                                style="padding:3px 9px;font-size:11.5px;background:#fff;border:1px solid #93c5fd;border-radius:6px;cursor:pointer;color:#1d4ed8">📋 Copy STK</button>
                        </p>
                        <p style="margin:4px 0">Số tiền cọc (30%): <strong style="font-size:18px;color:#0052cc"><?= FormatHelper::formatMoney($depositAmt) ?></strong></p>
                        <p style="margin:6px 0 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                            Nội dung CK: <strong style="color:#dc2626;font-size:15px;background:#fee2e2;padding:3px 8px;border-radius:6px"><?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?></strong>
                            <button type="button" onclick="copyText('<?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?>')"
                                style="padding:3px 9px;font-size:11.5px;background:#fff;border:1px solid #fca5a5;border-radius:6px;cursor:pointer;color:#b91c1c">📋 Copy nội dung</button>
                        </p>
                    </div>
                </div>

                <div id="deposit-method-note" style="margin-top:12px;padding:10px 14px;background:#ecfdf5;border-radius:8px;border:1px solid #6ee7b7;font-size:13px">
                    <?= $activeMethod === 'bank'
                        ? '🏦 <strong>Chuyển khoản ngân hàng:</strong> Nhập đúng số tài khoản, số tiền 30% và nội dung CK (hoặc quét mã QR bên cạnh), sau đó nhấn nút xác nhận bên dưới.'
                        : '✅ <strong>Quét mã QR:</strong> Dùng app ngân hàng quét mã để tự động điền số tiền 30% và nội dung, sau đó nhấn nút xác nhận bên dưới.' ?>
                </div>

                <!-- Nút XÁC NHẬN THANH TOÁN đồng bộ cho cả 2 phương thức -->
                <form action="<?= BASE_URL ?>/checkout/submit-deposit-proof/<?= (int)$order['id'] ?>" method="post" style="margin-top:16px">
                    <?= CsrfHelper::field() ?>
                    <input type="hidden" name="selected_method" id="deposit_selected_method" value="<?= $activeMethod === 'bank' ? 'bank_transfer' : 'vnpay_qr' ?>">
                    <button class="btn btn-primary" style="width:100%;min-height:52px;font-size:16px;border-radius:12px" type="submit">
                        ✓ Xác nhận đã thanh toán <?= FormatHelper::formatMoney($depositAmt) ?> (30%) — Gửi Admin duyệt
                    </button>
                </form>
            </div>

            <div style="margin-top:14px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders/detail/<?= (int)$order['id'] ?>">Xem chi tiết đơn hàng</a>
                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders">Danh sách đơn hàng</a>
            </div>
            <div style="margin-top:14px;padding:12px;background:#f8fafc;border-radius:8px;text-align:center;font-size:12.5px;color:#6b7280">
                🔔 Sau khi Admin duyệt, bạn sẽ nhận thông báo qua <strong>bóng bóng chat</strong> góc dưới màn hình.
            </div>
        </section>

        <aside class="card pin-pay-summary">
            <h3 style="margin-top:0">Thông tin đơn đặt xe</h3>
            <?php foreach ($order['items'] ?? [] as $item): ?>
            <div class="co-item-row" style="margin-bottom:10px">
                <img src="<?= htmlspecialchars(ProductImageHelper::url($item['product_name'], $item['image'] ?? null), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?>">
                <div style="flex:1">
                    <strong><?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <div class="muted" style="font-size:12px"><?= htmlspecialchars($item['variant_name'] ?? 'Tiêu chuẩn', ENT_QUOTES, 'UTF-8') ?> × <?= (int)$item['quantity'] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="pin-pay-rows">
                <div><span>Khách hàng</span><strong><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <div><span>Điện thoại</span><strong><?= htmlspecialchars($order['customer_phone'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <?php if (!empty($order['cccd'])): ?>
                <div><span>CCCD</span><strong><?= htmlspecialchars($order['cccd'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <?php endif; ?>
                <div><span>Hình thức nhận</span><strong><?= $order['delivery_method'] === 'home' ? '🚚 Giao tận nhà' : '🏢 Nhận tại Showroom' ?></strong></div>
                <div><span>Địa chỉ</span><strong><?= htmlspecialchars($order['shipping_address'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <?php if (!empty($order['ship_km']) && (float)$order['ship_km'] > 0): ?>
                <div><span>Phí ship (<?= (float)$order['ship_km'] ?> km)</span><strong style="color:#dc2626"><?= FormatHelper::formatMoney($order['ship_fee']) ?></strong></div>
                <?php endif; ?>
                <div><span>Tổng giá trị đơn (100%)</span><strong><?= FormatHelper::formatMoney($totalOrder) ?></strong></div>
                <div><span>Tiền đặt cọc (30%)</span><strong style="color:#0052cc"><?= FormatHelper::formatMoney($depositAmt) ?></strong></div>
                <div><span>Còn lại khi nhận xe (70%)</span><strong style="color:#059669"><?= FormatHelper::formatMoney($remaining70) ?></strong></div>
            </div>
        </aside>
    </div>
</div>

<script>
function switchTab(tab) {
    var isQr = tab === 'qr';
    document.getElementById('tab-qr').style.background = isQr ? '#2563eb' : '#fff';
    document.getElementById('tab-qr').style.color = isQr ? '#fff' : '#2563eb';
    document.getElementById('tab-bank').style.background = isQr ? '#fff' : '#2563eb';
    document.getElementById('tab-bank').style.color = isQr ? '#2563eb' : '#fff';
    document.getElementById('deposit_selected_method').value = isQr ? 'vnpay_qr' : 'bank_transfer';
    document.getElementById('deposit-method-label').textContent = isQr
        ? '📱 Quét mã QR VietQR — Tự động điền số tiền 30%'
        : '🏦 Chuyển khoản ngân hàng — Kèm mã QR đồng bộ';
    document.getElementById('deposit-method-note').innerHTML = isQr
        ? '✅ <strong>Quét mã QR:</strong> Dùng app ngân hàng quét mã để tự động điền số tiền 30% và nội dung, sau đó nhấn nút xác nhận bên dưới.'
        : '🏦 <strong>Chuyển khoản ngân hàng:</strong> Nhập đúng số tài khoản, số tiền 30% và nội dung CK (hoặc quét mã QR bên cạnh), sau đó nhấn nút xác nhận bên dưới.';
}
function copyText(txt) {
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
