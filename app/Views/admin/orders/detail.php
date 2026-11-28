<?php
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
    'processing' => ['Đang xử lý', 'warning'],
    'shipping'   => ['Đang giao xe', 'info'],
    'completed'  => ['Hoàn tất', 'success'],
    'cancelled'  => ['Đã hủy', 'danger'],
];
$pm = $payLabels[$order['payment_status'] ?? 'unpaid'] ?? [$order['payment_status'] ?? 'unpaid', 'muted'];
$om = $ordLabels[$order['order_status'] ?? 'processing'] ?? [$order['order_status'] ?? 'processing', 'muted'];
$curOrd = $order['order_status'] ?? 'processing';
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
        <?php if (($order['payment_status'] ?? '') === 'pending_deposit_approval'): ?>
            <a class="btn btn-primary" href="<?= BASE_URL ?>/admin/orders/approve-deposit/<?= (int)$order['id'] ?>">✓ Duyệt tiền cọc ngay</a>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/admin/orders/update-status/<?= (int)$order['id'] ?>" method="post" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <select name="order_status">
                <option value="processing" <?= $curOrd === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
                <option value="shipping" <?= $curOrd === 'shipping' ? 'selected' : '' ?>>Đang giao xe</option>
                <option value="completed" <?= $curOrd === 'completed' ? 'selected' : '' ?>>Hoàn tất bàn giao</option>
                <option value="cancelled" <?= $curOrd === 'cancelled' ? 'selected' : '' ?>>Hủy đơn &amp; hoàn kho</option>
            </select>
            <button class="btn btn-secondary" type="submit">Cập nhật trạng thái</button>
        </form>

        <a class="btn btn-outline" href="<?= BASE_URL ?>/orders/invoice/<?= (int)$order['id'] ?>">🧾 Xem hóa đơn VAT</a>
    </div>
</section>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
