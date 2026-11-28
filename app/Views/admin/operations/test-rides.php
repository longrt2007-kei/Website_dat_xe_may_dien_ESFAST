<?php
$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
$rideStatusMap = [
    'pending'   => ['Chờ duyệt', 'warning'],
    'approved'  => ['Đã duyệt', 'info'],
    'confirmed' => ['Đã xác nhận', 'info'],
    'completed' => ['Hoàn tất', 'success'],
    'cancelled' => ['Đã hủy', 'danger'],
];
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">TEST RIDE SCHEDULE</span>
        <h1>Quản lý lịch đặt lái thử</h1>
        <p>Điều phối khách hàng trải nghiệm xe máy điện ESFAST tại các Showroom.</p>
    </div>
    <span class="admin-head-chip"><?= count($testRides) ?> lượt đăng ký</span>
</div>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Danh sách đăng ký lái thử</h3>
            <p>Cập nhật trạng thái để nhân viên Showroom chủ động liên hệ khách.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Mẫu xe đăng ký</th>
                    <th>Showroom</th>
                    <th>Ngày hẹn</th>
                    <th>Trạng thái</th>
                    <th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($testRides)): ?>
                    <tr><td colspan="6" class="empty-state">Chưa có lịch đặt lái thử nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($testRides as $r):
                    $rs = $rideStatusMap[$r['status']] ?? [$r['status'], 'muted'];
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($r['full_name'], ENT_QUOTES, 'UTF-8') ?></strong><br><small class="muted"><?= htmlspecialchars($r['phone'], ENT_QUOTES, 'UTF-8') ?></small></td>
                    <td><strong><?= htmlspecialchars($r['bike_model'] ?? 'ESFAST', ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($r['location'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($r['preferred_date'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="status-pill <?= $rs[1] ?>"><?= htmlspecialchars($rs[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td>
                        <form action="<?= BASE_URL ?>/admin/test-rides/update-test-ride-status/<?= (int)$r['id'] ?>" method="post" style="display:flex;gap:6px;align-items:center">
                            <select name="status" style="padding:6px 9px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;font-size:12.5px">
                                <option value="pending" <?= $r['status'] === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
                                <option value="approved" <?= $r['status'] === 'approved' ? 'selected' : '' ?>>Đã duyệt</option>
                                <option value="completed" <?= $r['status'] === 'completed' ? 'selected' : '' ?>>Hoàn tất</option>
                                <option value="cancelled" <?= $r['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                            </select>
                            <button class="btn btn-secondary btn-sm" type="submit">Lưu</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
