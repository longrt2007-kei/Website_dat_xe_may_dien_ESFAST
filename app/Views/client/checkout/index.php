<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$showroomAddr = $showrooms[0]['address'] ?? 'Tòa nhà ESFAST Tower, 68 Cầu Giấy, Hà Nội';
$bankOwner    = defined('MB_BANK_OWNER') ? MB_BANK_OWNER : 'ĐINH TIẾN ĐỨC';
$bankAccount  = defined('MB_BANK_ACCOUNT') ? MB_BANK_ACCOUNT : '099999999';
$bankName     = defined('MB_BANK_NAME') ? MB_BANK_NAME : 'MBBank';
$orderCodeRef = $orderCodePreview ?? ('ESF-' . date('Ymd') . '-0001');
$transferCode = 'ESFAST-COC-' . strtoupper($orderCodeRef);

// Bảo đảm luôn hiển thị đúng 30% của 100% đơn hàng
$total100     = (float)$total;
$deposit30    = (float)ceil($total100 * 0.30);
$remaining70  = max(0.0, $total100 - $deposit30);

$qrInitialUrl = 'https://img.vietqr.io/image/MB-' . rawurlencode($bankAccount) . '-compact2.png'
    . '?amount=' . (int)$deposit30
    . '&addInfo=' . rawurlencode($transferCode)
    . '&accountName=' . rawurlencode($bankOwner);

// Gắn tọa độ cho từng Showroom từ DB
$showroomCoords = static function (array $sr): array {
    $haystack = mb_strtolower(($sr['name'] ?? '') . ' ' . ($sr['address'] ?? '') . ' ' . ($sr['city'] ?? ''), 'UTF-8');
    if (str_contains($haystack, 'hồ chí minh') || str_contains($haystack, 'quận 1') || str_contains($haystack, 'lê lợi')) {
        return [10.7731, 106.7011, 'TP. Hồ Chí Minh'];
    }
    if (str_contains($haystack, 'đà nẵng') || str_contains($haystack, 'hải châu') || str_contains($haystack, 'nguyễn văn linh')) {
        return [16.0604, 108.2127, 'Đà Nẵng'];
    }
    return [21.0338, 105.7977, 'Hà Nội'];
};
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/cart">Giỏ hàng</a> / <span>Đặt cọc &amp; Thanh toán</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn xe &amp; Pin</b></div>
        <div class="step done"><span>✓</span><b>2. Giỏ hàng</b></div>
        <div class="step active"><span>3</span><b>3. Thông tin &amp; Đặt cọc 30%</b></div>
        <div class="step"><span>4</span><b>4. Xác nhận &amp; Theo dõi</b></div>
    </div>

    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Thanh toán &amp; Đặt cọc trực tuyến (30/70)</h2>
            <p class="muted">Hoàn tất thông tin nhận xe, hệ thống tự động tính phí ship theo địa chỉ và hiển thị mã QR đặt cọc 30%.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/cart">← Sửa giỏ hàng</a>
    </div>

    <form action="<?= BASE_URL ?>/checkout/process" method="post" class="checkout-pro-grid" id="checkoutForm">
        <?= CsrfHelper::field() ?>
        <input type="hidden" name="order_code_preview" value="<?= htmlspecialchars($orderCodeRef, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="confirm_paid" id="confirm_paid_input" value="0">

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
                               value="<?= htmlspecialchars(($currentUser['cccd'] ?? '') ?: '012345678901', ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="012345678901"
                               style="letter-spacing:1px"
                               pattern="[0-9]{9,12}" title="Nhập 9-12 chữ số CCCD/CMND">
                        <small class="muted" style="font-size:11px">Đang điền CCCD mẫu để thử thanh toán; bạn có thể chỉnh sửa trước khi xác nhận.</small>
                    </div>
                    <div class="field">
                        <label>Email nhận hóa đơn điện tử &amp; hợp đồng cọc</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($currentUser['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="email@example.com">
                    </div>
                </div>
            </section>

            <!-- SECTION 3: Hình thức nhận xe + Chọn địa chỉ tự tính khoảng cách & ship -->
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
                            <small>Chọn địa chỉ nhận xe — hệ thống tự động tính khoảng cách từ Showroom và phí vận chuyển (<strong style="color:#dc2626">15.000đ / km</strong>).</small>
                        </div>
                    </label>
                </div>

                <!-- Chọn Showroom gần nhất -->
                <div id="showroom-select-box" style="margin-bottom:14px">
                    <label id="showroom-select-label" style="font-weight:600;display:block;margin-bottom:6px">📍 Chọn Showroom nhận xe gần nhất</label>
                    <select name="showroom_id" id="showroom_select"
                            style="width:100%;padding:10px 12px;border:1.5px solid #cbd5e1;border-radius:10px;font:inherit;background:#fff"
                            onchange="onShowroomChanged()">
                        <?php if (!empty($showrooms)): ?>
                            <?php foreach ($showrooms as $sr):
                                [$sLat, $sLng, $sCity] = $showroomCoords($sr);
                                $fullSrAddr = trim($sr['address'] . ', ' . ($sr['city'] ?? $sCity), ', ');
                            ?>
                            <option value="<?= (int)$sr['id'] ?>"
                                    data-name="<?= htmlspecialchars($sr['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-address="<?= htmlspecialchars($fullSrAddr, ENT_QUOTES, 'UTF-8') ?>"
                                    data-city="<?= htmlspecialchars($sCity, ENT_QUOTES, 'UTF-8') ?>"
                                    data-lat="<?= $sLat ?>"
                                    data-lng="<?= $sLng ?>">
                                📍 <?= htmlspecialchars($sr['name'] . ' — ' . $fullSrAddr, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" data-name="Showroom ESFAST Cầu Giấy" data-address="68 Cầu Giấy, Hà Nội" data-city="Hà Nội" data-lat="21.0338" data-lng="105.7977">
                                📍 Showroom ESFAST 68 Cầu Giấy, Hà Nội
                            </option>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Chọn & nhập địa chỉ giao tận nhà (tự động tính khoảng cách & phí ship) -->
                <div id="home-address-box" style="display:none;margin-bottom:14px">
                    <div style="padding:16px;background:#f8fafc;border:1.5px solid #cbd5e1;border-radius:12px">
                        <div style="font-weight:700;color:#0f172a;margin-bottom:10px">🏠 Chọn địa chỉ giao xe tận nhà *</div>
                        <div class="form-grid">
                            <div class="field">
                                <label>Tỉnh / Thành phố *</label>
                                <select name="home_province" id="addr_province" onchange="onProvinceChange()">
                                    <option value="">-- Chọn Tỉnh / Thành phố --</option>
                                </select>
                            </div>
                            <div class="field">
                                <label>Quận / Huyện / Thị xã *</label>
                                <select name="home_district" id="addr_district" onchange="scheduleAutoDistance(true)">
                                    <option value="">-- Chọn Quận / Huyện --</option>
                                </select>
                            </div>
                            <div class="field" style="grid-column:1/-1">
                                <label>Số nhà, tên đường, phường/xã *</label>
                                <input type="text" name="home_address_detail" id="home_address_detail"
                                       value="<?= htmlspecialchars($currentUser['address'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                       placeholder="Ví dụ: Số 120 Xuân Thủy, Dịch Vọng Hậu..."
                                       oninput="scheduleAutoDistance(false)"
                                       onblur="scheduleAutoDistance(true)">
                                <small class="muted" style="font-size:11.5px">Nhập xong địa chỉ, hệ thống tự động tính khoảng cách (km) và tiền ship từ Showroom gần nhất.</small>
                            </div>
                        </div>

                        <!-- Kết quả tự tính khoảng cách + tiền ship -->
                        <div id="ship-auto-card" style="margin-top:12px;padding:14px 16px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:10px;border:1.5px solid #93c5fd">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
                                <div>
                                    <div id="ship-calc-status" style="font-size:13px;font-weight:700;color:#1e40af">
                                        📍 Chọn Tỉnh/Thành, Quận/Huyện và nhập địa chỉ để tự động tính khoảng cách
                                    </div>
                                    <div id="ship-route-text" class="muted" style="font-size:12px;margin-top:3px"></div>
                                </div>
                                <div style="text-align:right">
                                    <div style="font-size:12px;color:#475569">Khoảng cách: <strong id="ship-km-text" style="color:#0f172a">0 km</strong></div>
                                    <div style="font-size:18px;font-weight:800;color:#0052cc" id="ship-fee-amount">0 ₫</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hidden fields gửi lên server -->
                <input type="hidden" name="ship_km" id="ship_km_hidden" value="0">
                <input type="hidden" name="ship_fee" id="ship_fee_hidden" value="0">
                <input type="hidden" name="shipping_address" id="shipping_address_hidden" value="<?= htmlspecialchars($showroomAddr, ENT_QUOTES, 'UTF-8') ?>">
            </section>

            <!-- SECTION 4: Phương thức thanh toán đồng bộ 2 phương thức đều có QR & nút xác nhận -->
            <section class="card" style="padding:22px">
                <div class="co-section-head">
                    <span class="co-step-num">4</span>
                    <h3 style="margin:0">Phương thức thanh toán đặt cọc (30/70)</h3>
                </div>

                <!-- Bảng tóm tắt tỷ lệ 30% / 70% của 100% đơn -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px;margin-bottom:14px;padding:12px 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px">
                    <div>
                        <small class="muted" style="display:block;font-size:11.5px;font-weight:700">100% TỔNG ĐƠN HÀNG</small>
                        <strong id="pay-box-total" style="font-size:16px;color:#0f172a"><?= FormatHelper::formatMoney($total100) ?></strong>
                    </div>
                    <div>
                        <small style="display:block;font-size:11.5px;font-weight:800;color:#0052cc">ĐẶT CỌC NGAY (30%)</small>
                        <strong id="pay-box-deposit" style="font-size:18px;color:#0052cc"><?= FormatHelper::formatMoney($deposit30) ?></strong>
                    </div>
                    <div>
                        <small class="muted" style="display:block;font-size:11.5px;font-weight:700">CÒN LẠI KHI NHẬN XE (70%)</small>
                        <strong id="pay-box-remaining" style="font-size:16px;color:#059669"><?= FormatHelper::formatMoney($remaining70) ?></strong>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:10px">
                    <label class="payment-option-card" id="pay-card-qr">
                        <input type="radio" name="payment_method" value="vnpay_qr" checked onchange="showPaymentInfo('qr')">
                        <div>
                            <strong>📱 Quét mã QR (VietQR)</strong>
                            <small>Quét mã QR để điền tự động số tiền cọc 30% và nội dung đơn.</small>
                        </div>
                    </label>
                    <label class="payment-option-card" id="pay-card-bank">
                        <input type="radio" name="payment_method" value="bank_transfer" onchange="showPaymentInfo('bank')">
                        <div>
                            <strong>🏦 Chuyển khoản ngân hàng</strong>
                            <small>Chuyển khoản qua số tài khoản hoặc quét mã QR đồng bộ bên dưới.</small>
                        </div>
                    </label>
                </div>

                <!-- Khung thanh toán đồng bộ cho CẢ 2 phương thức (luôn hiển thị QR + thông tin CK + nút xác nhận) -->
                <div id="payment-sync-panel" style="margin-top:16px;padding:18px;border:1.5px solid #bfdbfe;border-radius:14px;background:#f8fbff">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px">
                        <span id="pay-method-badge" class="status-badge badge-blue">📱 Quét mã QR VietQR — Tự động điền số tiền 30%</span>
                        <span class="status-badge badge-amber">Mã giao dịch: <?= htmlspecialchars($transferCode, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <div class="deposit-qr-panel">
                        <div class="deposit-qr-box" style="text-align:center;background:#fff">
                            <img id="checkout-qr-img"
                                 src="<?= htmlspecialchars($qrInitialUrl, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="QR Thanh toán cọc 30% ESFAST"
                                 style="width:160px;height:160px;border-radius:10px;border:2px solid #2563eb;background:#fff;display:block;margin:0 auto"
                                 onload="this.style.display='block';document.getElementById('checkout-qr-fallback').style.display='none'"
                                 onerror="this.style.display='none';document.getElementById('checkout-qr-fallback').style.display='flex'">
                            <div id="checkout-qr-fallback" style="display:none;width:160px;height:160px;background:#0f172a;border-radius:10px;color:#fff;font-size:12px;flex-direction:column;align-items:center;justify-content:center;padding:10px;margin:0 auto">
                                <strong style="font-size:14px;color:#60a5fa">VietQR <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></strong>
                                <span style="margin-top:6px">STK: <?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></span>
                                <span id="qr-fallback-amount" style="margin-top:4px;color:#34d399;font-weight:700"><?= FormatHelper::formatMoney($deposit30) ?></span>
                            </div>
                            <small style="display:block;margin-top:6px">VietQR · <?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></small>
                        </div>

                        <div class="bank-transfer-box" style="flex:1;margin:0">
                            <div style="font-size:12px;font-weight:800;color:#0052cc;letter-spacing:0.6px;text-transform:uppercase"><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?> — Tài khoản nhận cọc 30%</div>
                            <p style="margin:8px 0 4px">Chủ tài khoản: <strong><?= htmlspecialchars($bankOwner, ENT_QUOTES, 'UTF-8') ?></strong></p>
                            <p style="margin:4px 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                                Số tài khoản: <strong style="font-size:18px;color:#0f172a;letter-spacing:1.5px"><?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?></strong>
                                <button type="button" onclick="copyText('<?= htmlspecialchars($bankAccount, ENT_QUOTES, 'UTF-8') ?>')"
                                        style="padding:3px 9px;font-size:11.5px;background:#fff;border:1px solid #93c5fd;border-radius:6px;cursor:pointer;color:#1d4ed8">📋 Copy STK</button>
                            </p>
                            <p style="margin:4px 0">Ngân hàng: <strong><?= htmlspecialchars($bankName, ENT_QUOTES, 'UTF-8') ?></strong></p>
                            <p style="margin:4px 0">Số tiền đặt cọc (30%): <strong id="qr-deposit-text" style="font-size:18px;color:#0052cc"><?= FormatHelper::formatMoney($deposit30) ?></strong></p>
                            <p style="margin:6px 0 0;display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                                Nội dung CK: <strong style="color:#dc2626;font-size:14.5px;background:#fee2e2;padding:3px 8px;border-radius:6px"><?= htmlspecialchars($transferCode, ENT_QUOTES, 'UTF-8') ?></strong>
                                <button type="button" onclick="copyText('<?= htmlspecialchars($transferCode, ENT_QUOTES, 'UTF-8') ?>')"
                                        style="padding:3px 9px;font-size:11.5px;background:#fff;border:1px solid #fca5a5;border-radius:6px;cursor:pointer;color:#b91c1c">📋 Copy nội dung</button>
                            </p>
                        </div>
                    </div>

                    <div id="pay-method-note" style="margin-top:12px;padding:10px 14px;background:#ecfdf5;border-radius:8px;border:1px solid #6ee7b7;font-size:13px">
                        ✅ <strong>Quét mã QR hoặc chuyển khoản</strong> đúng số tiền <strong id="note-deposit-amount"><?= FormatHelper::formatMoney($deposit30) ?></strong>, sau đó nhấn nút <strong>Xác nhận thanh toán</strong> bên dưới để Admin duyệt đơn.
                    </div>

                    <button type="button" onclick="submitWithPaymentConfirm(true)"
                            class="btn btn-primary"
                            style="width:100%;min-height:48px;font-size:15px;margin-top:14px;border-radius:11px">
                        ✓ Xác nhận đã thanh toán cọc 30% (<span id="btn-confirm-deposit-amt"><?= FormatHelper::formatMoney($deposit30) ?></span>)
                    </button>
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
                    <span>🚚 Phí ship (<span id="sum-km">0</span> km)</span>
                    <strong style="color:#dc2626" id="sum-ship-fee">0 ₫</strong>
                </div>
                <div><span>Hỗ trợ đổi pin 24/7</span><strong style="color:#059669">Đã kích hoạt</strong></div>
                <hr>
                <div class="total-line"><span>Tổng giá trị đơn (100%)</span><strong style="color:#0052cc" id="sum-total"><?= FormatHelper::formatMoney($total100) ?></strong></div>
            </div>

            <div class="deposit-highlight-box">
                <small>SỐ TIỀN ĐẶT CỌC 30% (CỦA 100% ĐƠN)</small>
                <strong id="sum-deposit"><?= FormatHelper::formatMoney($deposit30) ?></strong>
                <span>Phần còn lại 70% khi nhận xe: <strong id="sum-remaining"><?= FormatHelper::formatMoney($remaining70) ?></strong></span>
            </div>

            <button class="btn btn-primary" style="width:100%;min-height:48px;font-size:15px" type="submit" onclick="document.getElementById('confirm_paid_input').value='0'">
                ✓ Xác nhận đặt cọc 30% (<span id="sidebar-deposit-btn"><?= FormatHelper::formatMoney($deposit30) ?></span>) →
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
var BASE_TOTAL = <?= (float)$total100 ?>;
var SHIP_RATE = <?= (int)(defined('SHIP_RATE_PER_KM') ? SHIP_RATE_PER_KM : 15000) ?>;
var BANK_ACCOUNT = <?= json_encode($bankAccount) ?>;
var BANK_OWNER = <?= json_encode($bankOwner) ?>;
var TRANSFER_CODE = <?= json_encode($transferCode) ?>;
var geocodeTimer = null;
var lastGeocodeKey = '';

// Dữ liệu tọa độ Tỉnh/TP & Quận/Huyện Việt Nam (đảm bảo tính chính xác cả khi offline)
var VN_LOCATIONS = {
    'Hà Nội': {
        lat: 21.0285, lng: 105.8542, nearestCity: 'Hà Nội',
        districts: {
            'Quận Cầu Giấy': [21.0338, 105.7977],
            'Quận Ba Đình': [21.0358, 105.8260],
            'Quận Đống Đa': [21.0160, 105.8272],
            'Quận Hoàn Kiếm': [21.0289, 105.8525],
            'Quận Hai Bà Trưng': [21.0076, 105.8569],
            'Quận Thanh Xuân': [20.9954, 105.8124],
            'Quận Tây Hồ': [21.0695, 105.8202],
            'Quận Hoàng Mai': [20.9749, 105.8547],
            'Quận Long Biên': [21.0453, 105.8931],
            'Quận Nam Từ Liêm': [21.0155, 105.7609],
            'Quận Bắc Từ Liêm': [21.0664, 105.7652],
            'Quận Hà Đông': [20.9714, 105.7788],
            'Huyện Gia Lâm': [21.0226, 105.9481],
            'Huyện Đông Anh': [21.1376, 105.8477],
            'Huyện Thanh Trì': [20.9383, 105.8447],
            'Huyện Hoài Đức': [21.0575, 105.7103],
            'Huyện Đan Phượng': [21.0938, 105.6673],
            'Huyện Sóc Sơn': [21.2584, 105.8478],
            'Huyện Thường Tín': [20.8693, 105.8628],
            'Thị xã Sơn Tây': [21.1388, 105.5050]
        }
    },
    'TP. Hồ Chí Minh': {
        lat: 10.7769, lng: 106.7009, nearestCity: 'TP. Hồ Chí Minh',
        districts: {
            'Quận 1': [10.7756, 106.7019],
            'Quận 3': [10.7844, 106.6844],
            'Quận 4': [10.7578, 106.7013],
            'Quận 5': [10.7540, 106.6634],
            'Quận 6': [10.7481, 106.6352],
            'Quận 7': [10.7340, 106.7218],
            'Quận 8': [10.7241, 106.6286],
            'Quận 10': [10.7746, 106.6679],
            'Quận 11': [10.7629, 106.6501],
            'Quận 12': [10.8671, 106.6413],
            'Quận Bình Thạnh': [10.8106, 106.7091],
            'Quận Phú Nhuận': [10.7992, 106.6803],
            'Quận Gò Vấp': [10.8387, 106.6653],
            'Quận Tân Bình': [10.8015, 106.6526],
            'Quận Tân Phú': [10.7901, 106.6282],
            'Quận Bình Tân': [10.7652, 106.6038],
            'TP. Thủ Đức': [10.8494, 106.7537],
            'Huyện Bình Chánh': [10.6874, 106.5939],
            'Huyện Hóc Môn': [10.8861, 106.5923],
            'Huyện Nhà Bè': [10.6953, 106.7049]
        }
    },
    'Đà Nẵng': {
        lat: 16.0544, lng: 108.2022, nearestCity: 'Đà Nẵng',
        districts: {
            'Quận Hải Châu': [16.0604, 108.2127],
            'Quận Thanh Khê': [16.0642, 108.1869],
            'Quận Sơn Trà': [16.0913, 108.2489],
            'Quận Ngũ Hành Sơn': [16.0048, 108.2504],
            'Quận Liên Chiểu': [16.0825, 108.1337],
            'Quận Cẩm Lệ': [16.0124, 108.1984],
            'Huyện Hòa Vang': [16.0156, 108.0558]
        }
    },
    'Bắc Ninh': { lat: 21.1861, lng: 106.0763, nearestCity: 'Hà Nội', districts: {'TP. Bắc Ninh': [21.1861, 106.0763], 'TP. Từ Sơn': [21.1167, 105.9592], 'Huyện Yên Phong': [21.1986, 105.9531]} },
    'Hưng Yên': { lat: 20.6464, lng: 106.0511, nearestCity: 'Hà Nội', districts: {'TP. Hưng Yên': [20.6464, 106.0511], 'Huyện Văn Giang (Ecopark)': [20.9469, 105.9327], 'TX. Mỹ Hào': [20.9333, 106.1000]} },
    'Hải Phòng': { lat: 20.8449, lng: 106.6881, nearestCity: 'Hà Nội', districts: {'Quận Hồng Bàng': [20.8588, 106.6780], 'Quận Ngô Quyền': [20.8508, 106.7041], 'Quận Lê Chân': [20.8384, 106.6725], 'Quận Hải An': [20.8323, 106.7366]} },
    'Hải Dương': { lat: 20.9373, lng: 106.3146, nearestCity: 'Hà Nội', districts: {'TP. Hải Dương': [20.9373, 106.3146], 'TP. Chí Linh': [21.1157, 106.3924]} },
    'Vĩnh Phúc': { lat: 21.3089, lng: 105.6049, nearestCity: 'Hà Nội', districts: {'TP. Vĩnh Yên': [21.3089, 105.6049], 'TP. Phúc Yên': [21.2367, 105.7042]} },
    'Hà Nam': { lat: 20.5453, lng: 105.9122, nearestCity: 'Hà Nội', districts: {'TP. Phủ Lý': [20.5453, 105.9122]} },
    'Nam Định': { lat: 20.4388, lng: 106.1621, nearestCity: 'Hà Nội', districts: {'TP. Nam Định': [20.4388, 106.1621]} },
    'Ninh Bình': { lat: 20.2506, lng: 105.9745, nearestCity: 'Hà Nội', districts: {'TP. Ninh Bình': [20.2506, 105.9745]} },
    'Thái Nguyên': { lat: 21.5942, lng: 105.8482, nearestCity: 'Hà Nội', districts: {'TP. Thái Nguyên': [21.5942, 105.8482]} },
    'Quảng Ninh': { lat: 20.9714, lng: 107.0448, nearestCity: 'Hà Nội', districts: {'TP. Hạ Long': [20.9714, 107.0448], 'TP. Cẩm Phả': [21.0110, 107.2747]} },
    'Thanh Hóa': { lat: 19.8067, lng: 105.7852, nearestCity: 'Hà Nội', districts: {'TP. Thanh Hóa': [19.8067, 105.7852]} },
    'Thừa Thiên Huế': { lat: 16.4637, lng: 107.5909, nearestCity: 'Đà Nẵng', districts: {'TP. Huế': [16.4637, 107.5909]} },
    'Quảng Nam': { lat: 15.8801, lng: 108.3380, nearestCity: 'Đà Nẵng', districts: {'TP. Hội An': [15.8801, 108.3380], 'TP. Tam Kỳ': [15.5736, 108.4740]} },
    'Bình Dương': { lat: 10.9804, lng: 106.6519, nearestCity: 'TP. Hồ Chí Minh', districts: {'TP. Thủ Dầu Một': [10.9804, 106.6519], 'TP. Thuận An': [10.9163, 106.7042], 'TP. Dĩ An': [10.9069, 106.7694]} },
    'Đồng Nai': { lat: 10.9465, lng: 106.8235, nearestCity: 'TP. Hồ Chí Minh', districts: {'TP. Biên Hòa': [10.9465, 106.8235], 'Huyện Long Thành': [10.7850, 106.9522]} },
    'Long An': { lat: 10.5333, lng: 106.4167, nearestCity: 'TP. Hồ Chí Minh', districts: {'TP. Tân An': [10.5333, 106.4167], 'Huyện Đức Hòa': [10.8867, 106.4453]} },
    'Bà Rịa - Vũng Tàu': { lat: 10.3460, lng: 107.0843, nearestCity: 'TP. Hồ Chí Minh', districts: {'TP. Vũng Tàu': [10.3460, 107.0843], 'TP. Bà Rịa': [10.4962, 107.1684]} },
    'Cần Thơ': { lat: 10.0452, lng: 105.7469, nearestCity: 'TP. Hồ Chí Minh', districts: {'Quận Ninh Kiều': [10.0309, 105.7745], 'Quận Cái Răng': [10.0029, 105.7495]} }
};

function formatMoney(n) {
    return new Intl.NumberFormat('vi-VN', {style:'currency', currency:'VND'}).format(Math.round(n));
}

function haversineKm(lat1, lng1, lat2, lng2) {
    var R = 6371;
    var dLat = (lat2 - lat1) * Math.PI / 180;
    var dLng = (lng2 - lng1) * Math.PI / 180;
    var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLng/2) * Math.sin(dLng/2);
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function initAddressDropdowns() {
    var provSel = document.getElementById('addr_province');
    if (!provSel) return;
    Object.keys(VN_LOCATIONS).forEach(function(prov) {
        var opt = document.createElement('option');
        opt.value = prov;
        opt.textContent = prov;
        provSel.appendChild(opt);
    });
    provSel.value = 'Hà Nội';
    populateDistricts('Hà Nội');
}

function populateDistricts(prov) {
    var distSel = document.getElementById('addr_district');
    if (!distSel) return;
    distSel.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';
    var data = VN_LOCATIONS[prov];
    if (data && data.districts) {
        Object.keys(data.districts).forEach(function(d) {
            var opt = document.createElement('option');
            opt.value = d;
            opt.textContent = d;
            distSel.appendChild(opt);
        });
    }
    var other = document.createElement('option');
    other.value = 'Khác';
    other.textContent = 'Khu vực khác trong tỉnh/thành';
    distSel.appendChild(other);
}

function autoSelectNearestShowroom(prov) {
    var data = VN_LOCATIONS[prov];
    var srSel = document.getElementById('showroom_select');
    if (!data || !srSel) return;
    var bestIdx = 0;
    var bestDist = Infinity;
    for (var i = 0; i < srSel.options.length; i++) {
        var sLat = parseFloat(srSel.options[i].getAttribute('data-lat')) || 21.0338;
        var sLng = parseFloat(srSel.options[i].getAttribute('data-lng')) || 105.7977;
        var d = haversineKm(sLat, sLng, data.lat, data.lng);
        if (d < bestDist) {
            bestDist = d;
            bestIdx = i;
        }
    }
    srSel.selectedIndex = bestIdx;
}

function onProvinceChange() {
    var prov = document.getElementById('addr_province').value;
    populateDistricts(prov);
    if (prov) {
        autoSelectNearestShowroom(prov);
    }
    scheduleAutoDistance(true);
}

function onShowroomChanged() {
    var dm = document.querySelector('input[name="delivery_method"]:checked');
    if (dm && dm.value === 'home') {
        scheduleAutoDistance(true);
    } else {
        var sel = document.getElementById('showroom_select');
        if (sel && sel.options.length > 0) {
            document.getElementById('shipping_address_hidden').value = sel.options[sel.selectedIndex].getAttribute('data-address') || '';
        }
    }
}

function buildHomeAddressString() {
    var detail = (document.getElementById('home_address_detail').value || '').trim();
    var dist   = document.getElementById('addr_district').value || '';
    var prov   = document.getElementById('addr_province').value || '';
    var parts  = [];
    if (detail) parts.push(detail);
    if (dist && dist !== 'Khác') parts.push(dist);
    if (prov) parts.push(prov);
    return parts.join(', ');
}

function estimateLocalDistanceKm() {
    var sel  = document.getElementById('showroom_select');
    var sOpt = sel && sel.options.length > 0 ? sel.options[sel.selectedIndex] : null;
    var sLat = sOpt ? (parseFloat(sOpt.getAttribute('data-lat')) || 21.0338) : 21.0338;
    var sLng = sOpt ? (parseFloat(sOpt.getAttribute('data-lng')) || 105.7977) : 105.7977;

    var prov = document.getElementById('addr_province').value;
    var dist = document.getElementById('addr_district').value;
    var detail = (document.getElementById('home_address_detail').value || '').trim();

    if (!prov) return 0;

    var pData = VN_LOCATIONS[prov];
    var tLat = pData ? pData.lat : 21.0285;
    var tLng = pData ? pData.lng : 105.8542;

    if (pData && pData.districts && dist && pData.districts[dist]) {
        tLat = pData.districts[dist][0];
        tLng = pData.districts[dist][1];
    }

    // Thử dò tên quận/huyện nếu người dùng gõ vào ô chi tiết mà chưa chọn quận
    if ((!dist || dist === 'Khác') && detail && pData && pData.districts) {
        var low = detail.toLowerCase();
        Object.keys(pData.districts).forEach(function(dName) {
            var shortName = dName.replace(/^(Quận|Huyện|TP\.|Thị xã|TX\.)\s*/i, '').toLowerCase();
            if (low.indexOf(shortName) !== -1) {
                tLat = pData.districts[dName][0];
                tLng = pData.districts[dName][1];
            }
        });
    }

    var straight = haversineKm(sLat, sLng, tLat, tLng);
    // Hệ số đường bộ 1.25; cùng khu vực showroom tối thiểu 2.5km
    var roadKm = straight < 0.8 ? 2.5 : Math.max(2.0, straight * 1.25);
    return Math.round(roadKm * 2) / 2; // Làm tròn 0.5 km
}

function applyCalculatedDistance(km, sourceLabel) {
    km = Math.max(0, Math.round(km * 2) / 2);
    var fee = Math.ceil(km) * SHIP_RATE;
    var fullAddr = buildHomeAddressString();
    var sel = document.getElementById('showroom_select');
    var srName = (sel && sel.options.length > 0) ? (sel.options[sel.selectedIndex].getAttribute('data-name') || 'Showroom ESFAST') : 'Showroom ESFAST';

    document.getElementById('shipping_address_hidden').value = fullAddr;
    document.getElementById('ship_km_hidden').value = km;
    document.getElementById('ship_fee_hidden').value = fee;

    document.getElementById('ship-km-text').textContent = km + ' km';
    document.getElementById('ship-fee-amount').textContent = formatMoney(fee);

    if (km > 0 && fullAddr) {
        document.getElementById('ship-calc-status').innerHTML = '✅ Đã tự động tính khoảng cách (' + sourceLabel + ')';
        document.getElementById('ship-route-text').textContent = srName + ' → ' + fullAddr + ' (' + km + ' km × 15.000₫/km)';
    } else {
        document.getElementById('ship-calc-status').textContent = '📍 Vui lòng chọn Tỉnh/Thành và nhập địa chỉ cụ thể';
        document.getElementById('ship-route-text').textContent = '';
    }

    updateSummary(fee, km);
}

function scheduleAutoDistance(immediate) {
    var dm = document.querySelector('input[name="delivery_method"]:checked');
    if (!dm || dm.value !== 'home') return;

    if (geocodeTimer) clearTimeout(geocodeTimer);
    var delay = immediate ? 120 : 550;

    var fullAddr = buildHomeAddressString();
    document.getElementById('shipping_address_hidden').value = fullAddr;

    // Tính ngay bằng tọa độ nội bộ để phản hồi tức thì
    var fallbackKm = estimateLocalDistanceKm();
    if (fallbackKm > 0) {
        applyCalculatedDistance(fallbackKm, 'ước tính theo khu vực');
    }

    var detail = (document.getElementById('home_address_detail').value || '').trim();
    if (detail.length < 5) return;

    geocodeTimer = setTimeout(function() {
        var sel  = document.getElementById('showroom_select');
        var sOpt = sel && sel.options.length > 0 ? sel.options[sel.selectedIndex] : null;
        var sLat = sOpt ? (parseFloat(sOpt.getAttribute('data-lat')) || 21.0338) : 21.0338;
        var sLng = sOpt ? (parseFloat(sOpt.getAttribute('data-lng')) || 105.7977) : 105.7977;

        var query = fullAddr + ', Vietnam';
        var cacheKey = sLat + ',' + sLng + '|' + query;
        if (cacheKey === lastGeocodeKey) return;
        lastGeocodeKey = cacheKey;

        if (typeof AbortController === 'undefined' || !window.fetch) return;
        var controller = new AbortController();
        var timer = setTimeout(function() { controller.abort(); }, 2500);

        fetch('https://nominatim.openstreetmap.org/search?format=json&countrycodes=vn&limit=1&q=' + encodeURIComponent(query), {
            signal: controller.signal,
            headers: { 'Accept': 'application/json' }
        })
        .then(function(r) { clearTimeout(timer); return r.json(); })
        .then(function(list) {
            if (Array.isArray(list) && list.length > 0 && list[0].lat && list[0].lon) {
                var tLat = parseFloat(list[0].lat);
                var tLng = parseFloat(list[0].lon);
                var dist = Math.max(1.5, haversineKm(sLat, sLng, tLat, tLng) * 1.25);
                applyCalculatedDistance(dist, 'theo địa chỉ chính xác');
            }
        })
        .catch(function() {
            clearTimeout(timer);
            // Đã có fallbackKm ở trên nên người dùng không bao giờ bị gián đoạn
        });
    }, delay);
}

function toggleDelivery(val) {
    var showroomBox = document.getElementById('showroom-select-box');
    var showroomLabel = document.getElementById('showroom-select-label');
    var homeBox = document.getElementById('home-address-box');
    var shippingHidden = document.getElementById('shipping_address_hidden');

    if (val === 'home') {
        showroomBox.style.display = 'block';
        showroomLabel.textContent = '📍 Chọn Showroom xuất phát (gần địa chỉ bạn nhất)';
        homeBox.style.display = 'block';
        scheduleAutoDistance(true);
    } else {
        homeBox.style.display = 'none';
        showroomBox.style.display = 'block';
        showroomLabel.textContent = '📍 Chọn Showroom nhận xe gần nhất';
        var sel = document.getElementById('showroom_select');
        if (sel && sel.options.length > 0) {
            shippingHidden.value = sel.options[sel.selectedIndex].getAttribute('data-address') || '';
        }
        document.getElementById('ship_km_hidden').value = 0;
        document.getElementById('ship_fee_hidden').value = 0;
        updateSummary(0, 0);
    }
}

function updateSummary(shipFee, km) {
    var newTotal = BASE_TOTAL + (shipFee || 0);
    var newDeposit = Math.ceil(newTotal * 0.30);
    var newRemaining = Math.max(0, newTotal - newDeposit);

    var shipRow = document.getElementById('summary-ship-row');
    if (shipFee > 0) {
        shipRow.style.display = 'flex';
        document.getElementById('sum-km').textContent = km;
        document.getElementById('sum-ship-fee').textContent = formatMoney(shipFee);
    } else {
        shipRow.style.display = 'none';
    }

    // Cập nhật Sidebar
    document.getElementById('sum-total').textContent = formatMoney(newTotal);
    document.getElementById('sum-deposit').textContent = formatMoney(newDeposit);
    document.getElementById('sum-remaining').textContent = formatMoney(newRemaining);
    document.getElementById('sidebar-deposit-btn').textContent = formatMoney(newDeposit);

    // Cập nhật Section 4 (tỷ lệ 30/70 + nút xác nhận)
    document.getElementById('pay-box-total').textContent = formatMoney(newTotal);
    document.getElementById('pay-box-deposit').textContent = formatMoney(newDeposit);
    document.getElementById('pay-box-remaining').textContent = formatMoney(newRemaining);
    document.getElementById('qr-deposit-text').textContent = formatMoney(newDeposit);
    document.getElementById('note-deposit-amount').textContent = formatMoney(newDeposit);
    document.getElementById('btn-confirm-deposit-amt').textContent = formatMoney(newDeposit);
    var fbAmt = document.getElementById('qr-fallback-amount');
    if (fbAmt) fbAmt.textContent = formatMoney(newDeposit);

    // Đồng bộ lại ảnh VietQR theo đúng số tiền cọc 30%
    var qrImg = document.getElementById('checkout-qr-img');
    if (qrImg) {
        qrImg.src = 'https://img.vietqr.io/image/MB-' + encodeURIComponent(BANK_ACCOUNT) + '-compact2.png'
            + '?amount=' + Math.round(newDeposit)
            + '&addInfo=' + encodeURIComponent(TRANSFER_CODE)
            + '&accountName=' + encodeURIComponent(BANK_OWNER);
    }
}

function showPaymentInfo(type) {
    var badge = document.getElementById('pay-method-badge');
    var note  = document.getElementById('pay-method-note');
    var depText = document.getElementById('qr-deposit-text').textContent;

    if (type === 'bank') {
        badge.textContent = '🏦 Chuyển khoản ngân hàng — Đồng bộ QR & Thông tin TK';
        note.innerHTML = '🏦 <strong>Chuyển khoản hoặc quét QR</strong> đúng số tiền cọc 30% (<strong>' + depText + '</strong>) kèm nội dung <strong>' + TRANSFER_CODE + '</strong>, sau đó nhấn <strong>Xác nhận đã thanh toán</strong>.';
    } else {
        badge.textContent = '📱 Quét mã QR VietQR — Tự động điền số tiền 30%';
        note.innerHTML = '✅ <strong>Quét mã QR bằng app ngân hàng</strong> để điền tự động số tiền cọc 30% (<strong>' + depText + '</strong>), sau đó nhấn <strong>Xác nhận đã thanh toán</strong>.';
    }
}

function submitWithPaymentConfirm(isPaidConfirmed) {
    var form = document.getElementById('checkoutForm');
    document.getElementById('confirm_paid_input').value = isPaidConfirmed ? '1' : '0';
    if (!prepareBeforeSubmit()) return;
    if (form.reportValidity) {
        if (!form.reportValidity()) return;
    }
    form.submit();
}

function prepareBeforeSubmit() {
    var dm = document.querySelector('input[name="delivery_method"]:checked');
    if (dm && dm.value === 'home') {
        var prov = document.getElementById('addr_province').value;
        var detail = (document.getElementById('home_address_detail').value || '').trim();
        if (!prov || !detail) {
            alert('Vui lòng chọn Tỉnh/Thành phố và nhập số nhà, tên đường giao xe.');
            if (!prov) document.getElementById('addr_province').focus();
            else document.getElementById('home_address_detail').focus();
            return false;
        }
        var km = parseFloat(document.getElementById('ship_km_hidden').value) || 0;
        if (km <= 0) {
            km = estimateLocalDistanceKm();
            applyCalculatedDistance(km, 'tự động');
        }
        document.getElementById('shipping_address_hidden').value = buildHomeAddressString();
    } else {
        var sel = document.getElementById('showroom_select');
        if (sel && sel.options.length > 0) {
            document.getElementById('shipping_address_hidden').value = sel.options[sel.selectedIndex].getAttribute('data-address') || '';
        }
        document.getElementById('ship_km_hidden').value = 0;
        document.getElementById('ship_fee_hidden').value = 0;
    }
    return true;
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

document.addEventListener('DOMContentLoaded', function() {
    initAddressDropdowns();
    onShowroomChanged();
    updateSummary(0, 0);

    var form = document.getElementById('checkoutForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!prepareBeforeSubmit()) {
                e.preventDefault();
            }
        });
    }
});
</script>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
