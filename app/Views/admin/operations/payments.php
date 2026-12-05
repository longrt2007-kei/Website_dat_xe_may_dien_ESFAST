<?php
use App\Helpers\FormatHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
$payMap = [
    'paid'                     => ['Đã thanh toán đủ', 'success'],
    'paid_deposit'             => ['Đã duyệt cọc', 'info'],
    'pending_deposit_approval' => ['Chờ duyệt cọc', 'warning'],
    'unpaid'                   => ['Chưa thanh toán', 'muted'],
];
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">PAYMENT LEDGER</span>
        <h1>Giao dịch thanh toán &amp; Đặt cọc</h1>
        <p>Theo dõi phương thức thanh toán, tiền cọc và trạng thái xác nhận từng đơn hàng.</p>
    </div>
    <span class="admin-head-chip"><?= count($orders) ?> giao dịch</span>
</div>

<?php
$paidFullCnt = count(array_filter($orders, static fn(array $o): bool => ($o['payment_status'] ?? '') === 'paid'));
$paidDepCnt = count(array_filter($orders, static fn(array $o): bool => ($o['payment_status'] ?? '') === 'paid_deposit'));
$pendingDepCnt = count(array_filter($orders, static fn(array $o): bool => ($o['payment_status'] ?? '') === 'pending_deposit_approval'));
?>
<div class="admin-kpi-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:20px">
    <article class="admin-kpi-card rev">
        <div class="admin-kpi-top"><span class="admin-kpi-ico">✅</span><span class="status-pill success">100%</span></div>
        <div class="admin-kpi-label">Đã tất toán đủ</div>
        <div class="admin-kpi-value"><?= $paidFullCnt ?> đơn</div>
    </article>
    <article class="admin-kpi-card ord">
        <div class="admin-kpi-top"><span class="admin-kpi-ico">💳</span><span class="status-pill info">30%</span></div>
        <div class="admin-kpi-label">Đã duyệt cọc</div>
        <div class="admin-kpi-value"><?= $paidDepCnt ?> đơn</div>
    </article>
    <article class="admin-kpi-card usr">
        <div class="admin-kpi-top"><span class="admin-kpi-ico">⏳</span><span class="status-pill warning">Đối soát</span></div>
        <div class="admin-kpi-label">Chờ duyệt cọc</div>
        <div class="admin-kpi-value"><?= $pendingDepCnt ?> đơn</div>
    </article>
</div>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Nhật ký thanh toán đơn hàng</h3>
            <p>Nhấn Chi tiết hoặc Duyệt cọc để xử lý giao dịch đang chờ xác nhận.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Tổng giá trị</th>
                    <th>Tiền cọc</th>
                    <th>Phương thức</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="empty-state">Chưa có giao dịch thanh toán.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $o):
                    $pm = $payMap[$o['payment_status']] ?? [$o['payment_status'], 'muted'];
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['order_code'], ENT_QUOTES, 'UTF-8') ?></strong><br><small class="muted"><?= htmlspecialchars($o['created_at'], ENT_QUOTES, 'UTF-8') ?></small></td>
                    <td><?= htmlspecialchars($o['customer_name'], ENT_QUOTES, 'UTF-8') ?><br><small class="muted"><?= htmlspecialchars($o['customer_phone'], ENT_QUOTES, 'UTF-8') ?></small></td>
                    <td><strong><?= FormatHelper::formatMoney($o['total_amount']) ?></strong></td>
                    <td><?= FormatHelper::formatMoney($o['deposit_amount']) ?></td>
                    <td><span class="status-pill muted"><?= htmlspecialchars(strtoupper((string)$o['payment_method']), ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><span class="status-pill <?= $pm[1] ?>"><?= htmlspecialchars($pm[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/admin/orders/detail/<?= (int)$o['id'] ?>">Xem đơn</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
