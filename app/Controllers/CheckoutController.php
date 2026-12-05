<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\AuthHelper;
use App\Helpers\CartHelper;
use App\Helpers\MailHelper;
use App\Helpers\ValidationHelper;

class CheckoutController extends Controller {
    public function index(): void {
        AuthHelper::requireLogin();
        $cart = CartHelper::getCart();
        if (empty($cart)) {
            Session::setFlash('info', 'Giỏ hàng đang trống. Vui lòng chọn mẫu xe trước khi đặt cọc.');
            $this->redirect('cart');
        }

        $orderCodePreview = (string)Session::get('checkout_order_code', '');
        if (!preg_match('/^ESF-\d{8}-[A-F0-9]{4}$/', $orderCodePreview)) {
            $orderCodePreview = 'ESF-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            Session::set('checkout_order_code', $orderCodePreview);
        }

        $this->view('client/checkout/index', [
            'pageTitle'        => 'Thanh Toán & Xác Nhận Đặt Cọc – ESFAST',
            'cart'             => $cart,
            'subtotal'         => CartHelper::subtotal(),
            'discount'         => CartHelper::discount(),
            'deposit'          => CartHelper::deposit(),
            'total'            => CartHelper::total(),
            'remaining'        => CartHelper::remaining(),
            'appliedVoucher'   => CartHelper::getVoucher(),
            'currentUser'      => AuthHelper::getCurrentUser(),
            'showrooms'        => $this->model('Showroom')->getActive(),
            'orderCodePreview' => $orderCodePreview,
        ]);
    }

    public function process(): void {
        AuthHelper::requireLogin();
        $this->verifyCsrfOrRedirect('checkout');

        $cart = CartHelper::getCart();
        if (empty($cart)) {
            Session::setFlash('error', 'Giỏ hàng của bạn đang trống!');
            $this->redirect('cart');
        }

        $fullName = ValidationHelper::cleanString((string)$this->getPost('full_name'), 100);
        $phone = ValidationHelper::cleanString((string)$this->getPost('phone'), 20);
        $email = ValidationHelper::cleanString((string)$this->getPost('email'), 100);
        $cccd  = ValidationHelper::cleanString((string)$this->getPost('cccd'), 20);
        $rawMethod = (string)$this->getPost('delivery_method', 'showroom');
        $method = ($rawMethod === 'home' || $rawMethod === 'delivery') ? 'home' : 'showroom';
        $address = ValidationHelper::cleanString((string)$this->getPost('shipping_address'), 500);
        if ($method === 'home') {
            $detailAddr = ValidationHelper::cleanString((string)$this->getPost('home_address_detail'), 250);
            $district   = ValidationHelper::cleanString((string)$this->getPost('home_district'), 100);
            $province   = ValidationHelper::cleanString((string)$this->getPost('home_province'), 100);
            if ($detailAddr !== '' || $province !== '') {
                $parts = array_filter([$detailAddr, ($district !== '' && $district !== 'Khác') ? $district : '', $province]);
                $built = implode(', ', $parts);
                if ($built !== '') {
                    $address = $built;
                }
            }
        } elseif ($address === '') {
            $showroomId = (int)$this->getPost('showroom_id', 0);
            $showrooms = $this->model('Showroom')->getActive();
            foreach ($showrooms as $sr) {
                if ((int)$sr['id'] === $showroomId) {
                    $address = trim($sr['address'] . ', ' . ($sr['city'] ?? ''), ', ');
                    break;
                }
            }
            if ($address === '' && !empty($showrooms[0])) {
                $address = trim($showrooms[0]['address'] . ', ' . ($showrooms[0]['city'] ?? ''), ', ');
            }
        }
        $notes = ValidationHelper::cleanString((string)$this->getPost('notes'), 500);
        $payMethod = (string)$this->getPost('payment_method', 'vnpay_qr');
        $shipKm  = max(0, (float)$this->getPost('ship_km', '0'));
        if ($method === 'home' && $shipKm <= 0) {
            $shipKm = 5.0; // Mức tối thiểu nội thành nếu client chưa tính kịp
        }
        // Tính lại ship fee phía server: 15.000đ/km
        $shipFee = $method === 'home' ? (ceil($shipKm) * (defined('SHIP_RATE_PER_KM') ? SHIP_RATE_PER_KM : 15000)) : 0.0;
        $orderCodePreview = ValidationHelper::cleanString((string)$this->getPost('order_code_preview', ''), 30);

        if ($fullName === '' || !ValidationHelper::isValidPhone($phone) || $address === '') {
            Session::setFlash('error', 'Vui lòng nhập đầy đủ họ tên, số điện thoại hợp lệ và địa chỉ nhận xe.');
            $this->redirect('checkout');
        }
        if ($cccd !== '' && !preg_match('/^[0-9]{9,12}$/', $cccd)) {
            Session::setFlash('error', 'Số CCCD/CMND không hợp lệ. Vui lòng nhập 9-12 chữ số.');
            $this->redirect('checkout');
        }
        if ($email !== '' && !ValidationHelper::isValidEmail($email)) {
            Session::setFlash('error', 'Địa chỉ email không hợp lệ.');
            $this->redirect('checkout');
        }

        // Validate aggregated stock for every product and variant in cart before creating order
        $productModel = $this->model('Product');
        $variantModel = $this->model('ProductVariant');
        $productQtyNeeded = [];
        $variantQtyNeeded = [];
        foreach ($cart as $item) {
            $pid = (int)($item['productId'] ?? 0);
            $vid = !empty($item['variantId']) ? (int)$item['variantId'] : 0;
            $qty = max(1, (int)($item['quantity'] ?? 1));
            $productQtyNeeded[$pid] = ($productQtyNeeded[$pid] ?? 0) + $qty;
            if ($vid > 0) {
                $variantQtyNeeded[$vid] = ($variantQtyNeeded[$vid] ?? 0) + $qty;
            }
        }
        foreach ($productQtyNeeded as $pid => $totalQty) {
            $p = $productModel->findById($pid, false);
            if (!$p || (int)$p['is_active'] !== 1 || (int)$p['stock_quantity'] < $totalQty) {
                $pName = $p['name'] ?? ("#{$pid}");
                Session::setFlash('error', "Mẫu xe '{$pName}' hiện không đủ tồn kho hoặc đã ngừng bán.");
                $this->redirect('cart');
            }
        }
        foreach ($variantQtyNeeded as $vid => $totalQty) {
            $v = $variantModel->findById($vid);
            if (!$v || (int)$v['stock'] < $totalQty) {
                $vLabel = trim(($v['version_name'] ?? '') . ' - ' . ($v['color_name'] ?? ''), ' -') ?: "#{$vid}";
                Session::setFlash('error', "Phiên bản '{$vLabel}' không đủ tồn kho.");
                $this->redirect('cart');
            }
        }

        $currentUser = AuthHelper::getCurrentUser();
        $voucher = CartHelper::getVoucher();
        $voucherModel = $this->model('Voucher');
        if ($voucher && !empty($voucher['code'])) {
            $recheck = $voucherModel->validateVoucher($voucher['code'], CartHelper::subtotal());
            if (!$recheck['valid']) {
                CartHelper::removeVoucher();
                Session::setFlash('error', $recheck['message']);
                $this->redirect('cart');
            }
        }

        $grandTotal = CartHelper::total() + $shipFee;
        $depositAmount = (float)ceil($grandTotal * 0.30);
        $remainingAmount = max(0.0, $grandTotal - $depositAmount);
        $confirmPaid = $this->getPost('confirm_paid', '0') === '1';

        $orderData = [
            'order_code'       => preg_match('/^ESF-\d{8}-[A-F0-9]{4}$/', $orderCodePreview) ? $orderCodePreview : null,
            'user_id'          => $currentUser ? (int)$currentUser['id'] : null,
            'customer_name'    => $fullName,
            'customer_phone'   => $phone,
            'customer_email'   => $email ?: ($currentUser['email'] ?? null),
            'cccd'             => $cccd,
            'delivery_method'  => $method,
            'shipping_address' => $address,
            'notes'            => $notes,
            'ship_km'          => $method === 'home' ? $shipKm : 0,
            'ship_fee'         => $shipFee,
            'subtotal'         => CartHelper::subtotal(),
            'discount_amount'  => CartHelper::discount(),
            'voucher_id'       => $voucher ? ($voucher['id'] ?? null) : null,
            'voucher_code'     => $voucher ? ($voucher['code'] ?? null) : null,
            'total_amount'     => $grandTotal,
            'deposit_amount'   => $depositAmount,
            'remaining_amount' => $remainingAmount,
            'payment_method'   => in_array($payMethod, ['vnpay_qr', 'bank_transfer'], true) ? $payMethod : 'vnpay_qr',
            'payment_status'   => $confirmPaid ? 'pending_deposit_approval' : 'unpaid',
        ];

        $newOrder = $this->model('Order')->createOrder($orderData, array_values($cart));
        if ($newOrder) {
            if ($voucher && !empty($voucher['code'])) {
                $voucherModel->incrementUsage($voucher['code']);
            }
            Session::remove('checkout_order_code');
            CartHelper::clear();
            if (MailHelper::isRegisteredCustomerOrder($newOrder)) {
                MailHelper::sendInvoiceEmail($newOrder, [
                    'invoice_code' => 'HD-' . str_pad((string)$newOrder['id'], 6, '0', STR_PAD_LEFT),
                    'buyer_email'  => $orderData['customer_email'],
                ]);
            }
            if ($confirmPaid) {
                if (!empty($newOrder['user_id'])) {
                    try {
                        $depFmt = number_format((float)$newOrder['deposit_amount'], 0, ',', '.');
                        $this->model('Chat')->sendNotification(
                            (int)$newOrder['user_id'],
                            "📩 Đã ghi nhận xác nhận thanh toán cọc 30% ({$depFmt}₫) cho đơn #{$newOrder['order_code']}. Admin đang đối soát và sẽ duyệt trong ít phút!",
                            (int)$newOrder['id']
                        );
                    } catch (\Throwable $e) {}
                }
                if (MailHelper::isRegisteredCustomerOrder($newOrder)) {
                    $depFmt = number_format((float)$newOrder['deposit_amount'], 0, ',', '.');
                    MailHelper::sendOrderNotificationEmail(
                        $newOrder,
                        "ESFAST - Ghi nhận xác nhận đặt cọc 30% đơn #{$newOrder['order_code']}",
                        "Đã ghi nhận xác nhận đặt cọc 30%",
                        "<p>Hệ thống đã tiếp nhận xác nhận thanh toán tiền cọc <strong>{$depFmt} ₫</strong> cho đơn hàng <strong>#{$newOrder['order_code']}</strong>.</p><p>Admin ESFAST đang đối soát giao dịch và sẽ thông báo ngay qua Gmail &amp; bóng bóng chat khi hoàn tất duyệt cọc.</p>",
                        $orderData['customer_email']
                    );
                }
                Session::setFlash('success', "Đã tạo đơn #{$newOrder['order_code']} và gửi xác nhận thanh toán đặt cọc 30% tới Admin!");
                $this->redirect('orders/detail/' . $newOrder['id']);
            }
            Session::setFlash('success', "Đơn đặt cọc #{$newOrder['order_code']} đã được khởi tạo! Vui lòng quét mã QR / chuyển khoản và nhấn xác nhận.");
            $this->redirect('checkout/deposit/' . $newOrder['id']);
        }

        Session::setFlash('error', 'Có lỗi xảy ra khi tạo đơn hàng. Vui lòng thử lại!');
        $this->redirect('checkout');
    }

    public function deposit($orderId = null): void {
        $orderId = (int)$orderId ?: (int)$this->getQuery('id');
        AuthHelper::requireLogin();
        $order = $this->model('Order')->findById($orderId);
        $user = AuthHelper::getCurrentUser();

        if (!$order || ($user['role'] !== 'admin' && (int)$order['user_id'] !== (int)$user['id'])) {
            $this->redirect('orders');
        }
        if (($order['order_status'] ?? '') === 'cancelled' || in_array($order['payment_status'] ?? '', ['paid_deposit', 'paid'], true)) {
            Session::setFlash('info', 'Đơn hàng này không còn ở trạng thái chờ thanh toán cọc.');
            $this->redirect('orders/detail/' . $orderId);
        }

        $this->view('client/checkout/deposit', [
            'pageTitle' => 'Xác Nhận Thanh Toán Cọc – Đơn #' . $order['order_code'],
            'order'     => $order,
        ]);
    }

    public function submitDepositProof($orderId = null): void {
        $orderId = (int)$orderId ?: (int)$this->getPost('order_id');
        AuthHelper::requireLogin();
        $this->verifyCsrfOrRedirect('checkout/deposit/' . $orderId);

        $orderModel = $this->model('Order');
        $order = $orderModel->findById($orderId);
        $user = AuthHelper::getCurrentUser();

        if (!$order || ($user['role'] !== 'admin' && (int)$order['user_id'] !== (int)$user['id'])) {
            Session::setFlash('error', 'Không tìm thấy đơn hàng hợp lệ.');
            $this->redirect('orders');
        }

        if (($order['order_status'] ?? '') === 'cancelled') {
            Session::setFlash('error', 'Đơn hàng đã bị hủy, không thể xác nhận thanh toán cọc.');
            $this->redirect('orders/detail/' . $orderId);
        }

        if (in_array($order['payment_status'] ?? '', ['paid_deposit', 'paid'], true)) {
            Session::setFlash('info', "Đơn #{$order['order_code']} đã được duyệt cọc trước đó.");
            $this->redirect('orders/detail/' . $orderId);
        }

        $rawMethod = (string)$this->getPost('selected_method', $order['payment_method'] ?? 'vnpay_qr');
        $selectedMethod = in_array($rawMethod, ['vnpay_qr', 'bank_transfer'], true) ? $rawMethod : 'vnpay_qr';

        if ($orderModel->submitDepositConfirmation($orderId, $selectedMethod)) {
            if (!empty($order['user_id'])) {
                try {
                    $depFmt = number_format((float)($order['deposit_amount'] ?? 0), 0, ',', '.');
                    $this->model('Chat')->sendNotification(
                        (int)$order['user_id'],
                        "📩 Đã nhận xác nhận chuyển khoản cọc 30% ({$depFmt}₫) cho đơn #{$order['order_code']}. Admin đang đối soát và sẽ duyệt trong ít phút!",
                        (int)$orderId
                    );
                } catch (\Throwable $e) {}
            }
            if (MailHelper::isRegisteredCustomerOrder($order)) {
                $depFmt = number_format((float)($order['deposit_amount'] ?? 0), 0, ',', '.');
                MailHelper::sendOrderNotificationEmail(
                    $order,
                    "ESFAST - Xác nhận tiếp nhận chứng từ cọc 30% đơn #{$order['order_code']}",
                    "Đã tiếp nhận xác nhận chuyển khoản cọc 30%",
                    "<p>Chúng tôi đã ghi nhận thông báo chuyển khoản đặt cọc <strong>{$depFmt} ₫</strong> cho đơn <strong>#{$order['order_code']}</strong>.</p><p>Admin ESFAST sẽ kiểm tra đối soát và phản hồi qua Gmail &amp; bóng bóng chat trong ít phút.</p>"
                );
            }
            Session::setFlash('success', "ĐÃ GỬI XÁC NHẬN CỌC TỚI ADMIN!\nBan Quản Trị ESFAST đang đối soát giao dịch cho đơn #{$order['order_code']}.");
        } else {
            Session::setFlash('error', 'Không thể cập nhật xác nhận thanh toán cọc lúc này.');
        }
        $this->redirect('orders/detail/' . $orderId);
    }
}
