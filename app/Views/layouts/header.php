<?php
use App\Helpers\AuthHelper;
use App\Helpers\CartHelper;
use App\Core\Session;

$isAdmin = !empty($isAdmin);
if ($isAdmin) {
    require APP_PATH . '/Views/layouts/admin_header.php';
    return;
}

$currentUser = AuthHelper::getCurrentUser();
$cartCount = CartHelper::count();
$reqPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
$isPath = static function (string $prefix) use ($reqPath): bool {
    if ($prefix === '') {
        return $reqPath === '' || $reqPath === 'index.php';
    }
    return $reqPath === $prefix || str_starts_with($reqPath, $prefix . '/');
};
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'ESFAST Smart Electric', ENT_QUOTES, 'UTF-8') ?></title>
<meta name="description" content="<?= htmlspecialchars($metaDescription ?? 'ESFAST Smart Electric — Hệ thống bán xe máy điện thông minh, đặt cọc trực tuyến, đổi pin và chăm sóc khách hàng toàn quốc.', ENT_QUOTES, 'UTF-8') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/esfast-ui.css?v=10">
<?php if (str_starts_with($reqPath, 'auth/')): ?><link rel="stylesheet" href="<?= ASSETS_URL ?>/css/auth.css?v=7"><?php endif; ?>
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/chat-bubble.css?v=1">
</head>
<body>
<div class="es-top">
    <div class="es-top-inner">
        <div>⚡ <strong>ESFAST SMART</strong> — Xe máy điện thông minh | Hotline <strong><?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?></strong></div>
        <div class="es-top-links">
            <span>Hệ sinh thái xe điện & dịch vụ năng lượng</span>
            <?php if ($currentUser && ($currentUser['role'] ?? '') === 'admin'): ?>
                <a href="<?= BASE_URL ?>/admin">Vào trang Quản trị ↗</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<header class="es-header">
    <div class="es-header-inner">
        <a class="es-brand" href="<?= BASE_URL ?: '/' ?>">
            <div class="es-logo">⚡</div>
            <div>
                <div class="es-brand-name">ES<span>FAST</span></div>
                <span class="es-brand-sub">SMART ELECTRIC</span>
            </div>
        </a>

        <nav class="es-nav" aria-label="Điều hướng chính">
            <div class="es-nav-item">
                <a class="es-nav-link <?= $isPath('') ? 'active' : '' ?>" href="<?= BASE_URL ?: '/' ?>">Trang chủ</a>
            </div>
            <div class="es-nav-item es-category-menu">
                <a class="es-nav-link <?= $isPath('category') ? 'active' : '' ?>" href="<?= BASE_URL ?>/category">Danh mục <span class="nav-caret">⌄</span></a>
                <div class="es-nav-dropdown es-category-dropdown">
                    <div class="dropdown-title">Khám phá ESFAST</div>
                    <a href="<?= BASE_URL ?>/products"><span>01</span><div><strong>Sản phẩm</strong><small>Showroom & các mẫu xe</small></div></a>
                    <a href="<?= BASE_URL ?>/promotions"><span>02</span><div><strong>Khuyến mại</strong><small>Ưu đãi mới nhất</small></div></a>
                    <a href="<?= BASE_URL ?>/about"><span>03</span><div><strong>Giới thiệu</strong><small>Về thương hiệu ESFAST</small></div></a>
                    <a href="<?= BASE_URL ?>/contact"><span>04</span><div><strong>Liên hệ</strong><small>Showroom & tư vấn</small></div></a>
                    <a href="<?= BASE_URL ?>/battery-swap"><span>05</span><div><strong>Đổi pin</strong><small>Gói pin theo tháng</small></div></a>
                </div>
            </div>
        </nav>

        <form class="es-search" action="<?= BASE_URL ?>/products" method="get" role="search">
            <input name="q" value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Tìm mẫu xe, SKU, pin...">
            <button type="submit">Tìm</button>
        </form>

        <div class="es-actions">
            <a class="es-icon" href="<?= BASE_URL ?>/cart" title="Giỏ hàng" aria-label="Giỏ hàng">
                🛒<span class="badge"><?= (int)$cartCount ?></span>
            </a>

            <?php if ($currentUser): ?>
                <a class="es-user" href="<?= BASE_URL ?>/account" title="Tài khoản cá nhân">
                    <span class="avatar"><?= htmlspecialchars(strtoupper(substr($currentUser['full_name'] ?: 'U', 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="name">Xin chào, <?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
                <a class="es-icon" href="<?= BASE_URL ?>/orders" title="Đơn hàng của tôi" aria-label="Đơn hàng">📦</a>
                <a class="es-icon" href="<?= BASE_URL ?>/auth/logout" title="Đăng xuất" aria-label="Đăng xuất">↪</a>
            <?php else: ?>
                <div class="es-auth">
                    <a href="<?= BASE_URL ?>/auth/login">Đăng nhập</a>
                    <a class="primary" href="<?= BASE_URL ?>/auth/register">Đăng ký</a>
                </div>
            <?php endif; ?>

            <details class="es-mobile-menu">
                <summary aria-label="Mở menu">☰</summary>
                <div class="es-mobile-drawer">
                    <form action="<?= BASE_URL ?>/products" method="get" style="display:flex;gap:6px;margin-bottom:6px">
                        <input name="q" value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Tìm mẫu xe..." style="flex:1;padding:8px 10px;border:1px solid #cbd5e1;border-radius:8px;font:inherit">
                        <button class="btn btn-primary btn-sm" type="submit">Tìm</button>
                    </form>
                    <a class="<?= $isPath('') ? 'active' : '' ?>" href="<?= BASE_URL ?: '/' ?>">Trang chủ</a>
                    <div class="mobile-category-title">Danh mục</div>
                    <a href="<?= BASE_URL ?>/products">Sản phẩm</a>
                    <a href="<?= BASE_URL ?>/promotions">Khuyến mại</a>
                    <a href="<?= BASE_URL ?>/about">Giới thiệu</a>
                    <a href="<?= BASE_URL ?>/contact">Liên hệ</a>
                    <a href="<?= BASE_URL ?>/battery-swap">Đổi pin</a>
                    <?php if ($currentUser): ?>
                        <hr style="border:0;border-top:1px solid #e2e8f0;margin:4px 0">
                        <a href="<?= BASE_URL ?>/account">Tài khoản (<?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?>)</a>
                        <a href="<?= BASE_URL ?>/orders">Đơn hàng của tôi</a>
                        <a href="<?= BASE_URL ?>/payment">Lịch sử thanh toán</a>
                        <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                            <a href="<?= BASE_URL ?>/admin">Quản trị Admin</a>
                        <?php endif; ?>
                        <a href="<?= BASE_URL ?>/auth/logout" style="color:#dc2626">Đăng xuất</a>
                    <?php endif; ?>
                </div>
            </details>
        </div>
    </div>
</header>

<?php foreach (['success' => 'flash-success', 'error' => 'flash-error', 'warning' => 'flash-warning', 'info' => 'flash-info'] as $key => $class):
    if (Session::hasFlash($key)): ?>
    <div class="flash <?= $class ?>"><?= nl2br(htmlspecialchars((string)Session::getFlash($key), ENT_QUOTES, 'UTF-8')) ?></div>
<?php endif; endforeach; ?>
<main>
