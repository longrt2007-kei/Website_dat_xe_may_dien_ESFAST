<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';

$payLabels = [
    'paid'                     => ['Đã thanh toán đủ 100%', 'success'],
    'paid_deposit'             => ['Đã duyệt cọc', 'info'],
    'pending_deposit_approval' => ['Chờ duyệt cọc', 'warning'],
    'unpaid'                   => ['Chưa thanh toán', 'muted'],
];
$ordLabels = [
    'processing'   => ['Đang xử lý', 'warning'],
    'ready_pickup' => ['Đã chuẩn bị xe · Chờ nhận', 'info'],
    'shipping'     => ['Đang giao xe', 'info'],
    'completed'    => ['Hoàn tất', 'success'],
    'cancelled'    => ['Đã hủy', 'danger'],
];
$pm = $payLabels[$order['payment_status'] ?? 'unpaid'] ?? [$order['payment_status'] ?? 'unpaid', 'muted'];
$om = $ordLabels[$order['order_status'] ?? 'processing'] ?? [$order['order_status'] ?? 'processing', 'muted'];
$curOrd = $order['order_status'] ?? 'processing';
$isShowroomOrder = ($order['delivery_method'] ?? 'showroom') !== 'home';
$canPrepareOrShip = in_array($order['payment_status'] ?? '', ['paid_deposit', 'paid'], true);
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">ORDER DETAIL</span>
        <h1>Đơn hàng #<?= htmlspecialchars($order['order_code'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Kiểm tra hồ sơ khách hàng, cấu hình xe, phê duyệt đặt cọc và trạng thái bàn giao.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <span class="status-pill <?= $pm[1] ?>"><?= htmlspecialchars($pm[0], ENT_QUOTES, 'UTF-8') ?></span>
        <span class="status-pill <?= $om[1] ?>"><?= htmlspecialchars($om[0], ENT_QUOTES, 'UTF-8') ?></span>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/admin/orders">← Quay lại đơn hàng</a>
    </div>
</div>

<div class="admin-detail-grid">
    <section class="admin-card">
        <div class="admin-table-title" style="padding:0 0 18px;border-bottom:1px solid #e7edf3">
            <div>
                <h3>Thông tin khách hàng &amp; Giao nhận</h3>
                <p>Thông tin được ghi nhận tại thời điểm đặt xe.</p>
            </div>
        </div>
        <div class="admin-info-grid">
            <div><span>Họ tên chủ xe</span><strong><?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div><span>Số điện thoại</span><strong><?= htmlspecialchars($order['customer_phone'], ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div><span>Email nhận hóa đơn</span><strong><?= htmlspecialchars($order['customer_email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div><span>Hình thức nhận xe</span><strong><?= ($order['delivery_method'] ?? 'showroom') === 'home' ? 'Giao xe tận nhà' : 'Nhận tại Showroom ESFAST' ?></strong></div>
            <div><span>Địa chỉ bàn giao</span><strong><?= htmlspecialchars($order['shipping_address'] ?? '—', ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div><span>Ngày đặt hàng</span><strong><?= htmlspecialchars($order['created_at'], ENT_QUOTES, 'UTF-8') ?></strong></div>
            <?php if (!empty($order['pickup_deadline'])): ?>
            <div><span>Hạn nhận tại Showroom (5 ngày)</span><strong style="color:#dc2626"><?= htmlspecialchars(date('d/m/Y H:i', strtotime((string)$order['pickup_deadline'])), ENT_QUOTES, 'UTF-8') ?></strong></div>
            <?php endif; ?>
        </div>
        <?php if (!empty($order['notes'])): ?>
            <div style="margin-top:16px;padding:12px 14px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0;font-size:13px">
                <strong>Ghi chú của khách:</strong> <?= nl2br(htmlspecialchars($order['notes'], ENT_QUOTES, 'UTF-8')) ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="admin-card payment-summary-card">
        <div class="admin-table-title" style="padding:0 0 18px;border-bottom:1px solid #e7edf3">
            <div>
                <h3>Tổng kết tài chính</h3>
                <p>Đối soát đặt cọc và phần còn lại.</p>
            </div>
        </div>
        <div class="payment-method-box"><span>Phương thức thanh toán</span><strong><?= htmlspecialchars(strtoupper((string)($order['payment_method'] ?? 'vnpay_qr')), ENT_QUOTES, 'UTF-8') ?></strong></div>
        <?php if (!empty($order['ship_fee']) && (float)$order['ship_fee'] > 0): ?>
        <div class="payment-method-box"><span>Phí ship (<?= (float)($order['ship_km'] ?? 0) ?> km)</span><strong style="color:#dc2626"><?= FormatHelper::formatMoney((float)$order['ship_fee']) ?></strong></div>
        <?php endif; ?>
        <div class="payment-method-box"><span>Tổng giá trị đơn</span><strong><?= FormatHelper::formatMoney((float)($order['total_amount'] ?? 0)) ?></strong></div>
        <div class="payment-method-box"><span>Tiền đặt cọc</span><strong style="color:#0052cc"><?= FormatHelper::formatMoney((float)($order['deposit_amount'] ?? 0)) ?></strong></div>
        <div class="payment-method-box" style="border-bottom:0"><span>Còn lại khi nhận xe</span><strong style="color:#059669"><?= FormatHelper::formatMoney((float)($order['remaining_amount'] ?? 0)) ?></strong></div>
    </section>
</div>

<section class="admin-card admin-table-card" style="margin-top:18px">
    <div class="admin-table-title">
        <div>
            <h3>Phương tiện trong đơn hàng</h3>
            <p>Mẫu xe, phiên bản màu / gói pin, số lượng và thành tiền.</p>
        </div>
        <span class="admin-head-chip"><?= count($order['items'] ?? []) ?> sản phẩm</span>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead><tr><th>Sản phẩm</th><th>Phiên bản &amp; Pin</th><th>Đơn giá</th><th>SL</th><th>Thành tiền</th></tr></thead>
            <tbody>
            <?php foreach (($order['items'] ?? []) as $i):
                $img = !empty($i['image']) ? $i['image'] : ProductImageHelper::url($i['product_name']);
            ?>
                <tr>
                    <td>
                        <div class="admin-product-cell">
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($i['product_name'], ENT_QUOTES, 'UTF-8') ?>"
                                 onerror="this.onerror=null;this.src='<?= htmlspecialchars(ProductImageHelper::localUrl($i['product_name']), ENT_QUOTES, 'UTF-8') ?>';">
                            <div>
                                <strong><?= htmlspecialchars($i['product_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <small>Mã SP #<?= (int)($i['product_id'] ?? 0) ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($i['variant_name'] ?? 'Tiêu chuẩn', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= FormatHelper::formatMoney((float)$i['price']) ?></td>
                    <td><?= (int)$i['quantity'] ?></td>
                    <td><strong><?= FormatHelper::formatMoney((float)$i['price'] * (int)$i['quantity']) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="admin-order-total"><span>Tổng đơn hàng</span><strong><?= FormatHelper::formatMoney((float)$order['total_amount']) ?></strong></div>
</section>

<section class="admin-card" style="margin-top:18px">
    <div class="admin-table-title" style="padding:0 0 16px;border-bottom:1px solid #e7edf3">
        <div>
            <h3>Thao tác xử lý đơn hàng</h3>
            <p>Duyệt tiền cọc, cập nhật tiến độ giao xe và xem / gửi hóa đơn VAT.</p>
        </div>
    </div>
    <div class="admin-action-row">
        <?php if (($order['order_status'] ?? '') !== 'cancelled' && in_array($order['payment_status'] ?? '', ['unpaid', 'pending_deposit_approval'], true)): ?>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/admin/orders/approve-deposit/<?= (int)$order['id'] ?>?redirect=admin/orders/detail/<?= (int)$order['id'] ?>">✓ Duyệt tiền cọc ngay</a>
        <?php elseif (($order['order_status'] ?? '') !== 'cancelled' && ($order['payment_status'] ?? '') === 'paid_deposit'): ?>
            <form action="<?= BASE_URL ?>/admin/orders/confirm-settlement/<?= (int)$order['id'] ?>" method="post" style="display:inline">
                <?= CsrfHelper::field() ?>
                <button class="btn btn-primary" type="submit" onclick="return confirm('Xác nhận khách hàng đã tất toán đủ 100% giá trị đơn hàng?')">✓ Xác nhận tất toán 100%</button>
            </form>
        <?php endif; ?>

        <?php if ($isShowroomOrder && $curOrd === 'processing' && $canPrepareOrShip): ?>
            <form action="<?= BASE_URL ?>/admin/orders/update-status/<?= (int)$order['id'] ?>" method="post" style="display:inline">
                <?= CsrfHelper::field() ?>
                <input type="hidden" name="order_status" value="ready_pickup">
                <button class="btn btn-primary" style="background:#059669;border-color:#059669" type="submit">🚗 Đã chuẩn bị xe — Gửi TB nhận xe (Hạn 5 ngày)</button>
            </form>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/admin/orders/update-status/<?= (int)$order['id'] ?>" method="post" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <?= CsrfHelper::field() ?>
            <select name="order_status">
                <option value="processing" <?= $curOrd === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
                <?php if ($isShowroomOrder): ?>
                    <option value="ready_pickup" <?= $curOrd === 'ready_pickup' ? 'selected' : '' ?>>Đã chuẩn bị xe — Chờ nhận (Hạn 5 ngày)</option>
                <?php else: ?>
                    <option value="shipping" <?= $curOrd === 'shipping' ? 'selected' : '' ?>>Đang giao xe</option>
                <?php endif; ?>
                <option value="completed" <?= $curOrd === 'completed' ? 'selected' : '' ?>>Hoàn tất bàn giao</option>
                <option value="cancelled" <?= $curOrd === 'cancelled' ? 'selected' : '' ?>>Hủy đơn &amp; hoàn kho</option>
            </select>
            <button class="btn btn-secondary" type="submit">Cập nhật trạng thái</button>
        </form>

        <a class="btn btn-outline" href="<?= BASE_URL ?>/orders/invoice/<?= (int)$order['id'] ?>">🧾 Xem hóa đơn VAT</a>
    </div>
</section>

<section class="admin-card" style="margin-top:18px">
    <div class="admin-table-title" style="padding:0 0 16px;border-bottom:1px solid #e7edf3">
        <div>
            <h3>Xuất &amp; Gửi Hóa Đơn Đỏ (VAT) về Gmail khách hàng</h3>
            <p>Chỉ áp dụng cho đơn hàng của khách đã đăng ký tài khoản &amp; đăng nhập.</p>
        </div>
    </div>
    <?php if (empty($order['user_id'])): ?>
        <div class="flash flash-warning" style="margin:14px 0 0">Đơn hàng khách vãng lai chưa liên kết tài khoản đăng nhập nên không thể gửi hóa đơn đỏ tự động về email.</div>
    <?php else: ?>
        <form action="<?= BASE_URL ?>/admin/orders/send-vat-email/<?= (int)$order['id'] ?>" method="post" class="form-grid" style="margin-top:16px;align-items:end">
            <?= CsrfHelper::field() ?>
            <div class="field">
                <label>Gmail / Email nhận hóa đơn *</label>
                <input type="email" required name="buyer_email" value="<?= htmlspecialchars((string)($order['customer_email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="khachhang@gmail.com">
            </div>
            <div class="field">
                <label>Tên cá nhân / Đơn vị mua hàng</label>
                <input name="company_name" value="<?= htmlspecialchars((string)($order['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="field">
                <label>Mã số thuế người mua (nếu có)</label>
                <input name="tax_code" placeholder="VD: 0109886868">
            </div>
            <div>
                <button class="btn btn-primary" type="submit">📧 Gửi Hóa Đơn Đỏ (VAT) về Gmail</button>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php if (!empty($payments)): ?>
<section class="admin-card admin-table-card" style="margin-top:18px">
    <div class="admin-table-title">
        <div>
            <h3>Giao dịch thanh toán của đơn</h3>
            <p>Đối soát đặt cọc và tất toán phần còn lại.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead><tr><th>Mã giao dịch</th><th>Loại</th><th>Phương thức</th><th>Số tiền</th><th>Trạng thái</th><th>Thời gian</th></tr></thead>
            <tbody>
                <?php foreach ($payments as $pay): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($pay['transaction_code'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= $pay['payment_type'] === 'settlement' ? 'Tất toán 70%' : ($pay['payment_type'] === 'full' ? 'Thanh toán đủ' : 'Đặt cọc 30%') ?></td>
                    <td><?= htmlspecialchars(strtoupper((string)$pay['method']), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><strong><?= FormatHelper::formatMoney((float)$pay['amount']) ?></strong></td>
                    <td><span class="status-pill <?= ($pay['status'] ?? '') === 'paid' ? 'success' : (($pay['status'] ?? '') === 'cancelled' ? 'danger' : 'warning') ?>"><?= htmlspecialchars($pay['status'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= htmlspecialchars((string)($pay['paid_at'] ?: $pay['created_at']), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
