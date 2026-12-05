<?php
declare(strict_types=1);

namespace App\Services;

class InvoiceService {
    /**
     * Build structured VAT invoice payload from an order record.
     */
    public function buildInvoice(array $order): array {
        $subtotal = (float)($order['subtotal'] ?? 0);
        $discount = (float)($order['discount_amount'] ?? 0);
        $shipFee = (float)($order['ship_fee'] ?? 0);
        $shipKm = (float)($order['ship_km'] ?? 0);
        $total = (float)($order['total_amount'] ?? max(0, $subtotal - $discount + $shipFee));
        $taxRate = 0.10; // 10% VAT included in listed price
        $preTax = round($total / (1 + $taxRate));
        $taxAmount = max(0.0, $total - $preTax);

        return [
            'invoice_code'    => 'HD-' . str_pad((string)($order['id'] ?? 0), 6, '0', STR_PAD_LEFT),
            'order_id'        => (int)($order['id'] ?? 0),
            'order_code'      => (string)($order['order_code'] ?? ''),
            'seller_name'     => COMPANY_NAME,
            'seller_tax_code' => COMPANY_TAX_CODE,
            'seller_hotline'  => HOTLINE,
            'customer_name'   => (string)($order['customer_name'] ?? ''),
            'customer_phone'  => (string)($order['customer_phone'] ?? ''),
            'customer_email'  => (string)($order['customer_email'] ?? ''),
            'shipping_address'=> (string)($order['shipping_address'] ?? ''),
            'delivery_method' => (string)($order['delivery_method'] ?? 'showroom'),
            'payment_method'  => (string)($order['payment_method'] ?? 'vnpay_qr'),
            'payment_status'  => (string)($order['payment_status'] ?? 'pending_deposit_approval'),
            'order_status'    => (string)($order['order_status'] ?? 'processing'),
            'items'           => $order['items'] ?? [],
            'subtotal'        => $subtotal,
            'discount_amount' => $discount,
            'ship_km'         => $shipKm,
            'ship_fee'        => $shipFee,
            'voucher_code'    => $order['voucher_code'] ?? null,
            'pre_tax_amount'  => $preTax,
            'tax_rate'        => 10,
            'tax_amount'      => $taxAmount,
            'total_amount'    => $total,
            'deposit_amount'  => (float)($order['deposit_amount'] ?? 0),
            'remaining_amount'=> (float)($order['remaining_amount'] ?? 0),
            'created_at'      => (string)($order['created_at'] ?? date('Y-m-d H:i:s')),
        ];
    }
}
