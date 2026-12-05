<?php
use App\Helpers\FormatHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
$grossTotal = array_sum(array_map(static fn(array $o): float => ($o['order_status'] ?? '') !== 'cancelled' ? (float)$o['total_amount'] : 0.0, $orders));
$payLabelMap = [
    'paid'                     => ['Đã thanh toán đủ', 'success'],
    'paid_deposit'             => ['Đã duyệt cọc', 'info'],
    'pending_deposit_approval' => ['Chờ duyệt cọc', 'warning'],
    'unpaid'                   => ['Chưa thanh toán', 'muted'],
];
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">FINANCIAL REPORTS</span>
        <h1>Báo cáo doanh thu &amp; Đặt cọc</h1>
        <p>Tổng hợp thực thu tiền cọc, tất toán và tổng giá trị đơn hàng trên toàn hệ thống.</p>
    </div>
    <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/admin/orders">Quản lý đơn hàng →</a>
</div>

<div class="admin-kpi-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));margin-bottom:20px">
    <article class="admin-kpi-card rev">
        <div class="admin-kpi-top">
            <span class="admin-kpi-ico">💰</span>
            <span class="status-pill success">Thực thu</span>
        </div>
        <div class="admin-kpi-label">Doanh thu thực thu</div>
        <div class="admin-kpi-value" style="color:#059669"><?= FormatHelper::formatMoney((float)$revenue) ?></div>
        <div class="admin-kpi-sub">Bao gồm tiền cọc đã duyệt và đơn đã tất toán</div>
    </article>
    <article class="admin-kpi-card ord">
        <div class="admin-kpi-top">
            <span class="admin-kpi-ico">📈</span>
            <span class="status-pill info">Giá trị đơn</span>
        </div>
        <div class="admin-kpi-label">Tổng giá trị đơn hợp lệ</div>
        <div class="admin-kpi-value"><?= FormatHelper::formatMoney($grossTotal) ?></div>
        <div class="admin-kpi-sub">Không tính đơn đã hủy</div>
    </article>
    <article class="admin-kpi-card prod">
        <div class="admin-kpi-top">
            <span class="admin-kpi-ico">📦</span>
            <span class="status-pill muted">Toàn hệ thống</span>
        </div>
        <div class="admin-kpi-label">Tổng số đơn đặt xe</div>
        <div class="admin-kpi-value"><?= count($orders) ?> đơn</div>
        <div class="admin-kpi-sub">Cập nhật theo thời gian thực</div>
    </article>
</div>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Chi tiết doanh thu theo đơn hàng</h3>
            <p>Số liệu đồng bộ trực tiếp từ bảng đơn hàng.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Ngày tạo</th>
                    <th>Tổng giá trị</th>
                    <th>Trạng thái thanh toán</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="5" class="empty-state">Chưa có dữ liệu đơn hàng.</td></tr>
                <?php endif; ?>
                <?php foreach ($orders as $o):
                    $pm = $payLabelMap[$o['payment_status'] ?? ''] ?? [$o['payment_status'] ?? '', 'muted'];
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['order_code'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($o['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($o['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><strong><?= FormatHelper::formatMoney($o['total_amount']) ?></strong></td>
                    <td><span class="status-pill <?= $pm[1] ?>"><?= htmlspecialchars($pm[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
