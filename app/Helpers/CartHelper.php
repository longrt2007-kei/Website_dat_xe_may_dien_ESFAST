<?php
// ==============================================================================
// ESFAST E-COMMERCE - SESSION-BASED SHOPPING CART HELPER
// ==============================================================================

namespace App\Helpers;

use App\Core\Session;

class CartHelper {
    const DEPOSIT_PER_BIKE = 5000000; // Legacy constant kept for reference
    const DEPOSIT_RATE = 0.30; // Đặt cọc 30% tổng giá trị đơn, 70% khi nhận xe

    public static function getBatteryOptions(): array {
        return [
            'swap_support' => [
                'code'        => 'swap_support',
                'title'       => 'Thuê bao pin & Hỗ trợ đổi pin tại trạm',
                'short'       => 'Thuê pin · Hỗ trợ đổi pin 24/7',
                'desc'        => 'Không cần mua đứt pin ban đầu, linh hoạt đổi pin đầy trong 90 giây tại toàn bộ trạm ESFAST.',
                'addon_price' => 0.0,
                'badge'       => 'Hỗ trợ đổi pin',
            ],
            'full_bundle' => [
                'code'        => 'full_bundle',
                'title'       => 'Trọn gói xe + Pin LFP chính hãng',
                'short'       => 'Trọn gói kèm pin LFP (Hỗ trợ đổi pin)',
                'desc'        => 'Sở hữu trọn đời 01 bộ pin LFP Lithium gắn theo xe, bảo hành 5 năm, vẫn hỗ trợ đổi pin linh hoạt tại trạm.',
                'addon_price' => 6900000.0,
                'badge'       => 'Trọn gói pin',
            ],
            'external_battery' => [
                'code'        => 'external_battery',
                'title'       => 'Trọn gói + Mua thêm pin LFP ngoài dự phòng',
                'short'       => 'Kèm pin ngoài LFP dự phòng + Hỗ trợ đổi pin',
                'desc'        => 'Gồm pin chính theo xe + 01 viên pin LFP rời mang sạc tiện lợi tại nhà/văn phòng và hỗ trợ đổi pin.',
                'addon_price' => 11900000.0,
                'badge'       => 'Mua pin ngoài',
            ],
        ];
    }

    public static function resolveBatteryOption(?string $code, ?string $swapPlan = 'Smart'): array {
        $options = self::getBatteryOptions();
        $key = isset($options[$code ?? '']) ? (string)$code : 'swap_support';
        $opt = $options[$key];
        $plan = in_array($swapPlan, ['Eco', 'Smart', 'Pro'], true) ? $swapPlan : 'Smart';
        $label = $opt['short'];
        if ($key === 'swap_support') {
            $label = 'Thuê pin gói ' . $plan . ' · Hỗ trợ đổi pin';
        }
        return [
            'code'        => $opt['code'],
            'title'       => $opt['title'],
            'label'       => $label,
            'badge'       => $opt['badge'],
            'addon_price' => (float)$opt['addon_price'],
            'swap_plan'   => $plan,
            'swap_support'=> true,
        ];
    }

    public static function getCart(): array {
        return Session::get('cart', []);
    }

    public static function add(
        int $productId,
        ?int $variantId,
        string $name,
        ?string $color,
        float $price,
        int $quantity = 1,
        ?string $image = null,
        string $batteryCode = 'swap_support',
        string $swapPlan = 'Smart',
        ?int $maxStock = null
    ): void {
        $cart = self::getCart();
        $battery = self::resolveBatteryOption($batteryCode, $swapPlan);
        $key = $productId . '_' . ($variantId ?: 0) . '_' . $battery['code'];
        $finalUnitPrice = $price + $battery['addon_price'];

        if (isset($cart[$key])) {
            $newQty = (int)$cart[$key]['quantity'] + $quantity;
            if ($maxStock !== null && $maxStock > 0) {
                $newQty = min($newQty, $maxStock);
            }
            $cart[$key]['quantity'] = min(20, max(1, $newQty));
            $cart[$key]['swapPlan'] = $battery['swap_plan'];
            $cart[$key]['batteryLabel'] = $battery['label'];
        } else {
            if ($maxStock !== null && $maxStock > 0) {
                $quantity = min($quantity, $maxStock);
            }
            $cart[$key] = [
                'key'          => $key,
                'productId'    => $productId,
                'variantId'    => $variantId,
                'name'         => $name,
                'color'        => $color ?: 'Tiêu chuẩn',
                'basePrice'    => $price,
                'batteryCode'  => $battery['code'],
                'batteryLabel' => $battery['label'],
                'batteryBadge' => $battery['badge'],
                'batteryPrice' => $battery['addon_price'],
                'swapPlan'     => $battery['swap_plan'],
                'swapSupport'  => true,
                'price'        => $finalUnitPrice,
                'quantity'     => $quantity,
                'image'        => $image ?: ProductImageHelper::url($name),
            ];
        }

        Session::set('cart', $cart);
    }

    public static function updateBattery(string $key, string $batteryCode, string $swapPlan = 'Smart'): void {
        $cart = self::getCart();
        if (!isset($cart[$key])) {
            return;
        }
        $item = $cart[$key];
        $basePrice = (float)($item['basePrice'] ?? ((float)$item['price'] - (float)($item['batteryPrice'] ?? 0)));
        $battery = self::resolveBatteryOption($batteryCode, $swapPlan);

        $newKey = $item['productId'] . '_' . ($item['variantId'] ?: 0) . '_' . $battery['code'];
        unset($cart[$key]);

        $item['key'] = $newKey;
        $item['basePrice'] = $basePrice;
        $item['batteryCode'] = $battery['code'];
        $item['batteryLabel'] = $battery['label'];
        $item['batteryBadge'] = $battery['badge'];
        $item['batteryPrice'] = $battery['addon_price'];
        $item['swapPlan'] = $battery['swap_plan'];
        $item['swapSupport'] = true;
        $item['price'] = $basePrice + $battery['addon_price'];

        if (isset($cart[$newKey])) {
            $cart[$newKey]['quantity'] += (int)$item['quantity'];
        } else {
            $cart[$newKey] = $item;
        }
        Session::set('cart', $cart);
    }

    public static function update(string $key, int $quantity): void {
        $cart = self::getCart();
        if (isset($cart[$key])) {
            if ($quantity <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $quantity;
            }
            Session::set('cart', $cart);
        }
    }

    public static function remove(string $key): void {
        $cart = self::getCart();
        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::set('cart', $cart);
        }
    }

    public static function clear(): void {
        Session::remove('cart');
        Session::remove('applied_voucher');
    }

    public static function count(): int {
        $cart = self::getCart();
        $total = 0;
        foreach ($cart as $item) {
            $total += (int)$item['quantity'];
        }
        return $total;
    }

    public static function subtotal(): float {
        $cart = self::getCart();
        $sum = 0;
        foreach ($cart as $item) {
            $sum += (float)$item['price'] * (int)$item['quantity'];
        }
        return $sum;
    }

    public static function applyVoucher(array $voucher): void {
        Session::set('applied_voucher', $voucher);
    }

    public static function getVoucher(): ?array {
        return Session::get('applied_voucher', null);
    }

    public static function removeVoucher(): void {
        Session::remove('applied_voucher');
    }

    public static function discount(): float {
        $voucher = self::getVoucher();
        if (!$voucher) {
            return 0;
        }

        $sub = self::subtotal();
        if ($sub < (float)($voucher['min_order'] ?? 0)) {
            return 0;
        }

        if ($voucher['type'] === 'fixed') {
            return (float)$voucher['value'];
        } else {
            $calc = $sub * ((float)$voucher['value'] / 100);
            if (!empty($voucher['max_discount']) && $calc > (float)$voucher['max_discount']) {
                return (float)$voucher['max_discount'];
            }
            return $calc;
        }
    }

    public static function deposit(float $extraFee = 0.0): float {
        $grandTotal = self::total() + max(0.0, $extraFee);
        return $grandTotal > 0 ? (float)ceil($grandTotal * self::DEPOSIT_RATE) : 0.0;
    }

    public static function total(): float {
        return max(0, self::subtotal() - self::discount());
    }

    public static function remaining(float $extraFee = 0.0): float {
        $grandTotal = self::total() + max(0.0, $extraFee);
        return max(0.0, $grandTotal - self::deposit($extraFee));
    }
}
