<?php
use App\Helpers\AuthHelper;
use App\Core\Session;

$currentUser = AuthHelper::getCurrentUser();
$reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if ($scriptDir !== '/' && $scriptDir !== '.' && $scriptDir !== '') {
    $reqPath = preg_replace('#^' . preg_quote(rtrim($scriptDir, '/'), '#') . '#', '', $reqPath);
}
$reqPath = trim((string)$reqPath, '/');
$isAdminPath = static function (string $sub) use ($reqPath): bool {
    if ($sub === '') {
        return $reqPath === 'admin' || $reqPath === 'admin/dashboard';
    }
    return $reqPath === 'admin/' . $sub || str_starts_with($reqPath, 'admin/' . $sub . '/');
};
$adminInitial = htmlspecialchars(strtoupper(substr($currentUser['full_name'] ?? 'A', 0, 1)), ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'ESFAST Admin', ENT_QUOTES, 'UTF-8') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/esfast-ui.css?v=11">
</head>
<body>
<div class="es-admin-shell">
    <input type="checkbox" id="es-admin-nav-toggle" class="es-admin-toggle">
    <aside class="es-admin-sidebar">
        <div class="es-admin-brand">
            <div class="es-logo" style="width:36px;height:36px;font-size:17px">⚡</div>
            <div>
                <div style="font-size:16px;font-weight:800;line-height:1.1">ESFAST <span style="color:#38bdf8">ADMIN</span></div>
                <div style="font-size:10px;color:#94a3b8;letter-spacing:1.2px">MANAGEMENT</div>
            </div>
            <label for="es-admin-nav-toggle" class="es-admin-burger" style="margin-left:auto;background:#1e293b;border-color:#334155;color:#fff">✕</label>
        </div>

        <?php if ($currentUser): ?>
        <div class="admin-sidebar-profile">
            <span class="admin-sidebar-avatar"><?= $adminInitial ?></span>
            <div style="min-width:0;flex:1">
                <div style="font-size:13px;font-weight:800;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($currentUser['full_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?></div>
                <div style="font-size:11px;color:#94a3b8;display:flex;align-items:center;gap:6px;margin-top:2px">
                    <span class="admin-online-dot"></span> Quản trị hệ thống
                </div>
            </div>
        </div>
        <?php endif; ?>

        <nav class="es-admin-nav" aria-label="Admin Sidebar">
            <div class="es-admin-group">Tổng quan</div>
            <a class="<?= $isAdminPath('') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin"><span class="admin-nav-ico">📊</span><span>Dashboard</span></a>
            <a class="<?= $isAdminPath('reports') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/reports"><span class="admin-nav-ico">📈</span><span>Báo cáo doanh thu</span></a>

            <div class="es-admin-group">Sản phẩm &amp; Ưu đãi</div>
            <a class="<?= $isAdminPath('products') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/products"><span class="admin-nav-ico">🛵</span><span>Sản phẩm xe</span></a>
            <a class="<?= $isAdminPath('categories') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/categories"><span class="admin-nav-ico">🗂️</span><span>Danh mục</span></a>
            <a class="<?= $isAdminPath('variants') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/variants"><span class="admin-nav-ico">🎨</span><span>Biến thể màu</span></a>
            <a class="<?= $isAdminPath('vouchers') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/vouchers"><span class="admin-nav-ico">🎟️</span><span>Voucher</span></a>
            <a class="<?= $isAdminPath('banners') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/banners"><span class="admin-nav-ico">🖼️</span><span>Banner trang chủ</span></a>

            <div class="es-admin-group">Bán hàng &amp; Khách hàng</div>
            <a class="<?= $isAdminPath('orders') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/orders"><span class="admin-nav-ico">📦</span><span>Đơn hàng &amp; Duyệt cọc</span></a>
            <a class="<?= $isAdminPath('payments') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/payments"><span class="admin-nav-ico">💳</span><span>Giao dịch thanh toán</span></a>
            <a class="<?= ($isAdminPath('customers') || $isAdminPath('users')) ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/customers"><span class="admin-nav-ico">👥</span><span>Khách hàng</span></a>
            <a class="<?= $isAdminPath('reviews') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/reviews"><span class="admin-nav-ico">⭐</span><span>Đánh giá sản phẩm</span></a>

            <div class="es-admin-group">Dịch vụ &amp; Hệ thống</div>
            <a class="<?= $isAdminPath('test-rides') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/test-rides"><span class="admin-nav-ico">🏁</span><span>Lịch lái thử</span></a>
            <a class="<?= $isAdminPath('contacts') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/contacts"><span class="admin-nav-ico">✉️</span><span>Yêu cầu liên hệ</span></a>
            <a class="<?= $isAdminPath('battery') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/battery"><span class="admin-nav-ico">🔋</span><span>Gói đổi pin</span></a>
            <a class="<?= $isAdminPath('settings') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/settings"><span class="admin-nav-ico">⚙️</span><span>Cài đặt &amp; Gmail</span></a>
        </nav>

        <div class="admin-sidebar-foot">
            <a class="admin-foot-btn" href="<?= BASE_URL ?: '/' ?>">↗ Trang khách</a>
            <a class="admin-foot-btn danger" href="<?= BASE_URL ?>/auth/logout">Đăng xuất</a>
        </div>
    </aside>

    <div class="es-admin-main">
        <header class="es-admin-topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <label for="es-admin-nav-toggle" class="es-admin-burger">☰ Menu</label>
                <div>
                    <div class="admin-top-kicker">ESFAST MANAGEMENT CENTER</div>
                    <div style="font-size:16px;font-weight:850;color:#0f172a"><?= htmlspecialchars($pageTitle ?? 'ESFAST Admin', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <span class="admin-live-pill"><span class="admin-online-dot"></span> Hệ thống trực tuyến</span>
                <a class="btn btn-outline btn-sm" href="<?= BASE_URL ?: '/' ?>">↗ Trang khách</a>
                <?php if ($currentUser): ?>
                    <span class="es-user">
                        <span class="avatar"><?= $adminInitial ?></span>
                        <span class="name"><?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    </span>
                    <a class="btn btn-danger btn-sm" href="<?= BASE_URL ?>/auth/logout">Đăng xuất</a>
                <?php endif; ?>
            </div>
        </header>

        <div class="es-admin-content admin-content-premium">
            <?php foreach (['success' => 'flash-success', 'error' => 'flash-error', 'warning' => 'flash-warning', 'info' => 'flash-info'] as $key => $class):
                if (Session::hasFlash($key)): ?>
                <div class="flash <?= $class ?>" style="margin:0 0 18px"><?= nl2br(htmlspecialchars((string)Session::getFlash($key), ENT_QUOTES, 'UTF-8')) ?></div>
            <?php endif; endforeach; ?>
            <main>