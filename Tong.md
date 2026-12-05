# BỘ QUY TẮC PHÁT TRIỂN DỰ ÁN CHO AI (VIBE CODING RULES)
# DỰ ÁN: ESFAST E-COMMERCE — PHP MVC + OOP + PDO

> **Mục tiêu:** Đây là bộ quy tắc bắt buộc dành cho AI và lập trình viên khi sửa, bổ sung hoặc mở rộng website ESFAST. Hệ thống phải được tổ chức theo MVC rõ ràng, backend 100% PHP OOP, sử dụng PDO + Prepared Statements, các luồng nghiệp vụ liên kết xuyên suốt và giao diện Client/Admin thống nhất.
>
> **Nguyên tắc quan trọng:** Không được tự ý phá vỡ giao diện, nghiệp vụ đang hoạt động hoặc cấu trúc dữ liệu hiện có. Khi bổ sung chức năng phải tích hợp vào luồng hiện tại thay vì tạo một hệ thống rời rạc.

---

## 1. MỤC TIÊU TỔNG THỂ

AI khi làm việc với dự án phải đảm bảo:

1. Website hoạt động như một hệ thống E-Commerce hoàn chỉnh.
2. Kiến trúc **MVC** được phân tách rõ ràng.
3. Backend sử dụng **100% PHP OOP**.
4. Không sử dụng `mysqli_*`, `mysql_*`.
5. CSDL bắt buộc dùng **PDO + Prepared Statements**.
6. Không tạo file chức năng bằng `.html`, `.htm`, `.js`.
7. Các giao diện trang được render bằng **PHP View**.
8. CSS có thể sử dụng để giữ nguyên giao diện.
9. JavaScript cũ nếu đang tồn tại phải được loại bỏ hoặc chuyển logic sang PHP/server-side khi chức năng cho phép; không tạo thêm file `.js` mới.
10. Tất cả URL phải đi qua Router trung tâm.
11. Client và Admin phải sử dụng hệ thống Header/Footer/Layout thống nhất.
12. Các trang phải có thể chuyển qua lại với nhau theo đúng nghiệp vụ.
13. Không tạo các trang "chết", không có liên kết hoặc không có Controller xử lý.
14. Mọi chức năng CRUD phải kết nối thật với Database.
15. Mọi thay đổi dữ liệu quan trọng phải kiểm tra quyền và tính hợp lệ.
16. Giao diện phải chuyên nghiệp, responsive và đồng bộ.
17. Không làm mất các chức năng cũ đang hoạt động nếu không có yêu cầu thay thế rõ ràng.

---

# PHẦN 2 — KIẾN TRÚC MVC BẮT BUỘC

## 2.1. Cấu trúc thư mục chuẩn

AI phải duy trì cấu trúc tương tự:

```text
ESFAST/
│
├── app/
│   ├── Core/
│   │   ├── App.php
│   │   ├── Controller.php
│   │   ├── Model.php
│   │   ├── Database.php
│   │   ├── Router.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   └── Session.php
│   │
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── OrderController.php
│   │   ├── PaymentController.php
│   │   ├── VoucherController.php
│   │   ├── AccountController.php
│   │   └── AdminController.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── ProductVariant.php
│   │   ├── Cart.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Payment.php
│   │   ├── Voucher.php
│   │   ├── Review.php
│   │   └── Notification.php
│   │
│   ├── Views/
│   │   ├── layouts/
│   │   │   ├── client.php
│   │   │   ├── admin.php
│   │   │   ├── header.php
│   │   │   ├── admin_header.php
│   │   │   ├── footer.php
│   │   │   └── admin_footer.php
│   │   │
│   │   ├── client/
│   │   │   ├── home/
│   │   │   ├── auth/
│   │   │   ├── products/
│   │   │   ├── categories/
│   │   │   ├── cart/
│   │   │   ├── checkout/
│   │   │   ├── payment/
│   │   │   ├── orders/
│   │   │   ├── account/
│   │   │   └── errors/
│   │   │
│   │   └── admin/
│   │       ├── dashboard/
│   │       ├── products/
│   │       ├── categories/
│   │       ├── variants/
│   │       ├── orders/
│   │       ├── users/
│   │       ├── vouchers/
│   │       ├── payments/
│   │       ├── reviews/
│   │       └── settings/
│   │
│   ├── Helpers/
│   │   ├── AuthHelper.php
│   │   ├── CartHelper.php
│   │   ├── FormatHelper.php
│   │   ├── ValidationHelper.php
│   │   ├── UploadHelper.php
│   │   ├── MailHelper.php
│   │   └── RecommendationHelper.php
│   │
│   └── Services/
│       ├── AuthService.php
│       ├── ProductService.php
│       ├── OrderService.php
│       ├── PaymentService.php
│       ├── VoucherService.php
│       ├── RecommendationService.php
│       └── InvoiceService.php
│
├── config/
│   ├── config.php
│   ├── Database.php
│   └── mail.php
│
├── public/
│   ├── assets/
│   ├── css/
│   ├── images/
│   └── index.php
│
├── database/
│   └── *.sql
│
├── .env
├── .htaccess
├── index.php
├── README.md
└── AI_RULES.md
```

### Quy tắc:

- `Models` chỉ làm việc với dữ liệu.
- `Controllers` tiếp nhận Request và điều phối nghiệp vụ.
- `Views` chỉ hiển thị dữ liệu.
- `Services` xử lý nghiệp vụ phức tạp.
- `Helpers` chứa các tiện ích dùng chung.
- `Core` chứa nền tảng MVC.
- Không đặt SQL trong View.
- Không đặt HTML giao diện trong Model.
- Không truy vấn Database trực tiếp trong Controller nếu nghiệp vụ có thể đặt trong Model/Service.
- Không tạo logic nghiệp vụ lớn trong View.

---

# PHẦN 3 — PHP OOP 100%

## 3.1. Quy định bắt buộc

Toàn bộ backend phải sử dụng Class.

Ví dụ:

```php
class ProductController extends Controller
{
    private ProductService $productService;

    public function __construct()
    {
        $this->productService = new ProductService();
    }
}
```

Model:

```php
class Product extends Model
{
    private string $table = 'products';

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM products WHERE id = :id LIMIT 1"
        );

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
```

## 3.2. Kế thừa

Bắt buộc sử dụng kế thừa:

```php
class ProductController extends Controller
class AdminController extends Controller
class Product extends Model
class Order extends Model
```

## 3.3. Đóng gói

Thuộc tính phải sử dụng:

- `private`
- `protected`

Không sử dụng thuộc tính public nếu không cần thiết.

---

# PHẦN 4 — PDO VÀ BẢO MẬT DATABASE

## 4.1. Tuyệt đối cấm

```php
mysqli_connect()
mysqli_query()
mysqli_fetch_assoc()
mysql_query()
```

Cấm nối biến trực tiếp vào SQL:

```php
$sql = "SELECT * FROM users WHERE id = $id";
```

## 4.2. Bắt buộc Prepared Statement

```php
$stmt = $this->db->prepare(
    "SELECT * FROM users WHERE id = :id"
);

$stmt->execute([
    'id' => $id
]);
```

## 4.3. PDO phải cấu hình an toàn

```php
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
PDO::ATTR_EMULATE_PREPARES => false
```

## 4.4. Transaction

Các luồng:

```text
Tạo đơn hàng
    ↓
Tạo Order
    ↓
Tạo Order Items
    ↓
Trừ tồn kho
    ↓
Áp voucher
    ↓
Tạo Payment
    ↓
Commit
```

phải sử dụng:

```php
$this->db->beginTransaction();

try {
    // xử lý

    $this->db->commit();
} catch (Throwable $e) {
    $this->db->rollBack();
    throw $e;
}
```

---

# PHẦN 5 — ROUTER VÀ URL

## 5.1. Tất cả request phải qua Router

Không truy cập trực tiếp:

```text
/products.html
/product.php
/admin.html
```

Sử dụng URL MVC:

```text
/product
/product/detail/15
/product/category/2
/cart
/checkout
/order/detail/15
/auth/login
/auth/register
/admin
/admin/products
/admin/products/create
```

## 5.2. `index.php`

`index.php` là Front Controller.

Luồng:

```text
Browser
   ↓
.htaccess
   ↓
index.php
   ↓
Router
   ↓
Controller
   ↓
Service
   ↓
Model
   ↓
PDO / Database
   ↓
Controller
   ↓
View PHP
   ↓
Browser
```

---

# PHẦN 6 — `.HTACCESS`

`.htaccess` phải chuyển request về Front Controller.

Mục tiêu:

```text
domain.com/
domain.com/product
domain.com/product/detail/10
domain.com/cart
domain.com/admin
```

đều được Router xử lý.

Không tạo các URL `.html`.

---

# PHẦN 7 — QUY TẮC VIEW PHP

## 7.1. Không tạo file `.html`

Toàn bộ trang giao diện phải là:

```text
.php
```

Ví dụ:

```text
home.php
product_detail.php
cart.php
checkout.php
login.php
dashboard.php
```

## 7.2. View được phép chứa HTML

Yêu cầu "100% PHP" được hiểu là:

- Không tạo file `.html`.
- Không tạo trang `.js`.
- Các View sử dụng file `.php`.
- PHP View có thể chứa HTML để render giao diện.
- CSS được giữ lại hoặc tổ chức lại để bảo toàn thiết kế.

Ví dụ hợp lệ:

```php
<?php foreach ($products as $product): ?>

    <div class="product-card">
        <h3><?= htmlspecialchars($product['name']) ?></h3>

        <span>
            <?= formatMoney($product['price']) ?>
        </span>
    </div>

<?php endforeach; ?>
```

---

# PHẦN 8 — HEADER VÀ FOOTER ĐỒNG BỘ

## 8.1. Client

Tất cả Client Page phải dùng:

```text
app/Views/layouts/client.php
app/Views/layouts/header.php
app/Views/layouts/footer.php
```

Không copy Header sang từng trang.

## 8.2. Admin

Tất cả Admin Page phải dùng:

```text
app/Views/layouts/admin.php
app/Views/layouts/admin_header.php
app/Views/layouts/admin_footer.php
```

## 8.3. Header Client bắt buộc

Header Client phải thống nhất trên:

- Trang chủ
- Danh mục
- Danh sách sản phẩm
- Chi tiết sản phẩm
- Giỏ hàng
- Checkout
- Thanh toán
- Đơn hàng
- Tài khoản
- Lịch sử đơn hàng

Header cần có:

```text
Logo ESFAST
Trang chủ
Danh mục
Sản phẩm
Khuyến mãi
Giới thiệu
Liên hệ
Tìm kiếm
Giỏ hàng
Tài khoản
```

Nếu đăng nhập:

```text
Xin chào, [Tên]
Tài khoản
Đơn hàng
Đăng xuất
```

Nếu chưa đăng nhập:

```text
Đăng nhập
Đăng ký
```

## 8.4. Header Admin

Admin Header phải cố định và thống nhất:

```text
Logo ESFAST ADMIN
Dashboard
Sản phẩm
Danh mục
Biến thể
Đơn hàng
Thanh toán
Khách hàng
Voucher
Đánh giá
Báo cáo
Cài đặt
Tài khoản Admin
Đăng xuất
```

Không được tạo mỗi trang một Header khác nhau.

---

# PHẦN 9 — CLIENT E-COMMERCE

## 9.1. Trang chủ

Trang chủ phải có:

- Header cố định
- Banner
- Danh mục nổi bật
- Sản phẩm nổi bật
- Sản phẩm mới
- Sản phẩm bán chạy
- Khuyến mãi
- Sản phẩm đề xuất
- Thông tin thương hiệu
- Footer

Luồng:

```text
Trang chủ
   ↓
Danh mục
   ↓
Sản phẩm
   ↓
Chi tiết sản phẩm
   ↓
Chọn biến thể
   ↓
Thêm giỏ hàng
```

---

# PHẦN 10 — SẢN PHẨM

Mỗi sản phẩm phải hỗ trợ:

- Tên
- SKU
- Mô tả
- Hình ảnh
- Giá
- Giá khuyến mãi
- Danh mục
- Thương hiệu
- Trạng thái
- Số lượng tồn
- Lượt xem
- Sản phẩm nổi bật

## Biến thể

Hỗ trợ:

```text
Màu sắc
Size
Phiên bản
SKU riêng
Giá riêng
Tồn kho riêng
Hình ảnh riêng
```

Luồng:

```text
Danh sách sản phẩm
      ↓
Chi tiết
      ↓
Chọn màu
      ↓
Chọn size/phiên bản
      ↓
Kiểm tra tồn kho
      ↓
Số lượng
      ↓
Thêm giỏ hàng
```

---

# PHẦN 11 — GIỎ HÀNG

Giỏ hàng dùng Session:

```text
$_SESSION['cart']
```

Phải hỗ trợ:

- Thêm sản phẩm
- Thay đổi số lượng
- Xóa sản phẩm
- Xóa toàn bộ
- Chọn biến thể
- Tính tiền
- Tính giảm giá
- Tính tổng
- Kiểm tra tồn kho

Luồng:

```text
Product
   ↓
Cart
   ↓
Update Cart
   ↓
Apply Voucher
   ↓
Checkout
```

---

# PHẦN 12 — CHECKOUT

Checkout phải kiểm tra:

- Người dùng
- Địa chỉ
- Số điện thoại
- Email
- Sản phẩm
- Biến thể
- Số lượng
- Tồn kho
- Voucher
- Tổng tiền
- Phương thức thanh toán

Không được tạo đơn nếu dữ liệu không hợp lệ.

---

# PHẦN 13 — ĐẶT HÀNG

Luồng chuẩn:

```text
Giỏ hàng
   ↓
Checkout
   ↓
Xác nhận thông tin
   ↓
Voucher
   ↓
Phương thức thanh toán
   ↓
Tạo Order
   ↓
Tạo Order Items
   ↓
Cập nhật tồn kho
   ↓
Tạo Payment
   ↓
Hiển thị kết quả
   ↓
Lịch sử đơn hàng
```

---

# PHẦN 14 — THANH TOÁN

Hỗ trợ các trạng thái:

```text
pending
processing
paid
failed
cancelled
refunded
```

Không được đánh dấu `paid` nếu chưa có xác nhận hợp lệ.

---

# PHẦN 15 — VOUCHER

Voucher hỗ trợ:

```text
percentage
fixed
```

Kiểm tra:

- Mã tồn tại
- Đang hoạt động
- Ngày bắt đầu
- Ngày kết thúc
- Đơn tối thiểu
- Giới hạn sử dụng
- Số lượt đã sử dụng
- Người dùng có đủ điều kiện
- Không áp dụng nhiều lần trái quy định

Luồng:

```text
Cart
 ↓
Nhập Voucher
 ↓
VoucherService
 ↓
Kiểm tra điều kiện
 ↓
Tính giảm
 ↓
Checkout
 ↓
Order
```

---

# PHẦN 16 — TÀI KHOẢN VÀ RBAC

## Customer

Có thể:

- Đăng ký
- Đăng nhập
- Đăng xuất
- Quản lý hồ sơ
- Đổi mật khẩu
- Xem đơn hàng
- Xem chi tiết đơn
- Hủy đơn theo điều kiện
- Xem thanh toán
- Đánh giá sản phẩm

## Admin

Có quyền:

- Dashboard
- Sản phẩm
- Danh mục
- Biến thể
- Đơn hàng
- Khách hàng
- Voucher
- Thanh toán
- Đánh giá
- Báo cáo
- Cài đặt

## Bảo mật mật khẩu

Bắt buộc:

```php
password_hash($password, PASSWORD_BCRYPT);
```

và:

```php
password_verify($password, $hash);
```

---

# PHẦN 17 — GỢI Ý SẢN PHẨM

Khi xem chi tiết sản phẩm, hệ thống gợi ý sản phẩm liên quan theo thứ tự:

1. Cùng danh mục.
2. Cùng thương hiệu.
3. Giá tương đương ±25%.
4. Sản phẩm nổi bật.
5. Lượt xem cao.
6. Sản phẩm mới.
7. Không được hiển thị chính sản phẩm đang xem.

Hiển thị khoảng 4–8 sản phẩm.

---

# PHẦN 18 — ĐÁNH GIÁ SẢN PHẨM

Customer có thể:

```text
Đánh giá
 ↓
Chọn số sao
 ↓
Nhập nhận xét
 ↓
Gửi
 ↓
Admin kiểm duyệt
 ↓
Hiển thị
```

Không cho đánh giá nếu chưa mua sản phẩm khi hệ thống yêu cầu xác thực người mua.

---

# PHẦN 19 — EMAIL

Sử dụng:

```text
PHPMailer
```

Các email cần hỗ trợ:

- Đăng ký tài khoản
- Xác nhận đơn hàng
- Xác nhận thanh toán
- Thay đổi trạng thái đơn
- Hủy đơn
- Hóa đơn
- Thông báo khuyến mãi nếu có

Không hard-code thông tin SMTP trong Controller.

---

# PHẦN 20 — HÓA ĐƠN

InvoiceService chịu trách nhiệm tạo dữ liệu hóa đơn.

Hóa đơn cần có:

- Mã đơn
- Thông tin khách hàng
- Sản phẩm
- Biến thể
- Số lượng
- Đơn giá
- Giảm giá
- Thuế nếu áp dụng
- Tổng tiền
- Phương thức thanh toán
- Ngày tạo

---

# PHẦN 21 — ADMIN DASHBOARD

Dashboard phải có:

```text
Doanh thu
Đơn hàng
Đơn chờ xử lý
Đơn đã thanh toán
Khách hàng
Sản phẩm
Sản phẩm sắp hết
Voucher
```

Có thể bổ sung:

- Doanh thu theo ngày
- Doanh thu theo tháng
- Sản phẩm bán chạy
- Khách hàng mới
- Đơn hàng gần đây

Tất cả số liệu phải lấy từ Database thật.

---

# PHẦN 22 — QUẢN LÝ SẢN PHẨM ADMIN

Admin phải có:

```text
Danh sách
Thêm
Xem
Sửa
Xóa
Tìm kiếm
Lọc
Phân trang
Quản lý tồn kho
Quản lý biến thể
```

Luồng:

```text
Admin
 ↓
Products
 ↓
Create/Edit
 ↓
Validate
 ↓
ProductService
 ↓
Product Model
 ↓
PDO
 ↓
Database
 ↓
Redirect
 ↓
Danh sách sản phẩm
```

---

# PHẦN 23 — QUẢN LÝ ĐƠN HÀNG ADMIN

Admin có thể:

- Xem đơn
- Xem chi tiết
- Cập nhật trạng thái
- Kiểm tra thanh toán
- Xác nhận đơn
- Hủy đơn
- Xử lý hoàn tiền nếu hệ thống hỗ trợ

Trạng thái ví dụ:

```text
pending
confirmed
processing
shipping
completed
cancelled
refunded
```

Mỗi thay đổi trạng thái phải có kiểm tra trạng thái trước đó.

---

# PHẦN 24 — QUẢN LÝ KHÁCH HÀNG

Admin có thể:

- Xem danh sách
- Tìm kiếm
- Xem hồ sơ
- Khóa/mở khóa
- Xem lịch sử đơn hàng
- Xem tổng chi tiêu

Không cho Admin vô tình xóa dữ liệu quan trọng nếu dữ liệu đang được Order tham chiếu.

---

# PHẦN 25 — VALIDATION

Mọi dữ liệu từ:

```text
GET
POST
SESSION
COOKIE
UPLOAD
```

đều phải được kiểm tra.

Ví dụ:

```php
$email = filter_var($email, FILTER_VALIDATE_EMAIL);
```

Không tin tưởng dữ liệu từ Browser.

---

# PHẦN 26 — CSRF

Các Form POST quan trọng phải có CSRF Token:

```text
Login
Register
Add Product
Edit Product
Delete Product
Checkout
Payment
Voucher
Change Password
Update Order
```

Token phải được kiểm tra trước khi xử lý.

---

# PHẦN 27 — XSS

Khi hiển thị dữ liệu người dùng:

```php
htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
```

Không echo trực tiếp dữ liệu chưa xử lý.

---

# PHẦN 28 — UPLOAD ẢNH

Upload phải kiểm tra:

- MIME type
- Extension
- Kích thước
- Tên file
- Đường dẫn lưu
- Không cho upload file PHP thực thi

Tên file phải được tạo an toàn, không dùng trực tiếp tên file người dùng.

---

# PHẦN 29 — GIAO DIỆN

## Client

Giữ phong cách thương hiệu ESFAST.

Các yêu cầu:

- Header cố định
- Navigation rõ ràng
- Search dễ sử dụng
- Product Card đồng nhất
- Button thống nhất
- Typography thống nhất
- Responsive
- Mobile friendly
- Khoảng cách hợp lý
- Không để trang bị vỡ layout

## Admin

Thiết kế chuyên nghiệp:

- Sidebar cố định
- Header cố định
- Dashboard Card
- Table
- Form
- Modal khi cần
- Filter
- Search
- Pagination
- Status Badge
- Toast/Flash Message

---

# PHẦN 30 — CÁC TRANG BẮT BUỘC

## Client

```text
/
 /auth/login
 /auth/register
 /auth/logout
 /account
 /account/profile
 /product
 /product/detail/{id}
 /category
 /category/{id}
 /cart
 /checkout
 /payment
 /order
 /order/detail/{id}
 /order/cancel/{id}
 /voucher
 /review
 /contact
 /about
```

## Admin

```text
/admin
/admin/login
/admin/products
/admin/products/create
/admin/products/edit/{id}
 /admin/products/delete/{id}
/admin/categories
/admin/variants
/admin/orders
/admin/orders/detail/{id}
/admin/orders/update-status/{id}
/admin/payments
/admin/users
/admin/vouchers
/admin/reviews
/admin/reports
/admin/settings
```

Các URL thực tế có thể thay đổi theo Router hiện tại nhưng phải giữ nguyên nguyên tắc MVC.

---

# PHẦN 31 — LIÊN KẾT LUỒNG TOÀN HỆ THỐNG

AI phải kiểm tra hệ thống theo chuỗi:

```text
HOME
 ↓
CATEGORY
 ↓
PRODUCT LIST
 ↓
PRODUCT DETAIL
 ↓
VARIANT
 ↓
CART
 ↓
CHECKOUT
 ↓
VOUCHER
 ↓
PAYMENT
 ↓
ORDER
 ↓
ORDER DETAIL
 ↓
ACCOUNT
```

Admin:

```text
ADMIN LOGIN
 ↓
DASHBOARD
 ↓
PRODUCT
 ↓
CATEGORY
 ↓
VARIANT
 ↓
ORDER
 ↓
PAYMENT
 ↓
CUSTOMER
 ↓
VOUCHER
 ↓
REPORT
```

Không được để một chức năng tồn tại độc lập mà không kết nối với luồng liên quan.

---

# PHẦN 32 — QUY TẮC KHÔNG PHÁ VỠ CHỨC NĂNG CŨ

Trước khi sửa:

1. Đọc cấu trúc dự án.
2. Đọc Router.
3. Đọc Controller.
4. Đọc Model.
5. Đọc View.
6. Kiểm tra Database.
7. Kiểm tra Header/Footer.
8. Kiểm tra các URL đang tồn tại.
9. Kiểm tra chức năng đang hoạt động.

Sau khi sửa:

1. Kiểm tra trang chủ.
2. Kiểm tra đăng nhập.
3. Kiểm tra đăng ký.
4. Kiểm tra danh mục.
5. Kiểm tra sản phẩm.
6. Kiểm tra chi tiết.
7. Kiểm tra biến thể.
8. Kiểm tra giỏ hàng.
9. Kiểm tra Checkout.
10. Kiểm tra Voucher.
11. Kiểm tra Payment.
12. Kiểm tra Order.
13. Kiểm tra Account.
14. Kiểm tra Admin.
15. Kiểm tra CRUD.
16. Kiểm tra quyền.
17. Kiểm tra Header/Footer.

---

# PHẦN 33 — QUY TẮC KHI AI VIẾT CODE

AI phải:

- Đọc code hiện tại trước khi sửa.
- Không đoán cấu trúc Database.
- Không tự tạo bảng nếu chưa kiểm tra Database.
- Không đổi tên biến/bảng tùy tiện.
- Không xóa chức năng đang chạy.
- Không tạo code trùng lặp.
- Tái sử dụng Controller/Model/Service/Helper.
- Tái sử dụng Layout.
- Tái sử dụng Header/Footer.
- Viết code dễ bảo trì.
- Tách nghiệp vụ lớn thành Service.
- Sử dụng Type Declaration khi phù hợp.
- Xử lý Exception.
- Có thông báo lỗi rõ ràng.
- Redirect sau POST khi phù hợp để tránh submit lại Form.
- Không hard-code URL nếu có thể dùng `BASE_URL`.
- Không hard-code thông tin Database.
- Không hard-code SMTP.

---

# PHẦN 34 — QUY TẮC KHI TẠO CHỨC NĂNG MỚI

Mỗi chức năng mới phải trả lời đủ:

```text
URL nào?
 ↓
Router nào?
 ↓
Controller nào?
 ↓
Service nào?
 ↓
Model nào?
 ↓
Database nào?
 ↓
View PHP nào?
 ↓
Layout nào?
 ↓
Header/Footer nào?
 ↓
Quay lại trang nào?
```

Nếu thiếu một mắt xích, AI phải hoàn thiện trước khi coi chức năng là hoàn thành.

---

# PHẦN 35 — QUY TẮC ĐỒNG BỘ CLIENT / ADMIN

Client và Admin không dùng chung toàn bộ giao diện, nhưng phải dùng chung:

- Logo
- Brand Identity
- Font
- Màu thương hiệu
- Quy tắc Button
- Quy tắc Form
- Quy tắc Status
- Quy tắc thông báo
- Quy tắc Responsive
- Quy tắc hiển thị dữ liệu

Header Client và Header Admin phải được xây dựng từ Layout riêng nhưng có cấu trúc và nhận diện thương hiệu thống nhất.

---

# PHẦN 36 — KHÔNG TẠO FILE RỜI RẠC

Không tạo:

```text
products.html
products.js
cart.html
cart.js
admin.html
admin.js
```

Thay vào đó:

```text
ProductController.php
Product.php
product_list.php
product_detail.php
CartController.php
Cart.php
cart.php
AdminController.php
dashboard.php
```

CSS được phép tổ chức trong:

```text
public/assets/css/
public/css/
```

Không đưa SQL vào CSS hoặc View.

---

# PHẦN 37 — CÁCH XỬ LÝ LỖI

Không hiển thị lỗi Database nhạy cảm cho người dùng.

Production:

```text
Database Error
```

Log nội bộ:

```text
Exception
Stack trace
Query context
```

Phải có Error Handler tập trung.

---

# PHẦN 38 — PERFORMANCE

AI cần ưu tiên:

- PDO connection dùng hiệu quả.
- Query có điều kiện rõ ràng.
- Pagination.
- Không query Database trong vòng lặp nếu có thể tránh.
- JOIN hợp lý.
- Chỉ SELECT các trường cần thiết.
- Tối ưu ảnh.
- Không load tài nguyên không cần thiết.
- Tách CSS dùng chung.
- Không tạo code trùng lặp.

---

# PHẦN 39 — SEO

Các trang Client phải có:

- `<title>` phù hợp.
- Meta description.
- URL thân thiện.
- Heading hợp lý.
- Alt ảnh.
- Breadcrumb.
- Internal link.
- Canonical khi cần.

SEO phải được render từ PHP View/Layout.

---

# PHẦN 40 — RESPONSIVE

Bắt buộc kiểm tra:

```text
Desktop
Tablet
Mobile
```

Client:

- Header mobile
- Menu mobile
- Product grid responsive
- Cart responsive
- Checkout responsive

Admin:

- Sidebar responsive
- Table responsive
- Dashboard responsive
- Form responsive

---

# PHẦN 41 — FLASH MESSAGE

Sau các thao tác:

```text
Thêm
Sửa
Xóa
Đăng nhập
Đăng xuất
Thanh toán
Đặt hàng
Áp voucher
```

phải có thông báo phù hợp:

```text
success
error
warning
info
```

Flash Message được quản lý tập trung bằng Session.

---

# PHẦN 42 — PHÂN QUYỀN

Không chỉ ẩn nút trên giao diện.

Bắt buộc kiểm tra quyền tại Controller/Middleware.

Ví dụ:

```text
Customer → /admin
       ↓
Access Denied
       ↓
Redirect Login/Admin
```

Không được dựa vào việc ẩn menu để bảo mật.

---

# PHẦN 43 — KIỂM TRA CUỐI CÙNG TRƯỚC KHI BÀN GIAO

AI phải tự kiểm tra:

### Kiến trúc

- [ ] MVC đúng
- [ ] OOP đúng
- [ ] Controller kế thừa Controller
- [ ] Model kế thừa Model
- [ ] View không có SQL
- [ ] Router tập trung
- [ ] `.htaccess` hoạt động

### Database

- [ ] PDO
- [ ] Prepared Statement
- [ ] Không mysqli
- [ ] Transaction cho nghiệp vụ quan trọng

### Client

- [ ] Home
- [ ] Category
- [ ] Product
- [ ] Detail
- [ ] Cart
- [ ] Checkout
- [ ] Payment
- [ ] Order
- [ ] Account
- [ ] Voucher
- [ ] Review

### Admin

- [ ] Login
- [ ] Dashboard
- [ ] Product CRUD
- [ ] Category CRUD
- [ ] Variant
- [ ] Order
- [ ] Payment
- [ ] Customer
- [ ] Voucher
- [ ] Review
- [ ] Report
- [ ] Settings

### Giao diện

- [ ] Client Header đồng bộ
- [ ] Client Footer đồng bộ
- [ ] Admin Header đồng bộ
- [ ] Admin Sidebar đồng bộ
- [ ] Responsive
- [ ] Không vỡ layout
- [ ] Không có trang 404 do link nội bộ sai

---

# PHẦN 44 — QUY TẮC VIBE CODING BẮT BUỘC CHO AI

Khi nhận yêu cầu:

> "Thêm/sửa chức năng X"

AI phải thực hiện theo thứ tự:

```text
BƯỚC 1
Phân tích code hiện tại.

BƯỚC 2
Xác định Controller / Model / View / Service liên quan.

BƯỚC 3
Kiểm tra Database và cấu trúc bảng.

BƯỚC 4
Kiểm tra Router và URL.

BƯỚC 5
Thiết kế luồng nghiệp vụ.

BƯỚC 6
Code Model.

BƯỚC 7
Code Service nếu nghiệp vụ phức tạp.

BƯỚC 8
Code Controller.

BƯỚC 9
Code View PHP.

BƯỚC 10
Kết nối Layout + Header + Footer.

BƯỚC 11
Kiểm tra quyền.

BƯỚC 12
Kiểm tra Validation + CSRF.

BƯỚC 13
Kiểm tra luồng trước và sau chức năng.

BƯỚC 14
Kiểm tra các link điều hướng.

BƯỚC 15
Thông báo chính xác những file đã thay đổi.
```

---

# PHẦN 45 — YÊU CẦU KẾT QUẢ MỖI LẦN AI SỬA CODE

Sau mỗi lần sửa, AI phải báo:

```text
1. Đã sửa file nào?
2. Đã thêm file nào?
3. Đã xóa file nào?
4. Chức năng nào được thêm?
5. Chức năng nào được sửa?
6. Chức năng cũ nào được giữ nguyên?
7. Database có thay đổi không?
8. URL nào được thêm/sửa?
9. Client đã đồng bộ Header/Footer chưa?
10. Admin đã đồng bộ Header/Sidebar/Footer chưa?
11. Đã kiểm tra luồng nào?
12. Còn lỗi hoặc điểm nào cần kiểm tra?
```

---

# PHẦN 46 — NGUYÊN TẮC ƯU TIÊN

Khi có xung đột giữa các yêu cầu, AI ưu tiên theo thứ tự:

```text
1. Bảo mật
2. Database integrity
3. MVC Architecture
4. OOP
5. Nghiệp vụ
6. Tính liên kết của các luồng
7. UI/UX
8. Hiệu năng
9. SEO
10. Code ngắn gọn
```

Không được hy sinh bảo mật hoặc tính đúng đắn của nghiệp vụ chỉ để code ngắn hơn.

---

# PHẦN 47 — PROMPT HÀNH ĐỘNG MẶC ĐỊNH CHO AI

AI phải hiểu yêu cầu sau là mặc định của toàn bộ dự án:

> **"Hãy đóng vai Senior PHP MVC Architect và Full-stack PHP Developer. Khi sửa hoặc phát triển ESFAST, trước tiên hãy đọc và phân tích cấu trúc hiện tại, Database, Router, Controller, Model, View, Layout và nghiệp vụ đang có. Không được tự ý phá vỡ chức năng cũ. Mọi chức năng mới phải được tích hợp vào MVC hiện tại, sử dụng PHP OOP, PDO Prepared Statements, Service/Model/Controller rõ ràng và View PHP. Không tạo file HTML hoặc JavaScript mới. Không viết SQL trong View. Không truy vấn Database trực tiếp trong View. Không sử dụng mysqli. Tất cả request phải qua Router/Front Controller. Client và Admin phải có Layout, Header và Footer cố định, đồng bộ và tái sử dụng. Mọi luồng phải kết nối được với nhau từ sản phẩm → biến thể → giỏ hàng → voucher → checkout → thanh toán → đơn hàng → tài khoản; Admin phải quản lý được sản phẩm → biến thể → tồn kho → đơn hàng → thanh toán → khách hàng → voucher → báo cáo. Trước khi hoàn thành phải kiểm tra toàn bộ link, route, quyền, session, validation, CSRF, database transaction, giao diện responsive và các luồng liên quan. Nếu phát hiện cấu trúc cũ không đúng MVC, hãy refactor từng phần có kiểm soát nhưng vẫn giữ nguyên giao diện và nghiệp vụ đang hoạt động. Sau khi hoàn thành phải báo cáo chính xác các file đã thay đổi, chức năng đã thêm/sửa, route đã thay đổi, database đã thay đổi và các luồng đã kiểm tra."**

---

# KẾT LUẬN

Mục tiêu cuối cùng của dự án là một website ESFAST:

```text
PHP OOP
   +
MVC
   +
PDO
   +
Prepared Statements
   +
Service Layer
   +
RBAC
   +
Session
   +
E-Commerce
   +
Client/Admin đồng bộ
   +
Header/Footer cố định
   +
Responsive UI
   +
Bảo mật
   +
SEO
   +
Các luồng nghiệp vụ liên kết hoàn chỉnh
```

**Không đánh giá một chức năng là hoàn thành nếu chỉ có giao diện. Chức năng chỉ được xem là hoàn thành khi Frontend → Router → Controller → Service → Model → Database → kết quả → View → điều hướng tiếp theo hoạt động xuyên suốt.**
