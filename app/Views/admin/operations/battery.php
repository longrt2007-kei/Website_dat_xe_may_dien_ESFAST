<?php $isAdmin=true; require APP_PATH . '/Views/layouts/header.php'; ?>
<div class="admin-page-head">
  <div><span class="admin-kicker">BATTERY NETWORK</span><h1>Quản lý đổi pin</h1><p>Quản lý giá gói pin, trạng thái cung cấp và khu vực hỗ trợ trên toàn hệ thống.</p></div>
  <div class="admin-head-chip"><?= count($batteryPlans) ?> gói · <?= count($locations) ?> khu vực</div>
</div>

<div class="admin-card admin-table-card">
  <div class="admin-table-title"><div><h3>Gói pin đang cung cấp</h3><p>Thay đổi giá hoặc mô tả tại đây; khách hàng sẽ nhìn thấy cấu hình mới sau khi lưu.</p></div></div>
  <div class="battery-admin-grid">
    <?php foreach($batteryPlans as $p): ?>
      <form class="battery-admin-card" action="<?= BASE_URL ?>/admin/battery/update-battery-plan/<?= (int)$p['id'] ?>" method="post">
        <?= \App\Helpers\CsrfHelper::field() ?>
        <div class="battery-admin-top"><span class="battery-admin-icon">⚡</span><span class="status-pill <?= !empty($p['is_active']) ? 'success' : 'muted' ?>"><?= !empty($p['is_active']) ? 'Đang cung cấp' : 'Đang ẩn' ?></span></div>
        <div class="field"><label>Tên gói</label><input name="name" value="<?= htmlspecialchars($p['name']) ?>" required></div>
        <div class="field"><label>Giá / tháng (₫)</label><input type="number" min="0" step="1000" name="price" value="<?= (int)$p['price'] ?>" required></div>
        <div class="field"><label>Mô tả</label><input name="description" value="<?= htmlspecialchars($p['description']) ?>" required></div>
        <label class="battery-check"><input type="checkbox" name="is_active" value="1" <?= !empty($p['is_active'])?'checked':'' ?>> Hiển thị cho khách hàng</label>
        <button class="btn btn-primary btn-sm" type="submit">Lưu thay đổi</button>
      </form>
    <?php endforeach; ?>
  </div>
</div>

<div class="admin-card" style="margin-top:18px">
  <div class="admin-table-title"><div><h3>Khu vực đổi pin</h3><p>Các lựa chọn được hiển thị trong trang Đổi pin; ưu tiên khu vực Hà Nội và vùng lân cận.</p></div></div>
  <div class="admin-location-grid">
    <?php foreach($locations as $loc): ?><div class="admin-location-card"><span>📍</span><div><strong><?= htmlspecialchars($loc['name']) ?></strong><small><?= htmlspecialchars($loc['district']) ?></small></div><span class="status-pill success">Đang hoạt động</span></div><?php endforeach; ?>
  </div>
</div>

<div class="admin-card battery-flow-card" style="margin-top:18px">
  <div><span class="admin-kicker">CUSTOMER FLOW</span><h3>Luồng đổi gói của khách hàng</h3></div>
  <div class="battery-flow"><span>1. Chọn xe / gói pin</span><b>→</b><span>2. Chọn khu vực</span><b>→</b><span>3. Nâng cấp gói</span><b>→</b><span>4. Thanh toán</span><b>→</b><span>5. Áp dụng tháng sau</span></div>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
