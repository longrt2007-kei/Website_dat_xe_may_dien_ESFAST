<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$canCancel = ($order['order_status'] === 'processing' && $order['payment_status'] !== 'paid');
$pStatus = $order['payment_status'] ?? 'pending_deposit_approval';
$oStatus = $order['order_status'] ?? 'processing';

$step2Done = in_array($pStatus, ['paid_deposit', 'paid'], true);
$step3Done = in_array($oStatus, ['ready_pickup', 'shipping', 'completed'], true);
$step4Done = ($oStatus === 'completed' || $pStatus === 'paid');

$paymentBadges = [
    'paid'                     => ['Đã thanh toán đủ 100%', 'badge-green'],
    'paid_deposit'             => ['Đã duyệt cọc · Sẵn sàng tất toán', 'badge-blue'],
    'pending_deposit_approval' => ['Đang chờ duyệt tiền cọc', 'badge-amber'],
    'unpaid'                   => ['Chưa thanh toán', 'badge-gray'],
];
[$payLabel, $payCls] = $paymentBadges[$pStatus] ?? [$pStatus, 'badge-gray'];

$orderBadges = [
    'processing'   => ['Đang xử lý', 'badge-blue'],
    'ready_pickup' => ['Đã chuẩn bị xe · Mời đến nhận', 'badge-green'],
    'shipping'     => ['Đang bàn giao xe', 'badge-amber'],
    'completed'    => ['Hoàn tất bàn giao', 'badge-green'],
    'cancelled'    => ['Đã hủy đơn', 'badge-red'],
];
[$ordLabel, $ordCls] = $orderBadges[$oStatus] ?? [$oStatus, 'badge-gray'];
$isShowroomOrd = ($order['delivery_method'] ?? 'showroom') !== 'home';
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/orders">Đơn hàng</a> / <span><?= htmlspecialchars($order['order_code'], ENT_QUOTES, 'UTF-8') ?></span></nav>

    <section class="order-success-hero card">
        <div>
            <span class="status-badge badge-green">✓ ĐƠN HÀNG ĐÃ GHI NHẬN TRÊN HỆ THỐNG</span>
            <h1>Chúc mừng Quý khách <?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p class="muted">Đơn hàng đặt xe điện ESFAST của bạn đang được theo dõi xuyên suốt từ đặt cọc, duyệt thanh toán đến bàn giao xe tại Showroom.</p>
        </div>
        <div class="order-code-box">
            <small>MÃ ĐƠN ĐẶT XE</small>
            <strong><?= htmlspecialchars($order['order_code'], ENT_QUOTES, 'UTF-8') ?></strong>
            <span>Ngày đặt: <?= FormatHelper::formatDate($order['created_at']) ?></span>
        </div>
    </section>

    <section class="card" style="padding:22px;margin-top:18px">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px">
            <h3 style="margin:0">Tiến trình xử lý &amp; Lộ trình nhận xe</h3>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <span class="status-badge <?= $payCls ?>"><?= htmlspecialchars($payLabel, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="status-badge <?= $ordCls ?>"><?= htmlspecialchars($ordLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>
        <div class="order-track-grid">
            <div class="order-track-step done"><span>✓</span><b>1. Khởi tạo đặt cọc</b><small>Đã ghi nhận đơn</small></div>
            <div class="order-track-step <?= $step2Done ? 'done' : 'active' ?>"><span><?= $step2Done ? '✓' : '2' ?></span><b>2. Duyệt tiền cọc</b><small><?= $step2Done ? 'Admin đã xác nhận' : 'Đang đối soát' ?></small></div>
            <div class="order-track-step <?= $step3Done ? 'done' : ($step2Done ? 'active' : '') ?>"><span><?= $step3Done ? '✓' : '3' ?></span><b><?= $isShowroomOrd ? '3. Đã chuẩn bị xe' : '3. Chuẩn bị &amp; Giao xe' ?></b><small><?= $oStatus === 'ready_pickup' ? 'Sẵn sàng nhận tại Showroom' : 'Kiểm định kỹ thuật &amp; pin' ?></small></div>
            <div class="order-track-step <?= $step4Done ? 'done' : '' ?>"><span><?= $step4Done ? '✓' : '4' ?></span><b>4. Tất toán &amp; Hoàn tất</b><small>Nhận xe &amp; hóa đơn VAT</small></div>
        </div>
        <?php if ($oStatus === 'ready_pickup'):
            $deadlineStr = !empty($order['pickup_deadline']) ? date('d/m/Y H:i', strtotime((string)$order['pickup_deadline'])) : date('d/m/Y H:i', strtotime('+5 days'));
        ?>
        <div style="margin-top:16px;padding:14px 16px;border-radius:12px;background:#ecfdf5;border:1.5px solid #6ee7b7;color:#065f46;font-size:13.5px">
            <strong>🚗 Xe của Quý khách đã được Showroom chuẩn bị xong!</strong><br>
            Vui lòng mang CCCD đến nhận xe tại <strong><?= htmlspecialchars((string)$order['shipping_address'], ENT_QUOTES, 'UTF-8') ?></strong>
            trước <strong style="color:#dc2626"><?= htmlspecialchars($deadlineStr, ENT_QUOTES, 'UTF-8') ?></strong> (hạn 5 ngày kể từ khi gửi thông báo).
        </div>
        <?php endif; ?>
    </section>

    <div class="order-detail-pro-grid" style="margin-top:18px">
        <div style="display:flex;flex-direction:column;gap:18px">
            <section class="card" style="padding:22px">
                <h3 style="margin-top:0">Phương tiện đã đặt &amp; Phương án Pin</h3>
                <div style="display:flex;flex-direction:column;gap:12px">
                    <?php foreach ($order['items'] as $i):
                        $imgUrl = ProductImageHelper::url($i['product_name'], $i['image'] ?? null);
                    ?>
                    <div class="co-item-row">
                        <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($i['product_name'], ENT_QUOTES, 'UTF-8') ?>">
                        <div style="flex:1;min-width:0">
                            <strong style="font-size:15px"><?= htmlspecialchars($i['product_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <div class="muted" style="font-size:12.5px">Cấu hình: <?= htmlspecialchars($i['variant_name'] ?? 'Tiêu chuẩn', ENT_QUOTES, 'UTF-8') ?></div>
                            <div style="margin-top:6px;display:flex;gap:6px;flex-wrap:wrap">
                                <span class="status-badge badge-green">⚡ Hỗ trợ đổi pin 24/7</span>
                                <?php if (!empty($i['product_id'])): ?>
                                    <a class="btn btn-outline btn-sm" style="padding:3px 9px;font-size:11.5px" href="<?= BASE_URL ?>/products/detail/<?= (int)$i['product_id'] ?>#reviews">★ Đánh giá xe</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <div class="muted" style="font-size:12px">SL: <?= (int)$i['quantity'] ?></div>
                            <strong style="font-size:16px;color:#0052cc"><?= FormatHelper::formatMoney((float)$i['price'] * (int)$i['quantity']) ?></strong>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="form-grid">
                <section class="card" style="padding:20px">
                    <div class="muted" style="font-size:11.5px;font-weight:800;letter-spacing:0.6px">HỒ SƠ CHỦ XE</div>
                    <h4 style="margin:8px 0 6px"><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <p class="muted" style="margin:0;font-size:13.5px;line-height:1.7">
                        SĐT: <strong><?= htmlspecialchars($order['customer_phone'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                        Email: <?= htmlspecialchars($order['customer_email'] ?? '—', ENT_QUOTES, 'UTF-8') ?><br>
                        CCCD/CMND: <?= htmlspecialchars(($order['cccd'] ?? '') !== '' ? $order['cccd'] : '—', ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </section>
                <section class="card" style="padding:20px">
                    <div class="muted" style="font-size:11.5px;font-weight:800;letter-spacing:0.6px">ĐỊA ĐIỂM BÀN GIAO XE</div>
                    <h4 style="margin:8px 0 6px"><?= $order['delivery_method'] === 'home' ? 'Giao xe tận nhà' : 'Nhận tại Showroom ESFAST' ?></h4>
                    <p class="muted" style="margin:0;font-size:13.5px;line-height:1.7"><?= nl2br(htmlspecialchars($order['shipping_address'], ENT_QUOTES, 'UTF-8')) ?></p>
                </section>
            </div>

            <?php if (!empty($payments)):
                $payTxnBadges = [
                    'pending'    => ['Chờ thanh toán', 'badge-gray'],
                    'processing' => ['Đang đối soát', 'badge-amber'],
                    'paid'       => ['Đã thanh toán', 'badge-green'],
                    'failed'     => ['Thất bại', 'badge-red'],
                    'cancelled'  => ['Đã hủy', 'badge-red'],
                    'refunded'   => ['Đã hoàn tiền', 'badge-gray'],
                ];
            ?>
            <section class="card" style="padding:22px">
                <h3 style="margin-top:0">Lịch sử giao dịch của đơn</h3>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Mã GD</th><th>Loại</th><th>Phương thức</th><th>Số tiền</th><th>Trạng thái</th><th>Thời gian</th></tr></thead>
                        <tbody>
                            <?php foreach ($payments as $pay):
                                [$ptLabel, $ptCls] = $payTxnBadges[$pay['status'] ?? ''] ?? [$pay['status'] ?? 'pending', 'badge-blue'];
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($pay['transaction_code'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= $pay['payment_type'] === 'settlement' ? 'Tất toán' : ($pay['payment_type'] === 'full' ? 'Thanh toán đủ' : 'Đặt cọc') ?></td>
                                <td><?= htmlspecialchars(strtoupper((string)$pay['method']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= FormatHelper::formatMoney($pay['amount']) ?></strong></td>
                                <td><span class="status-badge <?= $ptCls ?>"><?= htmlspecialchars($ptLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= FormatHelper::formatDate($pay['paid_at'] ?: $pay['created_at']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
            <?php endif; ?>
        </div>

        <aside style="display:flex;flex-direction:column;gap:16px">
            <section class="card" style="padding:22px">
                <h3 style="margin-top:0">Tổng kết tài chính đơn hàng</h3>
                <div class="checkout-sum-rows">
                    <div><span>Tạm tính</span><strong><?= FormatHelper::formatMoney($order['subtotal']) ?></strong></div>
                    <div><span>Giảm giá voucher</span><strong style="color:#059669">-<?= FormatHelper::formatMoney($order['discount_amount']) ?></strong></div>
                    <?php if (!empty($order['ship_fee']) && (float)$order['ship_fee'] > 0): ?>
                    <div><span>Phí giao tận nhà (<?= (float)($order['ship_km'] ?? 0) ?> km)</span><strong style="color:#dc2626">+<?= FormatHelper::formatMoney($order['ship_fee']) ?></strong></div>
                    <?php endif; ?>
                    <div><span>Tổng giá trị đơn (100%)</span><strong><?= FormatHelper::formatMoney($order['total_amount']) ?></strong></div>
                    <div><span>Tiền đặt cọc (30%)</span><strong><?= FormatHelper::formatMoney($order['deposit_amount']) ?></strong></div>
                    <hr>
                    <div class="total-line"><span>Còn lại (70%) phải thanh toán</span><strong style="color:#0052cc"><?= FormatHelper::formatMoney($order['remaining_amount']) ?></strong></div>
                </div>

                <div style="display:flex;flex-direction:column;gap:8px;margin-top:16px">
                    <?php if ($oStatus !== 'cancelled' && $pStatus === 'unpaid'): ?>
                        <a class="btn btn-primary" href="<?= BASE_URL ?>/checkout/deposit/<?= (int)$order['id'] ?>">💳 Thanh toán cọc 30% ngay</a>
                    <?php elseif ($oStatus !== 'cancelled' && $pStatus === 'pending_deposit_approval'): ?>
                        <a class="btn btn-primary" href="<?= BASE_URL ?>/checkout/deposit/<?= (int)$order['id'] ?>">💳 Xem QR / Gửi xác nhận cọc</a>
                    <?php elseif ($oStatus !== 'cancelled' && $pStatus === 'paid_deposit'): ?>
                        <a class="btn btn-primary" href="<?= BASE_URL ?>/orders/payment/<?= (int)$order['id'] ?>">💳 Tất toán nhận xe ngay</a>
                    <?php endif; ?>

                    <a class="btn btn-dark" href="<?= BASE_URL ?>/orders/invoice/<?= (int)$order['id'] ?>">🧾 Xem Hóa đơn VAT điện tử</a>
                    <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders">← Danh sách đơn hàng</a>

                    <?php if ($canCancel): ?>
                        <form action="<?= BASE_URL ?>/orders/cancel/<?= (int)$order['id'] ?>" method="post">
                            <?= CsrfHelper::field() ?>
                            <button class="btn btn-danger btn-sm" style="width:100%" type="submit">Hủy đơn hàng</button>
                        </form>
                    <?php endif; ?>
                </div>
            </section>

            <section class="card" style="padding:20px;background:#f8fafc">
                <div class="muted" style="font-size:11.5px;font-weight:800">CHUYÊN VIÊN HỖ TRỢ ĐƠN HÀNG</div>
                <strong style="display:block;margin-top:6px;font-size:15px">Tổng đài ESFAST Care</strong>
                <p class="muted" style="font-size:13px;margin:4px 0 12px">Hỗ trợ đối soát cọc, đổi gói pin và đặt lịch nhận xe 24/7.</p>
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <strong style="color:#0052cc;font-size:18px"><?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?></strong>
                    <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/contact">Liên hệ →</a>
                </div>
            </section>
        </aside>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
