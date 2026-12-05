# ESFAST V3 — UI/UX Professional Update

## Đã thay đổi
- Client header giữ nguyên cấu trúc, chỉ giữ `Trang chủ` và `Danh mục` ở navigation chính; toàn bộ trang mới nằm trong dropdown Danh mục.
- Đổi ảnh minh họa xe sang ảnh chụp xe thực từ nguồn công khai (Wikimedia Commons/Pexels), không dùng ảnh vẽ/vector.
- Hero/banner ưu tiên một mẫu xe duy nhất, bố cục product-first.
- Viết lại `about`, `battery_swap`, `contact`, `promotions` theo phong cách landing page hiện đại.
- Đổi pin có khu vực mặc định Hà Nội và 3 gói Eco/Smart/Pro theo tháng; lựa chọn được lưu cho chu kỳ tiếp theo bằng Session.
- Admin giữ nguyên nghiệp vụ cũ, đồng thời làm lại visual system: sidebar, topbar, page header, cards, table, badge, plan cards, responsive.
- Admin bổ sung màn hình xem yêu cầu liên hệ và màn hình quản lý/hiển thị gói đổi pin.
- Chi tiết đơn hàng đã có sẵn dữ liệu khách hàng, sản phẩm, ảnh order item, phương thức/trạng thái thanh toán; giao diện được giữ để tiếp tục nâng cấp.

## Kiểm tra
- PHP syntax: 0 lỗi.
- Router các trang mới: `/about`, `/battery-swap`, `/contact`, `/promotions`.
- Admin route mới: `/admin/contacts`, `/admin/battery`.
- Không tạo file JavaScript mới.
