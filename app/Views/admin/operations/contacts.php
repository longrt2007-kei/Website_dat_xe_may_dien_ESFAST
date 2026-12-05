<?php
$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';

$contactStatusMap = [
    'new'     => ['Mới tiếp nhận', 'warning'],
    'replied' => ['Đã phản hồi', 'success'],
    'closed'  => ['Đã đóng', 'muted'],
];
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">CUSTOMER CARE</span>
        <h1>Quản lý yêu cầu liên hệ</h1>
        <p>Tiếp nhận và theo dõi yêu cầu tư vấn mua xe, đổi pin và bảo hành từ khách hàng.</p>
    </div>
    <div class="admin-head-chip"><?= count($contacts) ?> yêu cầu</div>
</div>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Danh sách yêu cầu tư vấn</h3>
            <p>Thông tin được gửi trực tiếp từ biểu mẫu trang Liên hệ khách hàng.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Liên hệ</th>
                    <th>Nhu cầu</th>
                    <th>Nội dung</th>
                    <th>Trạng thái</th>
                    <th>Ngày gửi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="6" class="empty-state">Chưa có yêu cầu liên hệ nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($contacts as $c):
                    $st = $contactStatusMap[$c['status'] ?? 'new'] ?? [$c['status'] ?? 'new', 'muted'];
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['full_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td>
                        <strong><?= htmlspecialchars($c['phone'], ENT_QUOTES, 'UTF-8') ?></strong>
                        <br><small class="muted"><?= htmlspecialchars($c['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></small>
                    </td>
                    <td><span class="status-pill info"><?= htmlspecialchars($c['subject'] ?? 'Tư vấn', ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td style="max-width:340px"><?= htmlspecialchars(mb_strimwidth((string)$c['message'], 0, 110, '…'), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="status-pill <?= $st[1] ?>"><?= htmlspecialchars($st[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= htmlspecialchars($c['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
