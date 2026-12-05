<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Helpers\CartHelper;

class CartController extends Controller {
    public function index(): void {
        $cart = CartHelper::getCart();
        $vouchers = $this->model('Voucher')->getActivePublic();

        $this->view('client/cart/index', [
            'pageTitle'      => 'Giỏ Hàng & Tiến Hành Đặt Cọc – ESFAST',
            'cart'           => $cart,
            'subtotal'       => CartHelper::subtotal(),
            'discount'       => CartHelper::discount(),
            'deposit'        => CartHelper::deposit(),
            'total'          => CartHelper::total(),
            'remaining'      => CartHelper::remaining(),
            'appliedVoucher' => CartHelper::getVoucher(),
            'vouchers'       => $vouchers,
        ]);
    }

    public function add(): void {
        if ($this->isPost()) {
            $productId = (int)$this->getPost('product_id');
            $variantId = $this->getPost('variant_id') ? (int)$this->getPost('variant_id') : null;
            $quantity = max(1, min(20, (int)$this->getPost('quantity', 1)));
            $batteryCode = (string)$this->getPost('battery_option', 'swap_support');
            $swapPlan = (string)$this->getPost('swap_plan', 'Smart');
            $buyNow = $this->getPost('buy_now', '0') === '1';

            $product = $this->model('Product')->findById($productId, false);
            if ($product && (int)$product['is_active'] === 1) {
                $color = 'Tiêu chuẩn';
                $price = (float)($product['sale_price'] ?: $product['price']);
                $maxStock = (int)$product['stock_quantity'];

                if ($variantId && !empty($product['variants'])) {
                    $matchedVariant = false;
                    foreach ($product['variants'] as $v) {
                        if ((int)$v['id'] === $variantId) {
                            $color = trim(($v['version_name'] ?? '') . ' - ' . ($v['color_name'] ?? ''), ' -');
                            $price = (float)$v['price'];
                            $maxStock = (int)$v['stock'];
                            $matchedVariant = true;
                            break;
                        }
                    }
                    if (!$matchedVariant) {
                        $variantId = null;
                    }
                } elseif (!$variantId && !empty($product['variants'])) {
                    // Nếu sản phẩm có biến thể và thêm nhanh từ danh sách, chọn biến thể còn hàng đầu tiên
                    foreach ($product['variants'] as $v) {
                        if ((int)$v['stock'] > 0) {
                            $variantId = (int)$v['id'];
                            $color = trim(($v['version_name'] ?? '') . ' - ' . ($v['color_name'] ?? ''), ' -');
                            $price = (float)$v['price'];
                            $maxStock = (int)$v['stock'];
                            break;
                        }
                    }
                }

                if ($maxStock <= 0) {
                    Session::setFlash('error', "Mẫu xe '{$product['name']}' hiện đang tạm hết hàng.");
                    $this->redirect('products/detail/' . $productId);
                }

                $quantity = min($quantity, $maxStock);
                CartHelper::add(
                    $productId,
                    $variantId,
                    $product['name'],
                    $color,
                    $price,
                    $quantity,
                    $product['image'],
                    $batteryCode,
                    $swapPlan,
                    $maxStock
                );

                if ($buyNow) {
                    Session::setFlash('info', "Đã chọn '{$product['name']}'. Vui lòng kiểm tra thông tin nhận xe và xác nhận đặt cọc 30%.");
                    $this->redirect('checkout');
                }
                Session::setFlash('success', "Đã thêm '{$product['name']}' vào giỏ hàng thành công!");
            } else {
                Session::setFlash('error', 'Mẫu xe không tồn tại hoặc đã ngừng kinh doanh.');
            }
        }
        $this->redirect('cart');
    }

    public function updateBattery(): void {
        $this->verifyCsrfOrRedirect('cart');
        $key = (string)$this->getPost('key');
        $batteryCode = (string)$this->getPost('battery_option', 'swap_support');
        $cart = CartHelper::getCart();
        if (!isset($cart[$key])) {
            Session::setFlash('error', 'Không tìm thấy sản phẩm trong giỏ hàng.');
            $this->redirect('cart');
        }
        $swapPlan = (string)$this->getPost('swap_plan', $cart[$key]['swapPlan'] ?? 'Smart');
        CartHelper::updateBattery($key, $batteryCode, $swapPlan);
        $this->revalidateCartVoucher();
        Session::setFlash('success', 'Đã cập nhật tùy chọn pin cho mẫu xe trong giỏ hàng.');
        $this->redirect('cart');
    }

    public function update(): void {
        $this->verifyCsrfOrRedirect('cart');
        $key = (string)$this->getPost('key');
        $qty = max(0, min(20, (int)$this->getPost('quantity', 1)));

        $cart = CartHelper::getCart();
        if (isset($cart[$key]) && $qty > 0) {
            $item = $cart[$key];
            $maxStock = 20;
            if (!empty($item['variantId'])) {
                $variant = $this->model('ProductVariant')->findById((int)$item['variantId']);
                if ($variant) {
                    $maxStock = (int)$variant['stock'];
                }
            } else {
                $prod = $this->model('Product')->findById((int)$item['productId'], false);
                if ($prod) {
                    $maxStock = (int)$prod['stock_quantity'];
                }
            }
            if ($qty > $maxStock) {
                $qty = max(0, $maxStock);
                Session::setFlash('warning', "Số lượng vượt tồn kho, đã điều chỉnh về tối đa {$qty} xe.");
            }
        }

        CartHelper::update($key, $qty);
        $this->revalidateCartVoucher();
        $this->redirect('cart');
    }

    public function remove($key = null): void {
        $key = $key ?: (string)$this->getQuery('key');
        if ($key) {
            CartHelper::remove($key);
            $this->revalidateCartVoucher();
            Session::setFlash('info', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }
        $this->redirect('cart');
    }

    private function revalidateCartVoucher(): void {
        if (CartHelper::count() === 0) {
            CartHelper::removeVoucher();
            return;
        }
        $voucher = CartHelper::getVoucher();
        if ($voucher && !empty($voucher['code'])) {
            $res = $this->model('Voucher')->validateVoucher($voucher['code'], CartHelper::subtotal());
            if (!$res['valid']) {
                CartHelper::removeVoucher();
                Session::setFlash('warning', 'Mã ưu đãi đã được gỡ do giỏ hàng không còn đủ điều kiện: ' . $res['message']);
            }
        }
    }

    public function clear(): void {
        CartHelper::clear();
        Session::setFlash('info', 'Đã làm trống giỏ hàng.');
        $this->redirect('cart');
    }

    public function applyVoucher(): void {
        $this->verifyCsrfOrRedirect('cart');
        $code = strtoupper(trim((string)$this->getPost('voucher_code')));
        if ($code === '') {
            Session::setFlash('error', 'Vui lòng nhập mã ưu đãi.');
            $this->redirect('cart');
        }
        $res = $this->model('Voucher')->validateVoucher($code, CartHelper::subtotal());
        if ($res['valid']) {
            CartHelper::applyVoucher($res['voucher']);
            Session::setFlash('success', "Áp dụng mã ưu đãi '{$code}' thành công!");
        } else {
            Session::setFlash('error', $res['message']);
        }
        $this->redirect('cart');
    }

    public function removeVoucher(): void {
        CartHelper::removeVoucher();
        Session::setFlash('info', 'Đã gỡ mã giảm giá khỏi giỏ hàng.');
        $this->redirect('cart');
    }
}
