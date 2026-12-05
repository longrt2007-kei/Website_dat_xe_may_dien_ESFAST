<?php
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$payMap = [
    'unpaid'                   => ['Chưa thanh toán', 'badge-gray'],
    'pending_deposit_approval' => ['Chờ duyệt cọc', 'badge-amber'],
    'paid_deposit'             => ['Đã duyệt cọc', 'badge-blue'],
    'paid'                     => ['Đã thanh toán đủ', 'badge-green'],
];
$ordMap = [
    'processing'   => ['Đang xử lý', 'badge-amber'],
    'ready_pickup' => ['Đã chuẩn bị xe', 'badge-green'],
    'shipping'     => ['Đang bàn giao', 'badge-blue'],
    'completed'    => ['Hoàn tất', 'badge-green'],
    'cancelled'    => ['Đã hủy', 'badge-red'],
];
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/account">Tài khoản</a> / <span>Đơn hàng của tôi</span></nav>
    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Đơn hàng của tôi</h2>
            <p class="muted">Theo dõi toàn bộ trạng thái đặt cọc, tất toán, hóa đơn và bàn giao xe.</p>
        </div>
        <div style="display:flex;gap:8px">
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/payment">Lịch sử thanh toán</a>
            <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/products">+ Mua thêm xe</a>
        </div>
    </div>

    <div class="card table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Tiền cọc</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái đơn</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:34px" class="muted">Bạn chưa có đơn hàng nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $o):
                    [$pLabel, $pCls] = $payMap[$o['payment_status']] ?? [$o['payment_status'], 'badge-gray'];
                    [$oLabel, $oCls] = $ordMap[$o['order_status']] ?? [$o['order_status'], 'badge-gray'];
                ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($o['order_code'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <div class="muted" style="font-size:12px"><?= FormatHelper::formatDate($o['created_at']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($o['customer_name'], ENT_QUOTES, 'UTF-8') ?><br><span class="muted"><?= htmlspecialchars($o['customer_phone'], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><strong><?= FormatHelper::formatMoney($o['total_amount']) ?></strong></td>
                    <td><?= FormatHelper::formatMoney($o['deposit_amount']) ?></td>
                    <td><span class="status-badge <?= $pCls ?>"><?= htmlspecialchars($pLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><span class="status-badge <?= $oCls ?>"><?= htmlspecialchars($oLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/orders/detail/<?= (int)$o['id'] ?>">Chi tiết</a>
                            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders/invoice/<?= (int)$o['id'] ?>">Hóa đơn</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
