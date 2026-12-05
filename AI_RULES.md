# AI_RULES.md --- QUY TẮC VIBECODING ESFAST ECOMMERCE

## 0. Mục tiêu bắt buộc

AI phải phát triển, sửa lỗi và mở rộng dự án theo đúng kiến trúc MVC +
OOP + PDO. Không được sửa nhanh bằng cách phá vỡ kiến trúc hiện tại.

Mọi thay đổi phải: - Giữ đúng luồng nghiệp vụ. - Không làm hỏng chức
năng đang chạy. - Không tạo code trùng lặp nếu có thể tái sử dụng. -
Không đưa SQL, xử lý nghiệp vụ hoặc HTML giao diện vào sai tầng. - Không
tạo route/file HTML tĩnh thay thế cho Controller MVC nếu route đó thuộc
ứng dụng. - Sau mỗi thay đổi phải kiểm tra syntax, route và luồng liên
quan.

------------------------------------------------------------------------

# 1. KIẾN TRÚC MVC

## 1.1. Cấu trúc bắt buộc

``` text
/
├── index.php                    # Front Controller duy nhất
├── .htaccess                    # Rewrite về index.php
├── config/
│   ├── config.php
│   └── Database.php
├── app/
│   ├── Core/
│   │   ├── App.php              # Router
│   │   ├── Controller.php
│   │   ├── Model.php
│   │   └── Session.php
│   ├── Controllers/
│   │   ├── Client...
│   │   └── Admin/
│   ├── Models/
│   ├── Views/
│   │   ├── layouts/
│   │   ├── client/
│   │   └── admin/
│   └── Helpers/
├── assets/
├── database/
└── vendor/
```

## 1.2. Phân tách trách nhiệm

### Model

Chỉ xử lý: - Database. - Query. - CRUD. - Quan hệ dữ liệu. - Nghiệp vụ
dữ liệu gần database.

Không được: - In HTML. - Redirect. - Đọc trực tiếp giao diện. - Chứa
HTML/JavaScript.

### Controller

Chỉ xử lý: - Nhận request. - Validate input. - Gọi
Model/Service/Helper. - Quyết định flow. - Truyền dữ liệu cho View. -
Redirect/JSON response.

Không được viết SQL trực tiếp trong Controller.

### View

Chỉ xử lý: - HTML. - Hiển thị dữ liệu. - Form. - Link/route. -
JavaScript giao diện ở mức cần thiết.

Không được: - Query database. - `new PDO()`. - SQL. - Xử lý nghiệp vụ
quan trọng. - Kiểm tra quyền bằng logic phức tạp.

------------------------------------------------------------------------

# 2. ROUTING

## 2.1. Front Controller

Toàn bộ request ứng dụng phải đi qua:

``` text
index.php
    ↓
App Router
    ↓
Controller
    ↓
Model
    ↓
View
```

Không tạo các file PHP xử lý request riêng lẻ kiểu:

``` text
login.php
product.php
checkout.php
save_order.php
delete_product.php
```

nếu các chức năng đó thuộc MVC.

## 2.2. .htaccess

`.htaccess` phải rewrite route về `index.php`.

Ví dụ:

``` apache
RewriteEngine On

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.+)$ index.php?url=$1 [QSA,L]
```

Các route `.html` cũ nếu cần tương thích phải được Router xử lý, không
được tạo lại hàng loạt HTML giả chỉ để tránh 404.

## 2.3. Route chuẩn

Ví dụ:

``` text
/
 /products
 /products/detail/1
 /cart
 /checkout
 /orders
 /orders/detail/1
 /auth/login
 /auth/register

 /admin
 /admin/products
 /admin/products/create
 /admin/orders
 /admin/orders/detail/1
 /admin/categories
 /admin/vouchers
```

Route phải nhất quán giữa: - Header. - Menu. - Controller. - View. -
Redirect. - JavaScript.

------------------------------------------------------------------------

# 3. OOP --- 100% BACKEND PHP

## 3.1. Bắt buộc dùng Class

Backend PHP phải viết bằng class.

Ví dụ:

``` php
class Product extends Model
{
    public function getAll(): array
    {
        // ...
    }
}
```

Không viết business logic bằng function global rải rác.

Không dùng code procedural để thay thế Controller/Model.

## 3.2. Inheritance

Phải áp dụng kế thừa khi phù hợp:

``` text
Model
 ├── Product
 ├── Category
 ├── Order
 └── User

Controller
 ├── ProductController
 ├── OrderController
 └── AdminProductController
```

Ví dụ:

``` php
class Product extends Model
{
}
```

và:

``` php
class ProductController extends Controller
{
}
```

## 3.3. Encapsulation

Ưu tiên:

``` php
private
protected
public
```

Không để toàn bộ thuộc tính là `public`.

Ví dụ:

``` php
class Database
{
    private ?PDO $connection = null;

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
```

Không cho Controller/View truy cập trực tiếp thuộc tính database nội bộ.

------------------------------------------------------------------------

# 4. PDO --- BẮT BUỘC

## 4.1. Cấm mysqli

Tuyệt đối không sử dụng:

``` php
mysqli_connect()
mysqli_query()
mysqli_prepare()
mysqli_stmt_*
```

và các API `mysqli_*`.

## 4.2. Chỉ dùng PDO

Database phải sử dụng:

``` php
PDO
```

Ví dụ:

``` php
$stmt = $pdo->prepare(
    "SELECT * FROM products WHERE id = :id"
);

$stmt->execute([
    'id' => $id
]);
```

## 4.3. Prepared Statements

Mọi input từ: - GET - POST - COOKIE - SESSION nếu được đưa vào SQL - URL
parameter

phải được bind/execute bằng prepared statement.

Cấm:

``` php
$sql = "SELECT * FROM users WHERE id = " . $_GET['id'];
```

Cấm:

``` php
$sql = "SELECT * FROM products WHERE name = '$name'";
```

## 4.4. Database connection

Chỉ có một lớp quản lý kết nối database.

Không được viết:

``` php
new PDO(...)
```

rải rác trong Model/Controller.

------------------------------------------------------------------------

# 5. SECURITY

AI phải ưu tiên bảo mật trong mọi thay đổi.

Bắt buộc: - Prepared Statements. - `password_hash()`. -
`password_verify()`. - Session authentication. - Authorization theo
role. - Validate input. - Escape output HTML bằng
`htmlspecialchars()`. - CSRF protection cho form POST quan trọng. - Kiểm
tra quyền trước thao tác Admin. - Không để lộ password/database
credential. - Không hiển thị stack trace ở production.

Admin route phải kiểm tra:

``` text
đã đăng nhập
+
role = admin
```

Customer không được truy cập dữ liệu của Customer khác.

------------------------------------------------------------------------

# 6. NGHIỆP VỤ ECOMMERCE

Hệ thống phải hỗ trợ:

## 6.1. Danh mục

-   Thêm danh mục.
-   Sửa danh mục.
-   Xóa danh mục.
-   Hiển thị danh mục.
-   Slug.
-   Trạng thái hoạt động.

## 6.2. Sản phẩm

-   CRUD sản phẩm.
-   Hình ảnh.
-   Giá.
-   Giá khuyến mãi.
-   Tồn kho.
-   Mô tả.
-   Danh mục.
-   Trạng thái.
-   Sản phẩm nổi bật.

## 6.3. Biến thể

Hỗ trợ:

``` text
Product
 └── Variant
      ├── Size
      ├── Color
      ├── Price
      └── Stock
```

Không lưu size/màu bằng một chuỗi khó quản lý nếu nghiệp vụ yêu cầu quản
lý riêng.

## 6.4. Giỏ hàng

Giỏ hàng Customer phải sử dụng Session.

Luồng:

``` text
Product
   ↓
Add Cart
   ↓
Session Cart
   ↓
Update Quantity
   ↓
Remove
   ↓
Checkout
```

Không được để giỏ hàng của user này lẫn user khác.

## 6.5. Đặt hàng

Luồng chuẩn:

``` text
Cart
 ↓
Checkout
 ↓
Validate customer
 ↓
Validate stock
 ↓
Apply voucher
 ↓
Create order
 ↓
Create order_items
 ↓
Update stock
 ↓
Payment
 ↓
Order confirmation
```

Tạo Order và Order Items nên dùng transaction:

``` php
$pdo->beginTransaction();

try {
    // create order
    // create order items
    // update stock

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
```

## 6.6. Thanh toán

Hỗ trợ trạng thái rõ ràng:

``` text
pending
pending_payment
paid
cancelled
completed
```

Không cho Customer tự ý chuyển đơn sang `paid`.

## 6.7. Voucher

Voucher phải hỗ trợ: - Mã. - Loại giảm. - Giá trị giảm. - Đơn tối
thiểu. - Giảm tối đa. - Thời gian bắt đầu/kết thúc. - Số lần sử dụng. -
Trạng thái.

Phải validate voucher ở Server, không tin dữ liệu giảm giá do JavaScript
gửi lên.

------------------------------------------------------------------------

# 7. TÀI KHOẢN VÀ PHÂN QUYỀN

Role tối thiểu:

``` text
admin
customer
```

### Customer

Được: - Xem sản phẩm. - Tìm kiếm. - Xem chi tiết. - Giỏ hàng. -
Checkout. - Đặt hàng. - Xem đơn hàng của mình. - Quản lý tài khoản.

### Admin

Được: - Dashboard. - Quản lý sản phẩm. - Danh mục. - Biến thể. - Đơn
hàng. - Khách hàng. - Voucher. - Thanh toán. - Báo cáo. - Cài đặt.

Không được chỉ ẩn menu Admin bằng CSS/JS. Phải chặn quyền ở
Server/Controller.

------------------------------------------------------------------------

# 8. GỢI Ý SẢN PHẨM THÔNG MINH

Trang chi tiết sản phẩm phải có thể hiển thị sản phẩm liên quan.

Ưu tiên theo:

``` text
1. Cùng danh mục
2. Cùng thương hiệu
3. Khoảng giá tương tự
4. Cùng thuộc tính/biến thể phù hợp
5. Sản phẩm nổi bật/bán chạy
```

Không được đề xuất chính sản phẩm đang xem.

Logic recommendation phải nằm ở Model/Service, không viết toàn bộ SQL
trong View.

------------------------------------------------------------------------

# 9. EMAIL HÓA ĐƠN

Bắt buộc tích hợp PHPMailer.

Không được coi:

``` php
mail()
```

là giải pháp chính nếu yêu cầu dự án là PHPMailer.

Cài đặt bằng Composer:

``` bash
composer require phpmailer/phpmailer
```

Email hóa đơn phải: - Gửi đúng email Customer. - Có mã đơn. - Danh sách
sản phẩm. - Số lượng. - Đơn giá. - Giảm giá. - Tổng tiền. - Phương thức
thanh toán. - Trạng thái thanh toán.

Không hard-code mật khẩu SMTP trong source.

Thông tin SMTP phải nằm trong `.env`.

------------------------------------------------------------------------

# 10. HEADER CLIENT VÀ ADMIN

Client và Admin phải đồng bộ nhận diện:

``` text
Logo ESFAST
Tên thương hiệu
Font
Màu sắc
Spacing
Button
Icon
Responsive
```

Tuy nhiên:

``` text
Client Header
    ↓
Menu mua sắm / tài khoản / giỏ hàng

Admin Header
    ↓
Menu quản trị / tài khoản Admin / đăng xuất
```

Không được copy-paste hai header thành hai hệ thống hoàn toàn khác nhau.

Nên dùng:

``` text
app/Views/layouts/header.php
```

hoặc các component/layout dùng chung.

Nếu Admin cần menu riêng, chỉ mở rộng layout chung thay vì phá nhận diện
thương hiệu.

------------------------------------------------------------------------

# 11. JAVASCRIPT

JavaScript chỉ xử lý: - UI. - AJAX. - Validation phía client. - Tương
tác giao diện.

Không được coi JavaScript là lớp bảo mật.

Mọi dữ liệu quan trọng phải được kiểm tra lại ở PHP Server.

API/AJAX nếu có phải đi qua Controller và Model đúng kiến trúc MVC.

------------------------------------------------------------------------

# 12. TƯƠNG THÍCH ROUTE VÀ LUỒNG

Khi sửa một route, AI phải kiểm tra toàn bộ liên kết liên quan.

Ví dụ sửa:

``` text
/products
```

phải kiểm tra:

``` text
Header
↓
ProductController
↓
Product Model
↓
Product View
↓
Product Detail
↓
Cart
↓
Checkout
```

Không sửa một trang khiến trang trước/sau bị 404.

Mọi route phải có: - Controller tồn tại. - Method tồn tại. - View tồn
tại. - Model cần thiết tồn tại. - Link gọi đúng route.

------------------------------------------------------------------------

# 13. QUY TẮC SỬA CODE

Trước khi sửa: 1. Đọc cấu trúc project. 2. Đọc Router. 3. Đọc Controller
liên quan. 4. Đọc Model liên quan. 5. Đọc View liên quan. 6. Đọc
database schema. 7. Tìm tất cả nơi đang gọi function/route đó.

Sau khi sửa: 1. Kiểm tra PHP syntax. 2. Kiểm tra route. 3. Kiểm tra
database query. 4. Kiểm tra quyền. 5. Kiểm tra Client. 6. Kiểm tra
Admin. 7. Kiểm tra luồng đi và luồng quay lại. 8. Kiểm tra responsive
nếu có thay đổi UI.

Không được "fix" bằng cách: - Xóa chức năng cũ. - Comment code để hết
lỗi. - Redirect tất cả về trang chủ. - Tạo HTML giả để che 404. - Dùng
dữ liệu hard-code thay database. - Bỏ validation. - Bỏ phân quyền.

------------------------------------------------------------------------

# 14. QUY TẮC ĐẶT TÊN

PHP Class:

``` text
PascalCase
```

Ví dụ:

``` text
ProductController
Product
Order
User
```

Method:

``` text
camelCase
```

Ví dụ:

``` php
getById()
createOrder()
updateStatus()
```

Database:

``` text
snake_case
```

Ví dụ:

``` text
product_variants
order_items
created_at
```

Route:

``` text
lowercase-kebab-case
```

Ví dụ:

``` text
/products
/products/detail/1
/test-ride
```

------------------------------------------------------------------------

# 15. DATABASE

Không thay đổi schema tùy tiện.

Trước khi thêm chức năng: 1. Kiểm tra bảng hiện có. 2. Kiểm tra khóa
chính. 3. Kiểm tra khóa ngoại. 4. Kiểm tra index. 5. Kiểm tra dữ liệu
seed. 6. Nếu cần migration thì ghi rõ migration.

Không xóa dữ liệu production chỉ để sửa lỗi.

------------------------------------------------------------------------

# 16. KHÔNG ĐƯỢC TẠO CODE TRÙNG LẶP

Trước khi tạo class/helper/function mới, AI phải tìm xem chức năng tương
tự đã tồn tại chưa.

Ưu tiên tái sử dụng:

``` text
Base Model
Base Controller
Helper
Service
Layout
Component
```

Không tạo:

``` text
ProductController2
ProductControllerNew
ProductControllerFinal
ProductControllerFix
```

chỉ để né code cũ.

------------------------------------------------------------------------

# 17. CHECKLIST BẮT BUỘC TRƯỚC KHI HOÀN THÀNH

AI phải tự kiểm tra:

### Architecture

-   [ ] MVC đúng tầng.
-   [ ] Router tập trung.
-   [ ] `.htaccess` hoạt động.
-   [ ] Không có request PHP ngoài Front Controller.

### OOP

-   [ ] Backend dùng Class.
-   [ ] Có Inheritance.
-   [ ] Có Encapsulation.
-   [ ] Không có business logic procedural rải rác.

### Database

-   [ ] Chỉ PDO.
-   [ ] Không có `mysqli_*`.
-   [ ] Prepared Statements.
-   [ ] Transaction cho nghiệp vụ cần atomicity.

### Security

-   [ ] Authentication.
-   [ ] Authorization.
-   [ ] Password hashing.
-   [ ] Validate input.
-   [ ] Escape output.
-   [ ] CSRF cho POST quan trọng.

### Ecommerce

-   [ ] Category.
-   [ ] Product.
-   [ ] Variant.
-   [ ] Cart Session.
-   [ ] Checkout.
-   [ ] Order.
-   [ ] Payment.
-   [ ] Voucher.
-   [ ] Account.
-   [ ] Admin/Customer.

### Advanced

-   [ ] Related Products.
-   [ ] PHPMailer.
-   [ ] Email invoice.

### UI

-   [ ] Client Header đồng bộ.
-   [ ] Admin Header đồng bộ.
-   [ ] Responsive.
-   [ ] Link không 404.
-   [ ] Luồng Client ↔ Admin hoạt động xuyên suốt.

------------------------------------------------------------------------

# 18. NGUYÊN TẮC QUAN TRỌNG NHẤT

Khi người dùng yêu cầu "sửa lỗi", AI không được chỉ làm cho trang hiện
tại chạy được.

AI phải sửa theo chuỗi:

``` text
DATABASE
    ↓
MODEL
    ↓
CONTROLLER
    ↓
ROUTER
    ↓
VIEW
    ↓
HEADER / FOOTER
    ↓
CLIENT
    ↓
ADMIN
    ↓
TOÀN BỘ LUỒNG NGHIỆP VỤ
```

Mục tiêu cuối cùng là một hệ thống ECommerce MVC/OOP/PDO hoàn chỉnh,
nhất quán, có thể mở rộng và không phá vỡ chức năng hiện có.
