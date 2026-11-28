<?php
use App\Helpers\FormatHelper;

$isAdmin = true;
require APP_PATH . '/Views/layouts/header.php';
?>
<div class="admin-page-head">
    <div>
        <span class="admin-kicker">PROMOTION CODES</span>
        <h1>Quản lý Voucher &amp; Khuyến mãi</h1>
        <p>Tạo mã giảm giá theo phần trăm hoặc số tiền cố định và theo dõi lượt sử dụng.</p>
    </div>
    <span class="admin-head-chip"><?= count($vouchers) ?> voucher</span>
</div>

<div class="admin-split-layout">
    <section class="admin-card">
        <div class="admin-card-head">
            <div>
                <h3>Tạo mã Voucher mới</h3>
                <p>Mã được kiểm tra hợp lệ hoàn toàn ở máy chủ khi khách thanh toán.</p>
            </div>
        </div>
        <form action="<?= BASE_URL ?>/admin/vouchers/store" method="post">
            <div class="field"><label>Mã Voucher *</label><input required name="code" placeholder="VD: ESFAST2026"></div>
            <div class="field" style="margin-top:10px"><label>Tên chương trình</label><input name="name" placeholder="VD: Ưu đãi đặt cọc tháng mới"></div>
            <div class="form-grid" style="margin-top:10px">
                <div class="field">
                    <label>Loại giảm</label>
                    <select name="type">
                        <option value="fixed">Số tiền (₫)</option>
                        <option value="percentage">Phần trăm (%)</option>
                    </select>
                </div>
                <div class="field"><label>Giá trị *</label><input required type="number" name="value" min="1" placeholder="500000"></div>
            </div>
            <div class="form-grid" style="margin-top:10px">
                <div class="field"><label>Đơn tối thiểu (₫)</label><input type="number" name="min_order" value="0"></div>
                <div class="field"><label>Giới hạn lượt dùng</label><input type="number" name="usage_limit" value="100"></div>
            </div>
            <button class="btn btn-primary" style="margin-top:14px;width:100%" type="submit">+ Phát hành Voucher</button>
        </form>
    </section>

    <section class="admin-card admin-table-card">
        <div class="admin-table-title">
            <div>
                <h3>Danh sách mã giảm giá</h3>
                <p>Hiển thị trạng thái kích hoạt và tỷ lệ sử dụng.</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table admin-modern-table">
                <thead>
                    <tr>
                        <th>Mã &amp; Chương trình</th>
                        <th>Mức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Lượt dùng</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vouchers as $v): ?>
                    <tr>
                        <td>
                            <span class="voucher-code" style="padding:4px 9px;font-size:12px"><?= htmlspecialchars($v['code'], ENT_QUOTES, 'UTF-8') ?></span>
                            <br><small class="muted"><?= htmlspecialchars($v['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                        </td>
                        <td>
                            <strong><?= $v['type'] === 'percentage' ? ((float)$v['value'] . '%') : FormatHelper::formatMoney($v['value']) ?></strong>
                        </td>
                        <td><?= FormatHelper::formatMoney((float)($v['min_order'] ?? 0)) ?></td>
                        <td><?= (int)$v['used_count'] ?> / <?= (int)$v['usage_limit'] ?></td>
                        <td>
                            <span class="status-pill <?= !empty($v['is_active']) ? 'success' : 'muted' ?>">
                                <?= !empty($v['is_active']) ? 'Đang bật' : 'Tạm tắt' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php require APP_PATH . '/Views/layouts/footer.php'; ?>
