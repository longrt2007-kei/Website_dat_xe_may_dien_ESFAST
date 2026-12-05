<?php
use App\Core\Session;
use App\Helpers\CsrfHelper;
$isAdmin = false;
$prefillUsername = (string)(Session::getFlash('reg_login_hint') ?? '');
require APP_PATH . '/Views/layouts/header.php';
?>
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/auth.css?v=9">
<div class="auth-pro-page">
  <div class="auth-pro-backdrop"></div>
  <div class="auth-pro-container">
    <div class="auth-pro-topbar">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?= BASE_URL ?: '/' ?>">Trang chủ</a>
        <span>›</span>
        <strong>Đăng nhập tài khoản ESFAST</strong>
      </nav>
      <div class="auth-support-pill">
        <span class="pulse-dot"></span>
        <span>Hỗ trợ 24/7: <strong><?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?></strong></span>
      </div>
    </div>

    <div class="auth-pro-shell">
      <section class="auth-pro-showcase">
        <div class="auth-showcase-top">
          <span class="auth-pro-eyebrow">⚡ ESFAST ID · HỆ SINH THÁI XE ĐIỆN</span>
          <h1>Khởi đầu hành trình xanh cùng <span>ESFAST OS</span></h1>
          <p>Kết nối xe máy điện thông minh theo thời gian thực, đặt xe trực tuyến, theo dõi đơn hàng và quản lý gói thuê pin trong một tài khoản duy nhất.</p>
        </div>

        <div class="auth-showcase-visual">
          <img src="<?= ASSETS_URL ?>/images/ai_auth_showcase.jpg" alt="ESFAST Smart Electric">
          <div class="auth-telemetry-bar">
            <div class="telemetry-chip">
              <span class="pulse-dot"></span>
              <div>
                <small>ESFAST CLOUD</small>
                <strong>Đồng bộ 24/7</strong>
              </div>
            </div>
            <div class="telemetry-chip metric">
              <small>CÔNG NGHỆ PIN LFP</small>
              <strong>160 km / lần sạc</strong>
            </div>
          </div>
        </div>

        <div class="auth-pro-features">
          <div class="auth-feature-pill">
            <span>⚡</span>
            <div>
              <strong>Đặt xe nhanh</strong>
              <small>Giữ suất ưu đãi</small>
            </div>
          </div>
          <div class="auth-feature-pill">
            <span>📦</span>
            <div>
              <strong>Theo dõi đơn</strong>
              <small>Cập nhật tức thì</small>
            </div>
          </div>
          <div class="auth-feature-pill">
            <span>🔋</span>
            <div>
              <strong>Đổi pin 24/7</strong>
              <small>500+ trạm toàn quốc</small>
            </div>
          </div>
        </div>
      </section>

      <section class="auth-pro-card">
        <div class="auth-pro-card-head">
          <div class="auth-card-badges">
            <span class="status-badge badge-blue">ĐĂNG NHẬP TÀI KHOẢN</span>
            <span class="auth-ssl-badge">🔒 Bảo mật SSL 256-bit</span>
          </div>
          <h2>Đăng nhập tài khoản ESFAST</h2>
          <p>Truy cập lịch sử đặt xe, theo dõi đơn hàng và quản lý gói pin của bạn.</p>
        </div>

        <form action="<?= BASE_URL ?>/auth/handle-login" method="post" class="auth-pro-form">
          <?= CsrfHelper::field() ?>
          <div class="auth-pro-field">
            <label for="login-username">Tài khoản hoặc Email *</label>
            <div class="auth-input-box">
              <span class="auth-input-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </span>
              <input id="login-username" required name="username" autocomplete="username" value="<?= htmlspecialchars($prefillUsername, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập tài khoản hoặc email">
            </div>
          </div>

          <div class="auth-pro-field">
            <div class="auth-label-row">
              <label for="login-password">Mật khẩu *</label>
              <a class="auth-forgot-link" href="<?= BASE_URL ?>/contact">Cần hỗ trợ?</a>
            </div>
            <div class="auth-input-box">
              <span class="auth-input-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              </span>
              <input id="login-password" required type="password" name="password" autocomplete="current-password" placeholder="Nhập mật khẩu của bạn">
            </div>
          </div>

          <button class="auth-pro-submit" type="submit">Đăng nhập ngay →</button>
        </form>

        <div class="auth-pro-divider"><span>HOẶC TRẢI NGHIỆM NHANH</span></div>

        <div class="fixed-access-box">
          <div class="fixed-access-head">
            <span>Tài khoản dùng thử hệ thống</span>
            <small>1-Click Login</small>
          </div>
          <div class="fixed-account-grid">
            <form action="<?= BASE_URL ?>/auth/handle-login" method="post" class="fixed-account customer">
              <?= CsrfHelper::field() ?>
              <input type="hidden" name="username" value="customer">
              <input type="hidden" name="password" value="123456">
              <div class="fixed-account-top">
                <span class="fixed-icon">👤</span>
                <div>
                  <span class="fixed-role-tag client">CUSTOMER</span>
                  <strong>Khách hàng</strong>
                </div>
              </div>
              <div class="fixed-creds">
                <span>TK: <code>customer</code></span>
                <span>MK: <code>123456</code></span>
              </div>
              <button type="submit">Đăng nhập →</button>
            </form>

            <form action="<?= BASE_URL ?>/auth/handle-login" method="post" class="fixed-account admin">
              <?= CsrfHelper::field() ?>
              <input type="hidden" name="username" value="admin">
              <input type="hidden" name="password" value="admin123">
              <div class="fixed-account-top">
                <span class="fixed-icon">🛡</span>
                <div>
                  <span class="fixed-role-tag admin">ADMIN</span>
                  <strong>Quản trị viên</strong>
                </div>
              </div>
              <div class="fixed-creds">
                <span>TK: <code>admin</code></span>
                <span>MK: <code>admin123</code></span>
              </div>
              <button type="submit">Vào Admin →</button>
            </form>
          </div>
        </div>

        <div class="auth-pro-register">
          Chưa có tài khoản ESFAST? <a href="<?= BASE_URL ?>/auth/register">Đăng ký tài khoản mới ngay</a>
        </div>
        <div class="auth-pro-note">
          Lưu ý: Tài khoản demo dùng để kiểm thử nhanh phân hệ Khách hàng và Quản trị trên hệ thống thử nghiệm.
        </div>
      </section>
    </div>

    <div class="auth-trust-strip">
      <div>
        <span>🔒</span>
        <div>
          <strong>Bảo mật đa tầng</strong>
          <small>Mã hóa chuẩn SSL 256-bit</small>
        </div>
      </div>
      <div>
        <span>⚡</span>
        <div>
          <strong>Đồng bộ hệ sinh thái</strong>
          <small>1 tài khoản cho mọi dịch vụ</small>
        </div>
      </div>
      <div>
        <span>🎧</span>
        <div>
          <strong>Hỗ trợ 24/7</strong>
          <small>Tổng đài <?= htmlspecialchars(HOTLINE, ENT_QUOTES, 'UTF-8') ?></small>
        </div>
      </div>
      <div>
        <span>🌱</span>
        <div>
          <strong>Mạng lưới xanh</strong>
          <small>Phủ sóng trạm đổi pin toàn quốc</small>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
