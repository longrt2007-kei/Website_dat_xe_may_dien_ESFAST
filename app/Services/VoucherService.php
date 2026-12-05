<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Voucher;

class VoucherService {
    private Voucher $voucherModel;

    public function __construct() {
        $this->voucherModel = new Voucher();
    }

    public function validateAndCalculate(string $code, float $subtotal): array {
        $result = $this->voucherModel->validateVoucher($code, $subtotal);
        if (!$result['valid']) {
            return $result;
        }

        $voucher = $result['voucher'];
        $discount = 0.0;
        if ($voucher['type'] === 'fixed') {
            $discount = (float)$voucher['value'];
        } else {
            $discount = $subtotal * ((float)$voucher['value'] / 100.0);
            if (!empty($voucher['max_discount']) && $discount > (float)$voucher['max_discount']) {
                $discount = (float)$voucher['max_discount'];
            }
        }
        $discount = min($subtotal, max(0.0, $discount));

        return [
            'valid'    => true,
            'voucher'  => $voucher,
            'discount' => $discount,
        ];
    }
}
