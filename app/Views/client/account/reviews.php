<?php
use App\Helpers\FormatHelper;
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
$statusMap = [
    'pending'  => ['Chờ duyệt', 'badge-amber'],
    'approved' => ['Đã hiển thị', 'badge-green'],
    'rejected' => ['Từ chối', 'badge-red'],
];
?>
<div class="es-container">
    <nav class="breadcrumb"><a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a> / <a href="<?= BASE_URL ?>/account">Tài khoản</a> / <span>Đánh giá của tôi</span></nav>
    <div class="section-head" style="margin-top:0">
        <div>
            <h2>Đánh giá sản phẩm của tôi</h2>
            <p class="muted">Theo dõi trạng thái kiểm duyệt nhận xét cho các mẫu xe bạn đã đặt mua.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>/account">← Về tài khoản</a>
    </div>

    <div class="card table-wrap">
        <table class="table">
            <thead><tr><th>Sản phẩm</th><th>Số sao</th><th>Nhận xét</th><th>Trạng thái</th><th>Ngày gửi</th></tr></thead>
            <tbody>
                <?php if (empty($reviews)): ?>
                    <tr><td colspan="5" style="text-align:center;padding:28px" class="muted">Bạn chưa gửi đánh giá nào. Hãy vào chi tiết xe đã mua để viết nhận xét!</td></tr>
                <?php endif; ?>
                <?php foreach ($reviews as $r): [$lbl, $cls] = $statusMap[$r['status']] ?? [$r['status'], 'badge-gray']; ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/products/detail/<?= (int)$r['product_id'] ?>" style="color:#0052cc;font-weight:700"><?= htmlspecialchars($r['product_name'], ENT_QUOTES, 'UTF-8') ?></a></td>
                    <td style="color:#f59e0b;font-weight:800"><?= str_repeat('★', (int)$r['rating']) ?></td>
                    <td><?= htmlspecialchars($r['comment'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="status-badge <?= $cls ?>"><?= htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td><?= FormatHelper::formatDate($r['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
