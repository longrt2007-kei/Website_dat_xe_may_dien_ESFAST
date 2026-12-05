<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$batOpts = $batteryOptions ?? \App\Helpers\CartHelper::getBatteryOptions();
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <span>Giỏ hàng &amp; Chọn pin</span></nav>

    <div class="checkout-steps">
        <div class="step done"><span>✓</span><b>1. Chọn xe</b></div>
        <div class="step active"><span>2</span><b>2. Giỏ hàng &amp; Gói pin</b></div>
        <div class="step"><span>3</span><b>3. Thanh toán cọc</b></div>
        <div class="step"><span>4</span><b>4. Xác nhận đơn</b></div>
    </div>

    <?php if (empty($cart)): ?>
        <div class="card" style="padding:64px;text-align:center;max-width:560px;margin:0 auto">
            <div style="font-size:56px;margin-bottom:16px">🛒</div>
            <h2 style="margin:0 0 8px">Giỏ hàng của bạn đang trống</h2>
            <p class="muted">Hãy khám phá các dòng xe máy điện thông minh ESFAST cùng tùy chọn pin LFP linh hoạt.</p>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/products" style="margin-top:8px">Đến Showroom ESFAST →</a>
        </div>
    <?php else: ?>
        <div class="section-head" style="margin-top:0">
            <div>
                <h2>Giỏ hàng &amp; Tùy chọn Pin ESFAST</h2>
                <p class="muted">Kiểm tra mẫu xe, lựa chọn gói pin trước khi đặt cọc 30%.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/products">← Tiếp tục chọn xe</a>
        </div>

        <div class="checkout-pro-grid">
            <!-- Danh sách xe trong giỏ -->
            <div style="display:flex;flex-direction:column;gap:16px">
                <?php foreach ($cart as $item):
                    $imgUrl = ProductImageHelper::url($item['name'], $item['image'] ?? null);
                    $bCode = $item['batteryCode'] ?? 'swap_support';
                    $bLabel = $item['batteryLabel'] ?? 'Thuê pin · Hỗ trợ đổi pin';
                    $lineTotal = (float)$item['price'] * (int)$item['quantity'];
                ?>
                <div class="card" style="padding:20px;border:1.5px solid #e2e8f0">
                    <div style="display:flex;align-items:flex-start;gap:16px;flex-wrap:wrap">
                        <!-- Ảnh xe -->
                        <a href="<?= BASE_URL ?>/products/detail/<?= (int)$item['productId'] ?>" style="flex-shrink:0">
                            <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                 style="width:110px;height:80px;object-fit:cover;border-radius:12px;background:#f1f5f9;border:1px solid #dbe4ef">
                        </a>
                        <!-- Thông tin xe -->
                        <div style="flex:1;min-width:0">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;flex-wrap:wrap">
                                <div>
                                    <a href="<?= BASE_URL ?>/products/detail/<?= (int)$item['productId'] ?>"
                                       style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none">
                                        <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <div class="muted" style="font-size:12.5px;margin-top:3px">
                                        Màu/Phiên bản: <strong><?= htmlspecialchars($item['color'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    </div>
                                </div>
                                <div style="text-align:right">
                                    <div style="font-size:18px;font-weight:800;color:#0052cc"><?= FormatHelper::formatMoney($lineTotal) ?></div>
                                    <?php if (!empty($item['batteryPrice']) && (float)$item['batteryPrice'] > 0): ?>
                                        <div class="muted" style="font-size:11.5px">Đã gồm pin: +<?= FormatHelper::formatMoney((float)$item['batteryPrice']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Badge pin + Đổi pin -->
                            <div style="margin-top:10px;display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                                <span class="status-badge badge-blue">🔋 <?= htmlspecialchars($bLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="status-badge badge-green">⚡ Đổi pin 24/7</span>
                            </div>

                            <!-- Thay đổi gói pin -->
                            <form action="<?= BASE_URL ?>/cart/update-battery" method="post"
                                  style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;align-items:center">
                                <?= CsrfHelper::field() ?>
                                <input type="hidden" name="key" value="<?= htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8') ?>">
                                <select name="battery_option"
                                        style="padding:7px 10px;border:1.5px solid #cbd5e1;border-radius:9px;font:inherit;font-size:12.5px;background:#fff;cursor:pointer">
                                    <?php foreach ($batOpts as $code => $opt): ?>
                                        <option value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>" <?= $bCode === $code ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($opt['short'], ENT_QUOTES, 'UTF-8') ?>
                                            <?= $opt['addon_price'] > 0 ? (' (+' . number_format($opt['addon_price'], 0, ',', '.') . ' ₫)') : ' (+0 ₫)' ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($bCode === 'swap_support'): ?>
                                    <select name="swap_plan"
                                            style="padding:7px 10px;border:1.5px solid #cbd5e1;border-radius:9px;font:inherit;font-size:12.5px;background:#fff;cursor:pointer">
                                        <?php $curPlan = $item['swapPlan'] ?? 'Smart'; ?>
                                        <option value="Eco" <?= $curPlan === 'Eco' ? 'selected' : '' ?>>Gói Eco (199k/tháng)</option>
                                        <option value="Smart" <?= $curPlan === 'Smart' ? 'selected' : '' ?>>Gói Smart (349k/tháng)</option>
                                        <option value="Pro" <?= $curPlan === 'Pro' ? 'selected' : '' ?>>Gói Pro (499k/tháng)</option>
                                    </select>
                                <?php endif; ?>
                                <button class="btn btn-outline btn-sm" style="padding:6px 12px;font-size:12px" type="submit">Cập nhật pin</button>
                            </form>

                            <!-- Số lượng + Xóa -->
                            <div style="display:flex;align-items:center;gap:12px;margin-top:12px;flex-wrap:wrap">
                                <form action="<?= BASE_URL ?>/cart/update" method="post"
                                      style="display:flex;align-items:center;gap:8px">
                                    <?= CsrfHelper::field() ?>
                                    <input type="hidden" name="key" value="<?= htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8') ?>">
                                    <label style="font-size:13px;font-weight:600;color:#374151">Số lượng:</label>
                                    <div style="display:flex;align-items:center;border:1.5px solid #cbd5e1;border-radius:9px;overflow:hidden">
                                        <input style="width:52px;padding:7px 8px;border:none;font:inherit;text-align:center;font-size:14px;font-weight:700"
                                               type="number" name="quantity" min="0" max="20"
                                               value="<?= (int)$item['quantity'] ?>">
                                    </div>
                                    <button class="btn btn-secondary btn-sm" type="submit">Lưu</button>
                                </form>
                                <a class="btn btn-danger btn-sm" style="padding:6px 14px"
                                   href="<?= BASE_URL ?>/cart/remove?key=<?= urlencode($item['key']) ?>"
                                   onclick="return confirm('Xóa <?= htmlspecialchars(addslashes($item['name']), ENT_QUOTES, 'UTF-8') ?> khỏi giỏ hàng?')">
                                    🗑 Xóa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Xóa tất cả -->
                <div style="text-align:right;margin-top:4px">
                    <a class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fca5a5"
                       href="<?= BASE_URL ?>/cart/clear"
                       onclick="return confirm('Xóa toàn bộ giỏ hàng?')">
                       🗑 Xóa toàn bộ giỏ hàng
                    </a>
                </div>
            </div>

            <!-- Sidebar: Tóm tắt + Voucher -->
            <aside class="card checkout-sticky-summary">
                <h3 style="margin-top:0">Tóm tắt thanh toán</h3>
                <div class="checkout-sum-rows">
                    <div><span>Tạm tính (Xe + Pin đã chọn)</span><strong><?= FormatHelper::formatMoney($subtotal) ?></strong></div>
                    <div><span>Giảm giá voucher</span><strong style="color:#059669">-<?= FormatHelper::formatMoney($discount) ?></strong></div>
                    <hr>
                    <div class="total-line"><span>Tổng giá trị đơn</span><strong style="color:#0052cc"><?= FormatHelper::formatMoney($total) ?></strong></div>
                </div>

                <div class="deposit-highlight-box">
                    <small>TIỀN ĐẶT CỌC 30% CẦN THANH TOÁN</small>
                    <strong><?= FormatHelper::formatMoney($deposit) ?></strong>
                    <span>Còn lại 70% khi nhận xe: <?= FormatHelper::formatMoney($remaining) ?></span>
                </div>

                <!-- Voucher -->
                <div style="margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0">
                    <?php if ($appliedVoucher): ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;background:#ecfdf5;padding:9px 12px;border-radius:10px;margin-bottom:10px;font-size:13px">
                            <span>Đã áp dụng: <strong style="color:#047857"><?= htmlspecialchars($appliedVoucher['code'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                            <a href="<?= BASE_URL ?>/cart/remove-voucher" style="color:#dc2626;font-weight:700">Gỡ mã</a>
                        </div>
                    <?php endif; ?>
                    <form action="<?= BASE_URL ?>/cart/apply-voucher" method="post" style="display:flex;gap:8px">
                        <?= CsrfHelper::field() ?>
                        <input name="voucher_code"
                               value="<?= htmlspecialchars($appliedVoucher['code'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               placeholder="Nhập mã voucher..."
                               style="flex:1;padding:9px 12px;border:1.5px solid #cbd5e1;border-radius:9px;font:inherit">
                        <button class="btn btn-secondary btn-sm" type="submit">Áp dụng</button>
                    </form>
                    <?php if (!empty($vouchers)): ?>
                    <div style="margin-top:10px;font-size:12px" class="muted">
                        Mã gợi ý:
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:6px">
                        <?php foreach (array_slice($vouchers, 0, 3) as $v): ?>
                            <form action="<?= BASE_URL ?>/cart/apply-voucher" method="post" style="display:inline">
                                <?= CsrfHelper::field() ?>
                                <input type="hidden" name="voucher_code" value="<?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="status-badge badge-blue" style="border:1px solid #bfdbfe;cursor:pointer"><?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?></button>
                            </form>
                        <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <a class="btn btn-primary" style="width:100%;margin-top:16px;min-height:50px;font-size:15px" href="<?= BASE_URL ?>/checkout">
                    Tiến hành đặt cọc <?= FormatHelper::formatMoney($deposit) ?> →
                </a>

                <!-- Cam kết -->
                <div class="co-guarantee-note" style="margin-top:14px">
                    <span>🛡️</span>
                    <small>Hoàn tiền cọc 100% nếu xe không đúng thông số. Hỗ trợ 24/7 qua hotline <?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?>.</small>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
