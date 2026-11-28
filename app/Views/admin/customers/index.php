<?php
use App\Helpers\FormatHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">CUSTOMER ACCOUNTS</span>
        <h1>Quản lý khách hàng &amp; Phân quyền</h1>
        <p>Theo dõi danh sách tài khoản ESFAST ID, lịch sử chi tiêu và trạng thái kích hoạt.</p>
    </div>
    <span class="admin-head-chip"><?= count($users) ?> tài khoản</span>
</div>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Danh sách thành viên hệ thống</h3>
            <p>Tài khoản Quản trị viên được bảo vệ khỏi thao tác khóa nhầm.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Thành viên</th>
                    <th>Liên hệ</th>
                    <th>Vai trò</th>
                    <th>Đơn hàng</th>
                    <th>Tổng chi tiêu</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <span class="avatar" style="width:34px;height:34px;font-size:13px">
                                <?= htmlspecialchars(strtoupper(substr($u['full_name'] ?: 'U', 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <div>
                                <strong><?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <br><small class="muted">@<?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?>
                        <br><small class="muted"><?= htmlspecialchars($u['phone'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8') ?></small>
                    </td>
                    <td>
                        <span class="status-pill <?= $u['role'] === 'admin' ? 'info' : 'muted' ?>">
                            <?= $u['role'] === 'admin' ? 'Admin' : 'Khách hàng' ?>
                        </span>
                    </td>
                    <td><?= (int)($u['order_count'] ?? 0) ?> đơn</td>
                    <td><strong><?= FormatHelper::formatMoney((float)($u['total_spent'] ?? 0)) ?></strong></td>
                    <td>
                        <span class="status-pill <?= $u['status'] === 'active' ? 'success' : 'danger' ?>">
                            <?= $u['status'] === 'active' ? 'Hoạt động' : 'Đang khóa' ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($u['role'] !== 'admin'): ?>
                            <a class="btn btn-secondary btn-sm" href="<?= BASE_URL ?>/admin/customers/toggle/<?= (int)$u['id'] ?>">
                                <?= $u['status'] === 'active' ? 'Khóa tài khoản' : 'Mở khóa' ?>
                            </a>
                        <?php else: ?>
                            <span class="muted" style="font-size:12px">Tài khoản hệ thống</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
