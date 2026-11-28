# ESFAST Smart Electric — PHP MVC/OOP

## 1. Chạy bằng Laragon

**Khuyến nghị:** dùng Apache + MySQL của Laragon, không cần `php -S`.

1. Đặt thư mục dự án vào:
   `C:\laragon\www\DuAN-MVC`
2. Mở Laragon → **Start All**.
3. Mở phpMyAdmin và import:
   `database/duan_ecommerce.sql`
4. Database mặc định:
   - Host: `127.0.0.1`
   - Port: `3306`
   - Database: `duan_ecommerce`
   - User: `root`
   - Password: trống
5. Truy cập:
   `http://localhost/DuAN-MVC/`

Nếu giữ nguyên cấu trúc thư mục ZIP hiện tại, URL sẽ là:
`http://localhost/DuAN-MVC_ESFAST_database_fixed/DuAN-MVC/`

### Nếu muốn dùng PHP built-in server

Phải chạy **đúng thư mục chứa `index.php`**:

```powershell
cd C:\laragon\www\DuAN-MVC
& "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" -S localhost:8000
```

Sau đó mở `http://localhost:8000/`.

Không chạy `php -S` từ `C:\Users\Admin` vì PHP sẽ dùng thư mục đó làm document root và `/`, `/products.html` sẽ trả 404.

## 2. Tài khoản seed

Sau khi import `duan_ecommerce.sql`:

- Admin: `admin` / `admin123`
- Customer: `customer` / `123456`

## 3. Luồng Client

Trang chủ → Showroom → Chi tiết xe → Chọn phiên bản → Giỏ hàng → Voucher → Checkout → Tạo đơn → Xác nhận cọc → Admin duyệt cọc → Customer xem đơn → Tất toán → Hoàn tất.

Các route chính:

- `/`
- `/products`
- `/products/detail/{id}`
- `/cart`
- `/checkout`
- `/checkout/deposit/{id}`
- `/orders`
- `/orders/detail/{id}`
- `/orders/payment/{id}`
- `/auth/login`
- `/auth/register`
- `/auth/account`
- `/page/test-ride`
- `/page/about`
- `/page/contact`
- `/page/battery-swap`

Các URL `.html` cũ như `/products.html`, `/about.html` vẫn được router hỗ trợ khi chạy đúng document root.

## 4. Luồng Admin

Admin đăng nhập → Dashboard → Xe điện → Danh mục → Đơn hàng → Duyệt cọc → Khách hàng → Voucher → Banner → Thanh toán → Báo cáo → Lái thử → Cài đặt.

## 5. Kiến trúc

- `app/Core`: Router, Controller, Model, Session.
- `app/Controllers`: Client và Admin.
- `app/Models`: PDO/Prepared Statements.
- `app/Views`: giao diện MVC mới.
- `app/Views/layouts`: header/footer dùng chung.
- `assets`: CSS/JS.
- `database`: schema + seed.

Header thương hiệu được dùng chung giữa Client và Admin; Admin có thêm thanh điều hướng quản trị riêng bên dưới header.

## 6. Kiểm tra

Tất cả file PHP trong bản sửa đã được kiểm tra syntax bằng PHP CLI. Router cũng được kiểm tra với các route `/`, `/products`, `/products.html`, `/cart`, `/auth/login`, `/page/about` và các route Admin.

## PHP-ONLY MVC
- No application `.html` files.
- No application `.js` files.
- All pages are rendered by PHP MVC Views.
- Browser interactions that affect business data use normal HTML forms + POST/redirect, handled by Controllers.
- CSS/images remain static assets because they are presentation resources, not application source code.
