<?php
$isAdmin = false;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="es-container">
    <div class="card" style="max-width:620px;margin:40px auto;padding:40px;text-align:center">
        <div style="font-size:56px;font-weight:800;color:#0052cc;line-height:1">404</div>
        <h1 style="margin:12px 0 8px;font-size:26px">Không tìm thấy trang yêu cầu</h1>
        <p class="muted">Đường dẫn có thể đã thay đổi hoặc không tồn tại trên hệ thống ESFAST.</p>
        <div style="display:flex;justify-content:center;gap:10px;margin-top:20px;flex-wrap:wrap">
            <a class="btn btn-primary" href="<?= BASE_URL ?: '/' ?>">Về trang chủ</a>
            <a class="btn btn-secondary" href="<?= BASE_URL ?>/products">Showroom xe</a>
            <a class="btn btn-outline" href="<?= BASE_URL ?>/category">Danh mục xe</a>
        </div>
    </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
