<?php
$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
$statusMap = [
    'approved' => ['Đã duyệt', 'success'],
    'pending'  => ['Chờ duyệt', 'warning'],
    'rejected' => ['Từ chối', 'danger'],
];
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">CUSTOMER REVIEWS</span>
        <h1>Quản lý đánh giá &amp; Phản hồi</h1>
        <p>Kiểm duyệt nhận xét thực tế từ khách hàng đã mua xe tại hệ thống ESFAST.</p>
    </div>
    <span class="admin-head-chip"><?= (int)$pendingCount ?> đánh giá chờ duyệt</span>
</div>

<form class="admin-card admin-filter-bar" method="get" action="<?= BASE_URL ?>/admin/reviews">
    <input name="search" placeholder="Tìm theo tên xe, khách hàng hoặc nội dung đánh giá..." value="<?= htmlspecialchars((string)($search ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    <select name="status">
        <option value="all" <?= ($currentStatus ?? 'all') === 'all' ? 'selected' : '' ?>>Tất cả trạng thái</option>
        <option value="pending" <?= ($currentStatus ?? '') === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
        <option value="approved" <?= ($currentStatus ?? '') === 'approved' ? 'selected' : '' ?>>Đã duyệt</option>
        <option value="rejected" <?= ($currentStatus ?? '') === 'rejected' ? 'selected' : '' ?>>Từ chối</option>
    </select>
    <button class="btn btn-primary" type="submit">Lọc đánh giá</button>
</form>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Danh sách đánh giá</h3>
            <p>Chỉ các đánh giá ở trạng thái Đã duyệt mới hiển thị ngoài trang chi tiết xe.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Mẫu xe</th>
                    <th>Đánh giá</th>
                    <th>Nội dung</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reviews)): ?>
                    <tr><td colspan="6" class="empty-state">Chưa có đánh giá nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($reviews as $r):
                    $st = $statusMap[$r['status']] ?? [$r['status'], 'muted'];
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($r['full_name'], ENT_QUOTES, 'UTF-8') ?></strong><br><small class="muted"><?= htmlspecialchars($r['email'], ENT_QUOTES, 'UTF-8') ?></small></td>
                    <td><strong><?= htmlspecialchars($r['product_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><span style="color:#d97706;font-weight:800"><?= str_repeat('★', (int)$r['rating']) ?></span> (<?= (int)$r['rating'] ?>/5)</td>
                    <td style="max-width:340px"><?= htmlspecialchars($r['comment'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="status-pill <?= $st[1] ?>"><?= htmlspecialchars($st[0], ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <form action="<?= BASE_URL ?>/admin/reviews/update-status/<?= (int)$r['id'] ?>" method="post" style="display:inline-flex;gap:4px">
                                <select name="status" style="padding:6px 8px;border:1px solid #cbd5e1;border-radius:8px;font:inherit;font-size:12px">
                                    <option value="approved" <?= $r['status'] === 'approved' ? 'selected' : '' ?>>Duyệt</option>
                                    <option value="pending" <?= $r['status'] === 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
                                    <option value="rejected" <?= $r['status'] === 'rejected' ? 'selected' : '' ?>>Từ chối</option>
                                </select>
                                <button class="btn btn-secondary btn-sm" type="submit">Lưu</button>
                            </form>
                            <form action="<?= BASE_URL ?>/admin/reviews/delete/<?= (int)$r['id'] ?>" method="post" style="display:inline">
                                <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
