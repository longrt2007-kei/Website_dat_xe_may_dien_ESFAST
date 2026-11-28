<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$bankOwner = defined('MB_BANK_OWNER') ? MB_BANK_OWNER : 'ĐINH TIẾN ĐỨC';
$bankAccount = MB_BANK_ACCOUNT ?? '099999999';
$bankName = MB_BANK_NAME ?? 'MBBank';
$depositAmt = $order['deposit_amount'] ?? 0;
$orderCode = $order['order_code'] ?? '';
// Tạo nội dung chuyển khoản cố định
$transferContent = 'ESFAST-COC-' . strtoupper($orderCode);
// URL QR VietQR
$qrUrl = 'https://img.vietqr.io/image/MB-' . rawurlencode($bankAccount) . '-compact2.png'
        . '?amount=' . (int)$depositAmt
        . '&addInfo=' . rawurlencode($transferContent)
        . '&accountName=' . rawurlencode($bankOwner);
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/orders">Đơn hàng</a> / <span>Thanh toán cọc</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn xe &amp; Pin</b></div>
        <div class="step done"><span>✓</span><b>2. Thông tin nhận xe</b></div>
        <div class="step active"><span>3</span><b>3. Chuyển khoản cọc</b></div>
        <div class="step"><span>4</span><b>4. Duyệt &amp; Nhận xe</b></div>
    </div>

    <div class="pin-pay-pro-grid">
        <section class="card" style="padding:28px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
                <span class="status-badge badge-blue">THANH TOÁN TIỀN CỌC 30%</span>
                <span class="status-badge badge-amber">Mã đơn: <?= htmlspecialchars($orderCode, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <h1 style="margin:12px 0 6px;font-size:26px">Chuyển khoản đặt cọc giữ xe</h1>
            <p class="muted" style="margin-top:0">Quý khách vui lòng chuyển khoản <strong>đúng số tiền và nội dung</strong> bên dưới. Admin sẽ duyệt và gửi thông báo cho bạn qua bóng bóng chat.</p>

            <!-- TABS: QR / Chuyển khoản -->
            <div style="display:flex;gap:0;margin:18px 0 0;border:1.5px solid #2563eb;border-radius:12px;overflow:hidden">
                <button type="button" id="tab-qr" onclick="switchTab('qr')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:#2563eb;color:#fff;border:none;cursor:pointer;transition:.2s">
                    📱 Quét mã QR
                </button>
                <button type="button" id="tab-bank" onclick="switchTab('bank')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:#fff;color:#2563eb;border:none;cursor:pointer;transition:.2s">
                    🏦 Chuyển khoản
                </button>
            </div>

            <!-- Panel QR -->
            <div id="panel-qr" style="margin-top:18px">
                <div class="deposit-qr-panel">
                    <div class="deposit-qr-box">
                        <img src="<?= htmlspecialchars($qrUrl, ENT_QUOTES, 'UTF-8') ?>"
                             alt="QR Chuyển khoản ESFAST"
                             style="width:150px;height:150px;border-radius:12px;border:2px solid #2563eb;background:#fff"
                             onerror="this.onerror=null;this.style.display='none';document.getElementById('qr-fallback').style.display='block'">
                        <!-- Fallback QR SVG nếu không có mạng -->
                        <div id="qr-fallback" style="display:none;width:150px;height:150px;background:#0f172a;border-radius:12px;display:none;place-items:center;color:#fff;font-size:12px;text-align:center;padding:10px">
                            QR<br><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?><br><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <small>VietQR · <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <div style="flex:1">
                        <div style="font-size:12px;font-weight:800;color:#0052cc;letter-spacing:0.6px;text-transform:uppercase"><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?> — QR tự động điền thông tin</div>
                        <p style="margin:8px 0 4px">Chủ tài khoản: <strong><?= htmlspecialchars($bankOwner, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0">Số tài khoản: <strong style="font-size:18px;color:#0f172a;letter-spacing:2px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0">Số tiền cọc: <strong style="font-size:18px;color:#0052cc"><?= FormatHelper::formatMoney($depositAmt) ?></strong></p>
                        <p style="margin:6px 0 0">Nội dung CK: <strong style="color:#dc2626;font-size:15px;background:#fee2e2;padding:3px 8px;border-radius:6px" id="transfer-content-qr"><?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <button type="button" onclick="copyText('<?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?>')"
                            style="margin-top:8px;padding:5px 12px;font-size:12px;background:#eff6ff;border:1px solid #93c5fd;border-radius:7px;cursor:pointer;color:#1d4ed8">
                            📋 Copy nội dung
                        </button>
                    </div>
                </div>
                <div style="margin-top:12px;padding:10px 14px;background:#ecfdf5;border-radius:8px;border:1px solid #6ee7b7;font-size:13px">
                    ✅ <strong>QR tự động điền</strong>: Quét mã QR bằng app ngân hàng — số tiền và nội dung sẽ được điền tự động.
                </div>
            </div>

            <!-- Panel Chuyển khoản thủ công -->
            <div id="panel-bank" style="margin-top:18px;display:none">
                <div class="bank-transfer-box">
                    <div style="font-size:12px;font-weight:800;color:#0052cc;letter-spacing:0.6px;text-transform:uppercase"><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?> — Chuyển khoản thủ công</div>
                    <p style="margin:8px 0 4px">Ngân hàng: <strong><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></strong></p>
                    <p style="margin:4px 0">Chủ tài khoản: <strong><?= htmlspecialchars($bankOwner, ENT_QUOTES, 'UTF-8') ?></strong></p>
                    <p style="margin:4px 0">Số tài khoản: <strong style="font-size:19px;color:#0f172a;letter-spacing:2px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></strong></p>
                    <p style="margin:4px 0">Số tiền cọc: <strong style="font-size:18px;color:#0052cc"><?= FormatHelper::formatMoney($depositAmt) ?></strong></p>
                    <p style="margin:6px 0 0">Nội dung CK: <strong style="color:#dc2626;font-size:16px;background:#fee2e2;padding:3px 8px;border-radius:6px" id="transfer-content-bank"><?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?></strong></p>
                    <button type="button" onclick="copyText('<?= htmlspecialchars($transferContent, ENT_QUOTES, 'UTF-8') ?>')"
                        style="margin-top:8px;padding:5px 12px;font-size:12px;background:#eff6ff;border:1px solid #93c5fd;border-radius:7px;cursor:pointer;color:#1d4ed8">
                        📋 Copy nội dung chuyển khoản
                    </button>
                </div>
                <div style="margin-top:12px;padding:10px 14px;background:#fef3c7;border-radius:8px;border:1px solid #fcd34d;font-size:13px">
                    ⚠️ <strong>Lưu ý</strong>: Nhập ĐÚNG nội dung chuyển khoản để Admin đối soát nhanh nhất.
                </div>
            </div>

            <!-- Nút XÁC NHẬN ĐÃ CHUYỂN KHOẢN -->
            <form action="<?= BASE_URL ?>/checkout/submit-deposit-proof/<?= (int)$order['id'] ?>" method="post" style="margin-top:22px">
                <?= CsrfHelper::field() ?>
                <button class="btn btn-primary" style="width:100%;min-height:52px;font-size:16px;border-radius:12px" type="submit">
                    ✓ Tôi đã chuyển khoản <?= FormatHelper::formatMoney($depositAmt) ?> — Gửi xác nhận tới Admin
                </button>
            </form>
            <div style="margin-top:12px;display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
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
                <?php if (!empty($order['ship_km']) && $order['ship_km'] > 0): ?>
                <div><span>Phí ship (<?= (float)$order['ship_km'] ?> km)</span><strong style="color:#dc2626"><?= FormatHelper::formatMoney($order['ship_fee']) ?></strong></div>
                <?php endif; ?>
                <div><span>Tổng giá trị đơn</span><strong><?= FormatHelper::formatMoney($order['total_amount']) ?></strong></div>
                <div><span>Tiền đặt cọc (30%)</span><strong style="color:#0052cc"><?= FormatHelper::formatMoney($depositAmt) ?></strong></div>
                <div><span>Còn lại khi nhận xe (70%)</span><strong><?= FormatHelper::formatMoney($order['remaining_amount']) ?></strong></div>
            </div>
        </aside>
    </div>
</div>

<script>
function switchTab(tab) {
    var isQr = tab === 'qr';
    document.getElementById('panel-qr').style.display = isQr ? 'block' : 'none';
    document.getElementById('panel-bank').style.display = isQr ? 'none' : 'block';
    document.getElementById('tab-qr').style.background = isQr ? '#2563eb' : '#fff';
    document.getElementById('tab-qr').style.color = isQr ? '#fff' : '#2563eb';
    document.getElementById('tab-bank').style.background = isQr ? '#fff' : '#2563eb';
    document.getElementById('tab-bank').style.color = isQr ? '#2563eb' : '#fff';
}
function copyText(txt) {
    navigator.clipboard.writeText(txt).then(function(){
        alert('Đã copy: ' + txt);
    }).catch(function(){
        var ta = document.createElement('textarea');
        ta.value = txt; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);
        alert('Đã copy: ' + txt);
    });
}
</script>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
