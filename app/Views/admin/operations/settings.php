<?php
$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">SYSTEM SETTINGS</span>
        <h1>Cài đặt thông số hệ thống</h1>
        <p>Quản lý cấu hình thương hiệu, thông tin liên hệ và thông số vận hành toàn trang.</p>
    </div>
    <span class="admin-head-chip"><?= count($settings) ?> cấu hình</span>
</div>

<div class="admin-card">
    <div class="admin-card-head">
        <div>
            <h3>Danh sách khóa cấu hình</h3>
            <p>Cập nhật từng giá trị và nhấn Lưu để áp dụng ngay.</p>
        </div>
    </div>
    <div style="display:flex;flex-direction:column;gap:12px">
        <?php if (empty($settings)): ?>
            <div class="empty-state">Chưa có bản ghi cấu hình nào.</div>
        <?php endif; ?>
        <?php foreach ($settings as $s): ?>
        <form action="<?= BASE_URL ?>/admin/settings/update-setting" method="post" style="display:grid;grid-template-columns:240px 1fr auto;gap:12px;align-items:end;padding:12px;border:1px solid #e2e8f0;border-radius:14px;background:#fafcff">
            <div class="field">
                <label>Khóa cấu hình</label>
                <input name="setting_key" value="<?= htmlspecialchars($s['setting_key'], ENT_QUOTES, 'UTF-8') ?>" readonly style="background:#f1f5f9;font-weight:700">
            </div>
            <div class="field">
                <label>Giá trị</label>
                <input name="setting_value" value="<?= htmlspecialchars($s['setting_value'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button class="btn btn-primary btn-sm" type="submit" style="height:40px">Lưu thay đổi</button>
        </form>
        <?php endforeach; ?>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
