<?php
use App\Helpers\CsrfHelper;
use App\Helpers\FormatHelper;

$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';

$totalSpent = 0.0;
foreach ($userOrders as $o) {
    if ($o['order_status'] !== 'cancelled') {
        $totalSpent += (float)$o['total_amount'];
    }
}
$payLabels = [
    'unpaid'                   => ['Chưa thanh toán', 'badge-gray'],
    'pending_deposit_approval' => ['Chờ duyệt cọc', 'badge-amber'],
    'paid_deposit'             => ['Đã duyệt cọc', 'badge-blue'],
    'paid'                     => ['Đã thanh toán đủ', 'badge-green'],
];
$ordLabels = [
    'processing'   => ['Đang xử lý', 'badge-amber'],
    'ready_pickup' => ['Đã chuẩn bị xe', 'badge-green'],
    'shipping'     => ['Đang bàn giao', 'badge-blue'],
    'completed'    => ['Hoàn tất', 'badge-green'],
    'cancelled'    => ['Đã hủy', 'badge-red'],
];
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <span>Tài khoản cá nhân</span></nav>

    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Tài khoản của tôi — <?= htmlspecialchars($user['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="muted">Quản lý thông tin chủ xe, đổi mật khẩu, theo dõi đơn hàng và đánh giá sản phẩm.</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders">📦 Đơn hàng (<?= count($userOrders) ?>)</a>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/payment">💳 Thanh toán</a>
            <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/review">⭐ Đánh giá (<?= count($userReviews ?? []) ?>)</a>
            <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/battery-swap">🔋 Gói đổi pin</a>
        </div>
    </div>

    <div class="account-pro-kpis">
        <div class="card" style="padding:20px">
            <div class="muted" style="font-size:12.5px;font-weight:700">Tổng đơn hàng</div>
            <div style="font-size:28px;font-weight:800;color:#0052cc;margin-top:4px"><?= count($userOrders) ?> đơn</div>
            <small class="muted">Đồng bộ theo thời gian thực</small>
        </div>
        <div class="card" style="padding:20px">
            <div class="muted" style="font-size:12.5px;font-weight:700">Tổng giá trị đơn hợp lệ</div>
            <div style="font-size:28px;font-weight:800;color:#059669;margin-top:4px"><?= FormatHelper::formatMoney($totalSpent) ?></div>
            <small class="muted">Không bao gồm đơn đã hủy</small>
        </div>
        <div class="card" style="padding:20px">
            <div class="muted" style="font-size:12.5px;font-weight:700">Đánh giá đã gửi</div>
            <div style="font-size:28px;font-weight:800;color:#d97706;margin-top:4px"><?= count($userReviews ?? []) ?></div>
            <small class="muted">Nhận xét từ trải nghiệm thực tế</small>
        </div>
    </div>

    <div class="account-pro-grid">
        <div class="card" style="padding:24px">
            <div class="co-section-head">
                <span class="co-step-num">👤</span>
                <div>
                    <h3 style="margin:0">Thông tin cá nhân</h3>
                    <small class="muted">Thông tin này dùng để tự động điền khi đặt cọc xe.</small>
                </div>
            </div>
            <form action="<?= BASE_URL ?>/account/update-profile" method="post">
                <?= CsrfHelper::field() ?>
                <div class="field">
                    <label>Họ và tên *</label>
                    <input required name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-grid" style="margin-top:12px">
                    <div class="field">
                        <label>Email</label>
                        <input readonly value="<?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" style="background:#f8fafc">
                    </div>
                    <div class="field">
                        <label>Số điện thoại</label>
                        <input name="phone" value="<?= htmlspecialchars($user['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="09xxxxxxxx">
                    </div>
                </div>
                <div class="field" style="margin-top:12px">
                    <label>Địa chỉ nhận xe mặc định</label>
                    <textarea name="address" style="min-height:82px"><?= htmlspecialchars($user['address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
                <button class="btn btn-primary btn-sm" style="margin-top:14px" type="submit">💾 Lưu thông tin hồ sơ</button>
            </form>

            <hr style="border:0;border-top:1px solid #e2e8f0;margin:22px 0">

            <div class="co-section-head">
                <span class="co-step-num">🔒</span>
                <div>
                    <h3 style="margin:0">Đổi mật khẩu</h3>
                    <small class="muted">Bảo vệ tài khoản ESFAST ID của bạn.</small>
                </div>
            </div>
            <form action="<?= BASE_URL ?>/account/change-password" method="post">
                <?= CsrfHelper::field() ?>
                <div class="field">
                    <label>Mật khẩu hiện tại *</label>
                    <input required type="password" name="old_password" autocomplete="current-password">
                </div>
                <div class="form-grid" style="margin-top:12px">
                    <div class="field">
                        <label>Mật khẩu mới * (≥ 6 ký tự)</label>
                        <input required type="password" name="new_password" minlength="6" autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label>Xác nhận mật khẩu *</label>
                        <input required type="password" name="confirm_password" minlength="6" autocomplete="new-password">
                    </div>
                </div>
                <button class="btn btn-secondary btn-sm" style="margin-top:14px" type="submit">Cập nhật mật khẩu</button>
            </form>
        </div>

        <div class="card" style="overflow:hidden">
            <div style="padding:18px 22px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
                <div>
                    <h3 style="margin:0">Đơn hàng gần đây</h3>
                    <small class="muted">Theo dõi trạng thái duyệt cọc, tất toán và xuất hóa đơn VAT.</small>
                </div>
                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/orders">Xem tất cả →</a>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Mã đơn</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
                    <tbody>
                        <?php if (empty($userOrders)): ?>
                            <tr><td colspan="5" style="text-align:center;padding:30px" class="muted">Bạn chưa có đơn hàng nào. <a href="<?= BASE_URL ?>/products" style="color:#0052cc;font-weight:700">Khám phá Showroom →</a></td></tr>
                        <?php endif; ?>
                        <?php foreach (array_slice($userOrders, 0, 8) as $o):
                            [$pLbl, $pCls] = $payLabels[$o['payment_status']] ?? [$o['payment_status'], 'badge-gray'];
                            [$oLbl, $oCls] = $ordLabels[$o['order_status']] ?? [$o['order_status'], 'badge-gray'];
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($o['order_code'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <br><span class="muted" style="font-size:11.5px"><?= FormatHelper::formatDate($o['created_at']) ?></span>
                            </td>
                            <td><strong><?= FormatHelper::formatMoney($o['total_amount']) ?></strong></td>
                            <td><span class="status-badge <?= $pCls ?>"><?= htmlspecialchars($pLbl, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><span class="status-badge <?= $oCls ?>"><?= htmlspecialchars($oLbl, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/orders/detail/<?= (int)$o['id'] ?>">Chi tiết</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
