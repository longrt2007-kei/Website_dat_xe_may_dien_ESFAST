<?php
use App\Helpers\FormatHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$payStatusLabels = [
    'pending'    => ['Chờ xử lý', 'badge-amber'],
    'processing' => ['Đang đối soát', 'badge-blue'],
    'paid'       => ['Đã thanh toán', 'badge-green'],
    'failed'     => ['Thất bại', 'badge-red'],
    'cancelled'  => ['Đã hủy', 'badge-gray'],
    'refunded'   => ['Đã hoàn tiền', 'badge-gray'],
];

$totalPaid = 0.0;
$processingCount = 0;
foreach ($payments as $p) {
    if (($p['status'] ?? '') === 'paid') {
        $totalPaid += (float)$p['amount'];
    } elseif (in_array($p['status'] ?? '', ['pending', 'processing'], true)) {
        $processingCount++;
    }
}
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/account">Tài khoản</a> / <span>Lịch sử thanh toán</span></nav>

    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Trung tâm Thanh toán &amp; Đối soát</h2>
            <p class="muted">Theo dõi toàn bộ giao dịch đặt cọc giữ xe, tất toán nhận xe và xuất hóa đơn VAT điện tử.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/battery-swap">🔋 Thanh toán gói pin</a>
            <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/orders">📦 Quản lý đơn hàng</a>
        </div>
    </div>

    <div class="account-pro-kpis">
        <div class="card" style="padding:20px">
            <div class="muted" style="font-size:12.5px;font-weight:700">Tổng số giao dịch</div>
            <div style="font-size:28px;font-weight:800;color:#0052cc;margin-top:4px"><?= count($payments) ?></div>
            <small class="muted">Đồng bộ tự động từ hệ thống đơn hàng</small>
        </div>
        <div class="card" style="padding:20px">
            <div class="muted" style="font-size:12.5px;font-weight:700">Đã thanh toán thành công</div>
            <div style="font-size:28px;font-weight:800;color:#059669;margin-top:4px"><?= FormatHelper::formatMoney($totalPaid) ?></div>
            <small class="muted">Tiền cọc và tất toán đã được duyệt</small>
        </div>
        <div class="card" style="padding:20px">
            <div class="muted" style="font-size:12.5px;font-weight:700">Giao dịch đang đối soát</div>
            <div style="font-size:28px;font-weight:800;color:#d97706;margin-top:4px"><?= (int)$processingCount ?></div>
            <small class="muted">Đang chờ Admin xác nhận chuyển khoản</small>
        </div>
    </div>

    <div class="card table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã giao dịch</th>
                    <th>Đơn hàng</th>
                    <th>Loại thanh toán</th>
                    <th>Phương thức</th>
                    <th>Số tiền</th>
                    <th>Trạng thái</th>
                    <th>Thời gian</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="8" style="text-align:center;padding:34px" class="muted">Chưa có giao dịch thanh toán nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($payments as $pay):
                    [$label, $cls] = $payStatusLabels[$pay['status']] ?? [$pay['status'], 'badge-gray'];
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($pay['transaction_code'] ?? ('TX-' . $pay['id']), ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><a href="<?= BASE_URL ?>/orders/detail/<?= (int)$pay['order_id'] ?>" style="color:#0052cc;font-weight:700"><?= htmlspecialchars($pay['order_code'], ENT_QUOTES, 'UTF-8') ?></a></td>
                    <td><?= $pay['payment_type'] === 'settlement' ? 'Tất toán nhận xe' : ($pay['payment_type'] === 'full' ? 'Thanh toán đủ' : 'Đặt cọc giữ xe') ?></td>
                    <td><span class="status-badge badge-gray"><?= htmlspecialchars(strtoupper((string)$pay['method']), ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><strong style="color:#0f172a"><?= FormatHelper::formatMoney($pay['amount']) ?></strong></td>
                    <td><span class="status-badge <?= $cls ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= FormatHelper::formatDate($pay['paid_at'] ?: $pay['created_at']) ?></td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/orders/detail/<?= (int)$pay['order_id'] ?>">Chi tiết</a>
                            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders/invoice/<?= (int)$pay['order_id'] ?>">Hóa đơn</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
