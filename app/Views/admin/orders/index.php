<?php
use App\Helpers\FormatHelper;
use App\Helpers\ProductImageHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';

$paymentLabelMap = [
    'paid'                     => ['Đã thanh toán đủ', 'success'],
    'paid_deposit'             => ['Đã duyệt cọc', 'info'],
    'pending_deposit_approval' => ['Chờ duyệt cọc', 'warning'],
    'unpaid'                   => ['Chưa thanh toán', 'muted'],
];

$orderStatusLabelMap = [
    'processing'   => ['Đang xử lý', 'warning'],
    'ready_pickup' => ['Đã chuẩn bị xe', 'info'],
    'shipping'     => ['Đang giao xe', 'info'],
    'completed'    => ['Hoàn tất', 'success'],
    'cancelled'    => ['Đã hủy', 'danger'],
];
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">ORDER MANAGEMENT</span>
        <h1>Quản lý đơn hàng &amp; Duyệt cọc</h1>
        <p>Kiểm tra giao dịch đặt cọc, cập nhật tiến độ bàn giao xe và xuất hóa đơn điện tử.</p>
    </div>
    <span class="admin-head-chip"><?= (int)$pendingCount ?> đơn chờ duyệt cọc</span>
</div>

<form class="admin-card admin-filter-bar" method="get" action="<?= BASE_URL ?>/admin/orders">
    <input name="search" placeholder="Tìm theo mã đơn, tên khách hàng hoặc số điện thoại..." value="<?= htmlspecialchars((string)($searchKeyword ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    <select name="payment_status">
        <option value="all" <?= ($currentPayment ?? 'all') === 'all' ? 'selected' : '' ?>>Tất cả thanh toán</option>
        <option value="unpaid" <?= ($currentPayment ?? '') === 'unpaid' ? 'selected' : '' ?>>Chưa thanh toán</option>
        <option value="pending_deposit_approval" <?= ($currentPayment ?? '') === 'pending_deposit_approval' ? 'selected' : '' ?>>Chờ duyệt cọc</option>
        <option value="paid_deposit" <?= ($currentPayment ?? '') === 'paid_deposit' ? 'selected' : '' ?>>Đã duyệt cọc</option>
        <option value="paid" <?= ($currentPayment ?? '') === 'paid' ? 'selected' : '' ?>>Đã thanh toán đủ</option>
    </select>
    <select name="status">
        <option value="all" <?= ($currentStatus ?? 'all') === 'all' ? 'selected' : '' ?>>Tất cả vận hành</option>
        <option value="processing" <?= ($currentStatus ?? '') === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
        <option value="ready_pickup" <?= ($currentStatus ?? '') === 'ready_pickup' ? 'selected' : '' ?>>Đã chuẩn bị xe (Showroom)</option>
        <option value="shipping" <?= ($currentStatus ?? '') === 'shipping' ? 'selected' : '' ?>>Đang giao xe</option>
        <option value="completed" <?= ($currentStatus ?? '') === 'completed' ? 'selected' : '' ?>>Hoàn tất</option>
        <option value="cancelled" <?= ($currentStatus ?? '') === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
    </select>
    <button class="btn btn-primary" type="submit">Lọc đơn hàng</button>
    <a class="btn btn-outline" href="<?= BASE_URL ?>/admin/orders">Đặt lại</a>
</form>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Danh sách đơn hàng</h3>
            <p>Tổng cộng <?= count($orders) ?> đơn hàng phù hợp bộ lọc.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Đơn hàng &amp; Xe</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Tiền cọc</th>
                    <th>Nhận xe</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái đơn</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="8" class="empty-state">Không tìm thấy đơn hàng nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $o):
                    $firstItem = $o['items'][0] ?? null;
                    $itemName = $firstItem['product_name'] ?? 'Xe điện ESFAST';
                    $itemImg = !empty($firstItem['image']) ? $firstItem['image'] : ProductImageHelper::url($itemName);
                    $payMeta = $paymentLabelMap[$o['payment_status']] ?? [$o['payment_status'], 'muted'];
                    $ordMeta = $orderStatusLabelMap[$o['order_status']] ?? [$o['order_status'], 'muted'];
                ?>
                <tr>
                    <td>
                        <div class="admin-product-cell">
                            <img src="<?= htmlspecialchars($itemImg, ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($itemName, ENT_QUOTES, 'UTF-8') ?>"
                                 onerror="this.onerror=null;this.src='<?= htmlspecialchars(ProductImageHelper::localUrl($itemName), ENT_QUOTES, 'UTF-8') ?>';">
                            <div>
                                <strong><?= htmlspecialchars($o['order_code'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <small><?= htmlspecialchars($itemName, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($o['created_at'], ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($o['customer_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <br><small class="muted"><?= htmlspecialchars($o['customer_phone'], ENT_QUOTES, 'UTF-8') ?></small>
                    </td>
                    <td><strong><?= FormatHelper::formatMoney($o['total_amount']) ?></strong></td>
                    <td><?= FormatHelper::formatMoney($o['deposit_amount']) ?></td>
                    <td>
                        <?php if (!empty($o['delivery_method']) && $o['delivery_method'] === 'home'): ?>
                            <span style="color:#dc2626;font-weight:600;font-size:12.5px">🚚 Giao tận nhà</span>
                            <?php if (!empty($o['ship_km']) && $o['ship_km'] > 0): ?>
                                <br><small class="muted"><?= (float)$o['ship_km'] ?>km · <?= FormatHelper::formatMoney($o['ship_fee'] ?? 0) ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color:#059669;font-weight:600;font-size:12.5px">🏢 Nhận Showroom</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="status-pill <?= $payMeta[1] ?>"><?= htmlspecialchars($payMeta[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><span class="status-pill <?= $ordMeta[1] ?>"><?= htmlspecialchars($ordMeta[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <?php if ($o['payment_status'] === 'pending_deposit_approval'): ?>
                                <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/admin/orders/approve-deposit/<?= (int)$o['id'] ?>">✓ Duyệt cọc</a>
                            <?php endif; ?>
                            <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/admin/orders/detail/<?= (int)$o['id'] ?>">Chi tiết</a>
                            <?php if (!empty($o['user_id'])): ?>
                            <button class="btn btn-outline btn-sm" style="color:#2563eb;border-color:#93c5fd"
                                onclick="adminChat(<?= (int)$o['user_id'] ?>, '<?= htmlspecialchars(addslashes($o['customer_name']), ENT_QUOTES, 'UTF-8') ?>', <?= (int)$o['id'] ?>)">
                                💬 Chat
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
<?php require APP_PATH . '/Views/admin/orders/_chat_panel.php'; ?>