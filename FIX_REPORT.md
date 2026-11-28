# ESFAST — Báo cáo bản sửa

## Đã sửa

1. **Router MVC**
   - Hỗ trợ route sạch `/products`, `/products/detail/1`.
   - Hỗ trợ route `.html` cũ như `/products.html`.
   - Tách rõ Client/Admin.
   - Không phụ thuộc `.htaccess` khi dùng PHP built-in server nếu document root là thư mục dự án.

2. **Laragon**
   - Cấu hình mặc định `duan_ecommerce`.
   - Hướng dẫn chạy bằng Apache + MySQL Laragon.
   - Sửa lỗi URL/document root gây 404.

3. **Giao diện**
   - Tạo layout header/footer dùng chung.
   - Header thương hiệu ESFAST được đồng bộ Client/Admin.
   - Admin có thêm thanh điều hướng quản trị nhưng giữ cùng nhận diện thương hiệu.

4. **Client**
   - Trang chủ.
   - Showroom + tìm kiếm/lọc.
   - Chi tiết xe + biến thể + thông số + sản phẩm liên quan.
   - Giỏ hàng.
   - Voucher.
   - Checkout.
   - Xác nhận cọc.
   - Lịch sử đơn.
   - Chi tiết đơn.
   - Tất toán phần còn lại.
   - Đăng nhập/đăng ký.
   - Hồ sơ + đổi mật khẩu.
   - Giới thiệu/liên hệ/đổi pin/lái thử.
   - Ưu đãi/tin tức/so sánh.

5. **Admin**
   - Dashboard.
   - CRUD xe cơ bản.
   - Danh mục.
   - Đơn hàng.
   - Duyệt cọc.
   - Cập nhật trạng thái đơn.
   - Khách hàng.
   - Voucher.
   - Banner.
   - Thanh toán.
   - Báo cáo.
   - Lái thử.
   - Cài đặt.

6. **Bảo mật luồng**
   - Không cho khách chưa đăng nhập vào Checkout/Orders.
   - Khách chỉ xem được đơn của chính mình.
   - Admin mới vào khu vực quản trị.
   - Không còn tự động thêm xe vào giỏ khi mở trang giỏ hàng.
   - Không để khách xem toàn bộ đơn hàng của người khác.

7. **Database**
   - Giữ tên database `duan_ecommerce`.
   - Seed tài khoản dev:
     - `admin / admin123`
     - `customer / 123456`

## Kiểm tra

- PHP syntax check: toàn bộ file PHP không có lỗi cú pháp.
- Router test: `/`, `/products`, `/products.html`, `/cart`, `/auth/login`, `/page/about` hoạt động.
- Route cần đăng nhập chuyển về trang login thay vì lỗi 404.
