<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$plan = $_SESSION['battery_payment'] ?? null;
if (!$plan) {
    echo '<div class="es-container"><div class="card" style="margin:40px auto;max-width:680px;padding:36px;text-align:center"><h2>Chưa có gói pin cần thanh toán</h2><p class="muted">Vui lòng chọn gói Eco, Smart hoặc Pro tại trang Đổi pin để tiến hành thanh toán.</p><a class="btn btn-primary" href="' . BASE_URL . '/battery-swap">Quay lại trang Đổi pin</a></div></div>';
    require APP_PATH . '/Views/layouts/footer.php';
    return;
}
$bankOwner   = defined('MB_BANK_OWNER') ? MB_BANK_OWNER : 'ĐINH TIẾN ĐỨC';
$bankAccount = defined('MB_BANK_ACCOUNT') ? MB_BANK_ACCOUNT : '099999999';
$bankName    = defined('MB_BANK_NAME') ? MB_BANK_NAME : 'MBBank';
$pinCode     = 'ESFAST-PIN-' . strtoupper($plan['plan']);
$pinAmount   = (float)($plan['price'] ?? 0);
$qrUrl = 'https://img.vietqr.io/image/MB-' . rawurlencode($bankAccount) . '-compact2.png'
    . '?amount=' . (int)$pinAmount
    . '&addInfo=' . rawurlencode($pinCode)
    . '&accountName=' . rawurlencode($bankOwner);
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/battery-swap">Đổi pin</a> / <span>Thanh toán gói pin</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn gói &amp; khu vực</b></div>
        <div class="step active"><span>2</span><b>2. Thanh toán gói pin</b></div>
        <div class="step"><span>3</span><b>3. Kích hoạt chu kỳ</b></div>
    </div>

    <div class="pin-pay-pro-grid">
        <section class="card" style="padding:28px">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
                <span class="status-badge badge-blue">ĐĂNG KÝ GÓI ĐỔI PIN</span>
                <span class="status-badge badge-amber">Chờ thanh toán</span>
            </div>
            <h1 style="margin:12px 0 4px;font-size:28px">Gói <?= htmlspecialchars($plan['plan'], ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="pin-pay-amount"><?= FormatHelper::formatMoney($pinAmount) ?> <small>/ tháng</small></div>

            <!-- TABS đồng bộ: cả QR & Chuyển khoản đều hiển thị QR + nút xác nhận -->
            <div style="display:flex;gap:0;margin:18px 0 0;border:1.5px solid #2563eb;border-radius:12px;overflow:hidden">
                <button type="button" id="tab-qr" onclick="switchTab('qr')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:#2563eb;color:#fff;border:none;cursor:pointer">
                    📱 Quét mã QR
                </button>
                <button type="button" id="tab-bank" onclick="switchTab('bank')"
                    style="flex:1;padding:11px;font-size:14px;font-weight:700;background:#fff;color:#2563eb;border:none;cursor:pointer">
                    🏦 Chuyển khoản ngân hàng
                </button>
            </div>

            <div style="margin-top:18px;padding:18px;border:1.5px solid #bfdbfe;border-radius:14px;background:#f8fbff">
                <div style="margin-bottom:10px">
                    <span id="pin-method-label" class="status-badge badge-blue">📱 Quét mã QR VietQR — Tự động điền thông tin</span>
                </div>

                <div class="deposit-qr-panel">
                    <div class="deposit-qr-box" style="text-align:center;background:#fff">
                        <img src="<?= htmlspecialchars($qrUrl, ENT_QUOTES, 'UTF-8') ?>"
                             alt="QR Thanh toán gói pin"
                             style="width:150px;height:150px;border-radius:12px;border:2px solid #2563eb;background:#fff;display:block;margin:0 auto"
                             onerror="this.style.display='none';document.getElementById('pin-qr-fallback').style.display='flex'">
                        <div id="pin-qr-fallback" style="display:none;width:150px;height:150px;background:#0f172a;border-radius:12px;flex-direction:column;align-items:center;justify-content:center;color:#fff;font-size:12px;padding:10px;margin:0 auto">
                            <strong style="color:#60a5fa">VietQR <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></strong>
                            <span style="margin-top:6px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></span>
                            <span style="margin-top:4px;color:#34d399;font-weight:700"><?= FormatHelper::formatMoney($pinAmount) ?></span>
                        </div>
                        <small style="display:block;margin-top:6px">VietQR · <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <div class="bank-transfer-box" style="flex:1;margin:0">
                        <div style="font-size:12px;font-weight:800;color:#0052cc;letter-spacing:0.6px;text-transform:uppercase"><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?> — Tài khoản nhận thanh toán</div>
                        <p style="margin:8px 0 4px">Chủ tài khoản: <strong><?= htmlspecialchars($bankOwner, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0">Số tài khoản: <strong style="font-size:17px;color:#0f172a;letter-spacing:2px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0">Số tiền: <strong style="font-size:17px;color:#0052cc"><?= FormatHelper::formatMoney($pinAmount) ?></strong></p>
                        <p style="margin:6px 0 0">Nội dung: <strong style="color:#dc2626;background:#fee2e2;padding:3px 8px;border-radius:6px"><?= htmlspecialchars($pinCode, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <button type="button" onclick="copyText('<?= htmlspecialchars($pinCode, ENT_QUOTES, 'UTF-8') ?>')"
                            style="margin-top:8px;padding:5px 12px;font-size:12px;background:#fff;border:1px solid #93c5fd;border-radius:7px;cursor:pointer;color:#1d4ed8">
                            📋 Copy nội dung
                        </button>
                    </div>
                </div>

                <div id="pin-method-note" style="margin-top:12px;padding:10px 14px;background:#ecfdf5;border-radius:8px;border:1px solid #6ee7b7;font-size:13px">
                    ✅ <strong>QR tự động điền</strong>: Quét mã bằng app ngân hàng — số tiền &amp; nội dung điền tự động, sau đó nhấn xác nhận bên dưới.
                </div>

                <form action="<?= BASE_URL ?>/pin-payment/process" method="post" style="margin-top:16px">
                    <?= CsrfHelper::field() ?>
                    <input type="hidden" name="payment_method" id="selected_payment_method" value="qr">
                    <button class="btn btn-primary" style="width:100%;min-height:52px;font-size:16px" type="submit">
                        ✓ Xác nhận đã thanh toán <?= FormatHelper::formatMoney($pinAmount) ?> — Kích hoạt gói
                    </button>
                </form>
            </div>

            <div style="margin-top:12px;padding:12px;background:#f8fafc;border-radius:8px;text-align:center;font-size:12.5px;color:#6b7280">
                🔔 Admin sẽ xác nhận &amp; gửi thông báo kích hoạt gói pin qua <strong>bóng bóng chat</strong>.
            </div>
            <div style="display:flex;gap:10px;margin-top:12px;justify-content:center">
                <a class="btn btn-outline" href="<?= BASE_URL ?>/battery-swap">Đổi gói khác</a>
            </div>
        </section>

        <aside class="card pin-pay-summary">
            <h3 style="margin-top:0">Thông tin gói đăng ký</h3>
            <div class="pin-pay-rows">
                <div><span>Gói cước</span><strong>Gói <?= htmlspecialchars($plan['plan'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <div><span>Khu vực trạm ưu tiên</span><strong><?= htmlspecialchars($plan['location'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                <div><span>Hỗ trợ đổi pin</span><strong>Toàn bộ trạm ESFAST 24/7</strong></div>
                <div><span>Chu kỳ áp dụng</span><strong>Tháng tiếp theo</strong></div>
                <div><span>Thời gian khởi tạo</span><strong><?= htmlspecialchars($plan['updated_at'] ?? date('Y-m-d H:i'), ENT_QUOTES, 'UTF-8') ?></strong></div>
            </div>
            <div style="margin-top:16px;padding:14px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:10px;text-align:center">
                <div class="muted" style="font-size:12px;font-weight:800;letter-spacing:0.5px">SỐ TIỀN THANH TOÁN</div>
                <div style="font-size:28px;font-weight:900;color:#0052cc;margin:4px 0"><?= FormatHelper::formatMoney($pinAmount) ?></div>
                <div class="muted" style="font-size:12px">/ tháng</div>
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
    document.getElementById('selected_payment_method').value = isQr ? 'qr' : 'bank';
    document.getElementById('pin-method-label').textContent = isQr
        ? '📱 Quét mã QR VietQR — Tự động điền thông tin'
        : '🏦 Chuyển khoản ngân hàng — Kèm mã QR đồng bộ';
    document.getElementById('pin-method-note').innerHTML = isQr
        ? '✅ <strong>QR tự động điền</strong>: Quét mã bằng app ngân hàng — số tiền &amp; nội dung điền tự động, sau đó nhấn xác nhận bên dưới.'
        : '🏦 <strong>Chuyển khoản ngân hàng</strong>: Nhập đúng STK, số tiền và nội dung (hoặc quét QR bên cạnh), sau đó nhấn xác nhận bên dưới.';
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
