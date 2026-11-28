<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$defaultAddr = $currentUser['address'] ?? ($showrooms[0]['address'] ?? 'Showroom ESFAST 68 Cầu Giấy, Hà Nội');
$showroomAddr = $showrooms[0]['address'] ?? 'Showroom ESFAST 68 Cầu Giấy, Hà Nội';
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/cart">Giỏ hàng</a> / <span>Đặt cọc &amp; Thanh toán</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn xe &amp; Pin</b></div>
        <div class="step done"><span>✓</span><b>2. Giỏ hàng</b></div>
        <div class="step active"><span>3</span><b>3. Thông tin &amp; Đặt cọc</b></div>
        <div class="step"><span>4</span><b>4. Xác nhận &amp; Theo dõi</b></div>
    </div>

    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Giỏ hàng &amp; Đặt cọc trực tuyến</h2>
            <p class="muted">Hoàn tất thông tin nhận xe và chọn phương thức thanh toán đặt cọc để giữ xe tại Showroom.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/cart">← Sửa giỏ hàng</a>
    </div>

    <form action="<?= BASE_URL ?>/checkout/process" method="post" class="checkout-pro-grid" id="checkoutForm">
        <?= CsrfHelper::field() ?>
        <div style="display:flex;flex-direction:column;gap:18px">
            <!-- SECTION 1: Danh sách xe -->
            <section class="card" style="padding:22px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
                    <div class="co-section-head" style="margin-bottom:0">
                        <span class="co-step-num">1</span>
                        <h3 style="margin:0">Chi tiết phương tiện &amp; Gói pin đặt mua</h3>
                    </div>
                    <span class="status-badge badge-blue"><?= count($cart) ?> dòng xe</span>
                </div>
                <div style="display:flex;flex-direction:column;gap:12px">
                    <?php foreach ($cart as $i):
                        $imgUrl = ProductImageHelper::url($i['name'], $i['image'] ?? null);
                    ?>
                    <div class="co-item-row">
                        <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($i['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <div style="flex:1;min-width:0">
                            <strong style="display:block;font-size:15px"><?= htmlspecialchars($i['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <div class="muted" style="font-size:12.5px">Phiên bản: <?= htmlspecialchars($i['color'], ENT_QUOTES, 'UTF-8') ?> · SL: <strong><?= (int)$i['quantity'] ?></strong></div>
                            <div style="margin-top:6px;display:flex;gap:6px;flex-wrap:wrap">
                                <span class="status-badge badge-blue">🔋 <?= htmlspecialchars($i['batteryLabel'] ?? 'Thuê pin · Hỗ trợ đổi pin', ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="status-badge badge-green">⚡ Hỗ trợ đổi pin</span>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <strong style="font-size:16px;color:#0052cc"><?= FormatHelper::formatMoney((float)$i['price'] * (int)$i['quantity']) ?></strong>
                            <?php if (!empty($i['batteryPrice']) && (float)$i['batteryPrice'] > 0): ?>
                                <div class="muted" style="font-size:11.5px">Đã cộng gói pin +<?= FormatHelper::formatMoney((float)$i['batteryPrice']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- SECTION 2: Thông tin khách hàng + CCCD -->
            <section class="card" style="padding:22px">
                <div class="co-section-head">
                    <span class="co-step-num">2</span>
                    <h3 style="margin:0">Thông tin khách hàng &amp; Chủ xe</h3>
                </div>
                <div class="form-grid">
                    <div class="field">
                        <label>Họ và tên chủ xe *</label>
                        <input required name="full_name" value="<?= htmlspecialchars($currentUser['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Nguyễn Văn A">
                    </div>
                    <div class="field">
                        <label>Số điện thoại liên hệ *</label>
                        <input required name="phone" value="<?= htmlspecialchars($currentUser['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="09xxxxxxxx">
                    </div>
                    <div class="field">
                        <label>Số CCCD / CMND *</label>
                        <input required name="cccd" maxlength="12"
                               value="<?= htmlspecialchars($currentUser['cccd'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="012345678901"
                               style="letter-spacing:1px"
                               pattern="[0-9]{9,12}" title="Nhập 9-12 chữ số CCCD/CMND">
                        <small class="muted" style="font-size:11px">Dùng để xác minh hồ sơ chủ xe &amp; đăng ký sở hữu.</small>
                    </div>
                    <div class="field" style="grid-column:1/-1">
                        <label>Email nhận hóa đơn điện tử &amp; hợp đồng cọc</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($currentUser['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="email@example.com">
                    </div>
                </div>
            </section>

            <!-- SECTION 3: Hình thức nhận xe + Địa chỉ + Ship -->
            <section class="card" style="padding:22px">
                <div class="co-section-head">
                    <span class="co-step-num">3</span>
                    <h3 style="margin:0">Hình thức nhận xe &amp; Bàn giao</h3>
                </div>
                <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px">
                    <label class="payment-option-card" id="card-showroom">
                        <input type="radio" name="delivery_method" value="showroom" checked id="dm_showroom" onchange="toggleDelivery(this.value)">
                        <div>
                            <strong>🏢 Nhận xe tại Showroom ESFAST</strong>
                            <small>Miễn phí kiểm tra xe, hướng dẫn đổi pin và bàn giao hồ sơ đăng ký. <strong style="color:#059669">Miễn phí vận chuyển</strong></small>
                        </div>
                    </label>
                    <label class="payment-option-card" id="card-home">
                        <input type="radio" name="delivery_method" value="home" id="dm_home" onchange="toggleDelivery(this.value)">
                        <div>
                            <strong>🚚 Giao xe tận nhà</strong>
                            <small>Kỹ thuật viên ESFAST giao xe tận nơi và kích hoạt pin tại địa chỉ của bạn. Phí vận chuyển: <strong style="color:#dc2626">15.000đ / km</strong></small>
                        </div>
                    </label>
                </div>

                <!-- Chọn Showroom gần nhất (khi nhận ở showroom) -->
                <div id="showroom-select-box" style="margin-bottom:14px">
                    <label style="font-weight:600;display:block;margin-bottom:6px">📍 Chọn Showroom nhận xe gần nhất</label>
                    <select name="showroom_id" id="showroom_select" style="width:100%;padding:10px 12px;border:1.5px solid #cbd5e1;border-radius:10px;font:inherit;background:#fff"
                            onchange="fillShowroomAddress(this)">
                        <?php if (!empty($showrooms)): ?>
                            <?php foreach ($showrooms as $sr): ?>
                            <option value="<?= (int)$sr['id'] ?>"
                                    data-address="<?= htmlspecialchars($sr['address'] . ', ' . ($sr['city'] ?? 'Hà Nội'), ENT_QUOTES, 'UTF-8') ?>">
                                📍 <?= htmlspecialchars($sr['name'] . ' — ' . $sr['address'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" data-address="Showroom ESFAST 68 Cầu Giấy, Hà Nội">📍 Showroom ESFAST 68 Cầu Giấy, Hà Nội</option>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Địa chỉ giao tận nhà (khi chọn home) -->
                <div id="home-address-box" style="display:none;margin-bottom:14px">
                    <label style="font-weight:600;display:block;margin-bottom:6px">🏠 Địa chỉ giao xe tận nhà *</label>
                    <textarea name="home_address" id="home_address" rows="2"
                              placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành..."
                              style="width:100%;padding:10px 12px;border:1.5px solid #cbd5e1;border-radius:10px;font:inherit;resize:vertical"><?= htmlspecialchars($currentUser['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    <!-- Tính phí ship -->
                    <div style="margin-top:10px;padding:12px 16px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:10px;border:1px solid #bfdbfe">
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
                            <div>
                                <label style="font-weight:600;font-size:13.5px">📏 Nhập khoảng cách từ Showroom đến địa chỉ (km)</label>
                                <div class="muted" style="font-size:12px">Tính từ Showroom <?= htmlspecialchars($showrooms[0]['name'] ?? 'ESFAST', ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px">
                                <input type="number" id="ship_km_input" name="ship_km" min="0" max="200" step="0.5" value="0"
                                       style="width:90px;padding:8px 10px;border:1.5px solid #93c5fd;border-radius:8px;font:inherit;text-align:center;font-size:15px;font-weight:700"
                                       oninput="calcShipFee(this.value)">
                                <span style="font-weight:600;color:#1e40af">km</span>
                            </div>
                        </div>
                        <div id="ship-fee-display" style="margin-top:10px;display:none;padding:10px 14px;background:#fff;border-radius:8px;border:1.5px solid #2563eb">
                            <div style="display:flex;justify-content:space-between;align-items:center">
                                <span style="font-size:13px;color:#374151">🚚 Phí giao tận nhà:</span>
                                <strong style="font-size:17px;color:#0052cc" id="ship-fee-amount">0 đ</strong>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:4px">
                                <span style="font-size:12px;color:#6b7280">Khoảng cách: <span id="ship-km-text">0</span> km × 15.000đ</span>
                                <input type="hidden" name="ship_fee" id="ship_fee_hidden" value="0">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Địa chỉ ẩn chung (gửi lên server) -->
                <input type="hidden" name="shipping_address" id="shipping_address_hidden" value="<?= htmlspecialchars($showroomAddr, ENT_QUOTES, 'UTF-8') ?>">
            </section>

            <!-- SECTION 4: Phương thức thanh toán (chỉ QR + Chuyển khoản) -->
            <section class="card" style="padding:22px">
                <div class="co-section-head">
                    <span class="co-step-num">4</span>
                    <h3 style="margin:0">Phương thức thanh toán đặt cọc (30/70)</h3>
                </div>
                <div class="muted" style="margin-bottom:12px;font-size:13px">
                    💡 Đặt cọc <strong style="color:#0052cc">30%</strong> tổng giá trị đơn — phần còn lại <strong>70%</strong> thanh toán khi nhận xe.
                </div>
                <div style="display:flex;flex-direction:column;gap:10px">
                    <label class="payment-option-card" id="pay-card-qr">
                        <input type="radio" name="payment_method" value="vnpay_qr" checked onchange="showPaymentInfo('qr')">
                        <div>
                            <strong>📱 Quét mã QR (Khuyên dùng)</strong>
                            <small>Quét mã QR cố định để chuyển khoản ngay. Hệ thống xác nhận tự động khi admin duyệt.</small>
                        </div>
                    </label>
                    <label class="payment-option-card" id="pay-card-bank">
                        <input type="radio" name="payment_method" value="bank_transfer" onchange="showPaymentInfo('bank')">
                        <div>
                            <strong>🏦 Chuyển khoản ngân hàng</strong>
                            <small>Chuyển khoản thủ công theo thông tin tài khoản bên dưới.</small>
                        </div>
                    </label>
                </div>

                <!-- Panel QR cố định -->
                <div id="payment-panel-qr" style="margin-top:16px">
                    <div class="deposit-qr-panel">
                        <div class="deposit-qr-box">
                            <!-- QR VietQR cố định: Đinh Tiến Đức - 099999999 - MB -->
                            <img src="https://img.vietqr.io/image/MB-099999999-compact2.png?amount=&addInfo=ESFAST-DAT-COC&accountName=DINH+TIEN+DUC"
                                 alt="QR Thanh toán ESFAST"
                                 style="width:140px;height:140px;border-radius:10px;border:2px solid #2563eb;background:#fff"
                                 onerror="this.onerror=null;this.src='<?= ASSETS_URL ?>/images/qr_fallback.png'">
                            <small>VietQR · MBBank</small>
                        </div>
                        <div class="bank-transfer-box" style="flex:1;margin:0">
                            <div style="font-size:12px;font-weight:800;color:#0052cc;letter-spacing:0.6px;text-transform:uppercase">MBBank — Tài khoản nhận cọc</div>
                            <p style="margin:8px 0 4px">Chủ tài khoản: <strong><?= htmlspecialchars(defined('MB_BANK_OWNER') ? MB_BANK_OWNER : 'ĐINH TIẾN ĐỨC', ENT_QUOTES, 'UTF-8') ?></strong></p>
                            <p style="margin:4px 0">Số tài khoản: <strong style="font-size:19px;color:#0f172a;letter-spacing:2px"><?= htmlspecialchars(MB_BANK_ACCOUNT, ENT_QUOTES, 'UTF-8') ?></strong></p>
                            <p style="margin:4px 0">Ngân hàng: <strong><?= htmlspecialchars(MB_BANK_NAME, ENT_QUOTES, 'UTF-8') ?></strong></p>
                            <p style="margin:6px 0 0">Nội dung CK: <strong style="color:#dc2626;font-size:15px;background:#fee2e2;padding:3px 8px;border-radius:6px">ESFAST-COC-[MÃ ĐƠN]</strong></p>
                            <p style="margin:4px 0 0"><small class="muted">Mã đơn sẽ hiển thị sau khi đặt cọc thành công.</small></p>
                        </div>
                    </div>
                </div>

                <!-- Panel Chuyển khoản thủ công -->
                <div id="payment-panel-bank" style="margin-top:16px;display:none">
                    <div class="bank-transfer-box">
                        <div style="font-size:12px;font-weight:800;color:#0052cc;letter-spacing:0.6px;text-transform:uppercase">Thông tin chuyển khoản ngân hàng</div>
                        <p style="margin:8px 0 4px">Ngân hàng: <strong><?= htmlspecialchars(MB_BANK_NAME, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0">Chủ TK: <strong><?= htmlspecialchars(defined('MB_BANK_OWNER') ? MB_BANK_OWNER : 'ĐINH TIẾN ĐỨC', ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:4px 0">Số TK: <strong style="font-size:19px;color:#0f172a;letter-spacing:2px"><?= htmlspecialchars(MB_BANK_ACCOUNT, ENT_QUOTES, 'UTF-8') ?></strong></p>
                        <p style="margin:6px 0 0">Nội dung CK: <strong style="color:#dc2626;background:#fee2e2;padding:3px 8px;border-radius:6px">ESFAST-COC-[MÃ ĐƠN]</strong></p>
                    </div>
                    <div style="margin-top:12px;padding:10px 14px;background:#fef3c7;border-radius:8px;border:1px solid #fcd34d;font-size:13px">
                        ⚠️ <strong>Sau khi chuyển khoản</strong>, nhấn nút xác nhận ở bước tiếp theo để Admin kiểm tra và duyệt đơn.
                    </div>
                </div>

                <div class="field" style="margin-top:14px">
                    <label>Ghi chú đơn hàng (tùy chọn)</label>
                    <textarea name="notes" placeholder="Thời gian mong muốn nhận xe, yêu cầu lắp pin ngoài hoặc xuất hóa đơn công ty..."></textarea>
                </div>
            </section>
        </div>

        <!-- SIDEBAR: Tóm tắt đơn hàng -->
        <aside class="card checkout-sticky-summary">
            <h3 style="margin-top:0">Tóm tắt đơn hàng</h3>
            <div class="checkout-sum-rows">
                <div><span>Tạm tính xe &amp; pin</span><strong><?= FormatHelper::formatMoney($subtotal) ?></strong></div>
                <div>
                    <span>Giảm giá<?= $appliedVoucher ? ' (' . htmlspecialchars($appliedVoucher['code'], ENT_QUOTES, 'UTF-8') . ')' : '' ?></span>
                    <strong style="color:#059669">-<?= FormatHelper::formatMoney($discount) ?></strong>
                </div>
                <div id="summary-ship-row" style="display:none">
                    <span>🚚 Phí giao tận nhà (<span id="sum-km">0</span> km)</span>
                    <strong style="color:#dc2626" id="sum-ship-fee">0 đ</strong>
                </div>
                <div><span>Hỗ trợ đổi pin 24/7</span><strong style="color:#059669">Đã kích hoạt</strong></div>
                <hr>
                <div class="total-line"><span>Tổng giá trị đơn hàng</span><strong style="color:#0052cc" id="sum-total"><?= FormatHelper::formatMoney($total) ?></strong></div>
            </div>

            <div class="deposit-highlight-box">
                <small>SỐ TIỀN ĐẶT CỌC 30% CẦN THANH TOÁN NGAY</small>
                <strong id="sum-deposit"><?= FormatHelper::formatMoney($deposit) ?></strong>
                <span>Phần còn lại 70% khi nhận xe: <strong id="sum-remaining"><?= FormatHelper::formatMoney($remaining) ?></strong></span>
            </div>

            <button class="btn btn-primary" style="width:100%;min-height:48px;font-size:15px" type="submit">
                TIẾN HÀNH ĐẶT CỌC →
            </button>
            <a class="btn btn-outline btn-sm" style="width:100%;margin-top:8px" href="<?= BASE_URL ?>/cart">← Quay lại giỏ hàng</a>

            <div class="co-guarantee-note">
                <span>🛡️</span>
                <small>Cam kết hoàn tiền cọc 100% nếu xe giao không đúng thông số hoặc chậm tiến độ cam kết của Showroom ESFAST.</small>
            </div>
        </aside>
    </form>
</div>

<script>
var BASE_TOTAL = <?= (float)$total ?>;
var BASE_DEPOSIT = <?= (float)$deposit ?>;
var BASE_REMAINING = <?= (float)$remaining ?>;
var SHIP_RATE = 15000;

function formatMoney(n) {
    return new Intl.NumberFormat('vi-VN', {style:'currency', currency:'VND'}).format(n);
}

function toggleDelivery(val) {
    var showroomBox = document.getElementById('showroom-select-box');
    var homeBox = document.getElementById('home-address-box');
    var shipRow = document.getElementById('summary-ship-row');
    var shippingHidden = document.getElementById('shipping_address_hidden');
    var homeAddr = document.getElementById('home_address');

    if (val === 'home') {
        showroomBox.style.display = 'none';
        homeBox.style.display = 'block';
        // Reset ship fee
        calcShipFee(document.getElementById('ship_km_input').value);
    } else {
        homeBox.style.display = 'none';
        showroomBox.style.display = 'block';
        shipRow.style.display = 'none';
        // Fill showroom address
        var sel = document.getElementById('showroom_select');
        if (sel && sel.options.length > 0) {
            shippingHidden.value = sel.options[sel.selectedIndex].getAttribute('data-address') || '';
        }
        // Reset ship
        document.getElementById('ship_fee_hidden').value = 0;
        updateSummary(0);
    }
}

function fillShowroomAddress(sel) {
    var addr = sel.options[sel.selectedIndex].getAttribute('data-address') || '';
    document.getElementById('shipping_address_hidden').value = addr;
}

function calcShipFee(km) {
    km = parseFloat(km) || 0;
    var fee = Math.ceil(km) * SHIP_RATE;
    var feeDisplay = document.getElementById('ship-fee-display');
    var feeAmount = document.getElementById('ship-fee-amount');
    var kmText = document.getElementById('ship-km-text');
    var feeHidden = document.getElementById('ship_fee_hidden');
    var homeAddr = document.getElementById('home_address');
    var shippingHidden = document.getElementById('shipping_address_hidden');

    if (km > 0) {
        feeDisplay.style.display = 'block';
        feeAmount.textContent = formatMoney(fee);
        kmText.textContent = km;
        feeHidden.value = fee;
    } else {
        feeDisplay.style.display = 'none';
        feeHidden.value = 0;
    }

    // Update shipping_address with home address
    shippingHidden.value = homeAddr ? homeAddr.value : '';

    updateSummary(km > 0 ? fee : 0);
}

function updateSummary(shipFee) {
    var newTotal = BASE_TOTAL + shipFee;
    var newDeposit = Math.ceil(newTotal * 0.3);
    var newRemaining = newTotal - newDeposit;

    var km = parseFloat(document.getElementById('ship_km_input').value) || 0;
    var shipRow = document.getElementById('summary-ship-row');

    if (shipFee > 0) {
        shipRow.style.display = 'flex';
        document.getElementById('sum-km').textContent = km;
        document.getElementById('sum-ship-fee').textContent = formatMoney(shipFee);
    } else {
        shipRow.style.display = 'none';
    }

    document.getElementById('sum-total').textContent = formatMoney(newTotal);
    document.getElementById('sum-deposit').textContent = formatMoney(newDeposit);
    document.getElementById('sum-remaining').textContent = formatMoney(newRemaining);
}

function showPaymentInfo(type) {
    document.getElementById('payment-panel-qr').style.display = type === 'qr' ? 'block' : 'none';
    document.getElementById('payment-panel-bank').style.display = type === 'bank' ? 'block' : 'none';
}

// Khởi tạo khi load
document.addEventListener('DOMContentLoaded', function() {
    // Fill showroom address mặc định
    var sel = document.getElementById('showroom_select');
    if (sel && sel.options.length > 0) {
        document.getElementById('shipping_address_hidden').value = sel.options[0].getAttribute('data-address') || '';
    }

    // Sync home_address -> shipping_address_hidden khi gõ
    var homeAddr = document.getElementById('home_address');
    if (homeAddr) {
        homeAddr.addEventListener('input', function() {
            var dm = document.querySelector('input[name="delivery_method"]:checked');
            if (dm && dm.value === 'home') {
                document.getElementById('shipping_address_hidden').value = this.value;
            }
        });
    }
});
</script>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
