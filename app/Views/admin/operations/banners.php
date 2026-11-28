<?php
use App\Helpers\ProductImageHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">CMS &amp; BANNERS</span>
        <h1>Quản lý Banner &amp; Nội dung hiển thị</h1>
        <p>Kiểm tra các banner chiến dịch đang kích hoạt trên trang chủ Showroom ESFAST.</p>
    </div>
    <span class="admin-head-chip"><?= count($banners) ?> banner</span>
</div>

<div class="admin-card admin-table-card">
    <div class="admin-table-title">
        <div>
            <h3>Danh sách Banner trang chủ</h3>
            <p>Hình ảnh banner kết hợp ảnh chụp thực tế và ảnh dự phòng nội bộ.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="table admin-modern-table">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tiêu đề &amp; Nhãn</th>
                    <th>Phụ đề</th>
                    <th>Liên kết</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($banners)): ?>
                    <tr><td colspan="5" class="empty-state">Chưa có banner nào.</td></tr>
                <?php endif; ?>
                <?php foreach ($banners as $b):
                    $imgUrl = ProductImageHelper::url($b['title'] ?? '', $b['image'] ?? null);
                    $fallback = ASSETS_URL . '/images/ai_admin_command.jpg';
                ?>
                <tr>
                    <td>
                        <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($b['title'] ?? 'Banner', ENT_QUOTES, 'UTF-8') ?>"
                             style="width:120px;height:66px;object-fit:cover;border-radius:10px;border:1px solid #dbe4ef"
                             onerror="this.onerror=null;this.src='<?= htmlspecialchars($fallback, ENT_QUOTES, 'UTF-8') ?>';">
                    </td>
                    <td>
                        <span class="status-pill info" style="margin-bottom:4px"><?= htmlspecialchars($b['badge'] ?? 'ESFAST', ENT_QUOTES, 'UTF-8') ?></span>
                        <br><strong><?= htmlspecialchars($b['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                    </td>
                    <td style="max-width:340px"><?= htmlspecialchars($b['subtitle'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><code><?= htmlspecialchars($b['link'] ?? 'products', ENT_QUOTES, 'UTF-8') ?></code></td>
                    <td>
                        <span class="status-pill <?= !empty($b['is_active']) ? 'success' : 'muted' ?>">
                            <?= !empty($b['is_active']) ? 'Đang bật' : 'Tạm ẩn' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
