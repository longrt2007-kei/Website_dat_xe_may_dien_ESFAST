<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Order extends Model {
    public function createOrder(array $orderData, array $cartItems): ?array {
        if (!$this->beginTransaction()) {
            return null;
        }
        try {
            $providedCode = trim((string)($orderData['order_code'] ?? ''));
            if ($providedCode !== '' && preg_match('/^ESF-\d{8}-[A-F0-9]{4}$/', $providedCode)) {
                $exists = $this->fetchOne("SELECT id FROM orders WHERE order_code = :code LIMIT 1", ['code' => $providedCode]);
                $orderCode = $exists ? ('ESF-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)))) : $providedCode;
            } else {
                $orderCode = 'ESF-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            }
            $sql = "INSERT INTO orders (
                        order_code, user_id, customer_name, customer_email, customer_phone,
                        cccd, shipping_address, delivery_method, notes,
                        ship_km, ship_fee,
                        subtotal, discount_amount,
                        voucher_id, voucher_code, total_amount, deposit_amount, remaining_amount,
                        payment_method, payment_status, order_status, created_at
                    ) VALUES (
                        :code, :uid, :name, :email, :phone,
                        :cccd, :addr, :deliv, :notes,
                        :ship_km, :ship_fee,
                        :sub, :disc,
                        :vid, :vcode, :total, :dep, :remain,
                        :paym, :pays, 'processing', NOW()
                    )";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'code'     => $orderCode,
                'uid'      => $orderData['user_id'] ?? null,
                'name'     => $orderData['customer_name'],
                'email'    => $orderData['customer_email'] ?? null,
                'phone'    => $orderData['customer_phone'],
                'cccd'     => $orderData['cccd'] ?? null,
                'addr'     => $orderData['shipping_address'],
                'deliv'    => $orderData['delivery_method'] === 'home' ? 'home' : 'showroom',
                'notes'    => $orderData['notes'] ?? null,
                'ship_km'  => $orderData['ship_km'] ?? 0,
                'ship_fee' => $orderData['ship_fee'] ?? 0,
                'sub'      => $orderData['subtotal'],
                'disc'     => $orderData['discount_amount'] ?? 0,
                'vid'      => $orderData['voucher_id'] ?? null,
                'vcode'    => $orderData['voucher_code'] ?? null,
                'total'    => $orderData['total_amount'],
                'dep'      => $orderData['deposit_amount'],
                'remain'   => $orderData['remaining_amount'],
                'paym'     => $orderData['payment_method'] ?? 'vnpay_qr',
                'pays'     => 'pending_deposit_approval',
            ]);
            $orderId = (int)$this->db->lastInsertId();

            $itemStmt = $this->db->prepare(
                "INSERT INTO order_items (order_id, product_id, product_name, variant_id, variant_name, price, quantity, image)
                 VALUES (:oid, :pid, :pname, :varid, :varname, :price, :qty, :img)"
            );
            $variantStockStmt = $this->db->prepare("UPDATE product_variants SET stock = GREATEST(0, stock - :qty) WHERE id = :vid");
            $productStockStmt = $this->db->prepare("UPDATE products SET stock_quantity = GREATEST(0, stock_quantity - :qty) WHERE id = :pid");

            foreach ($cartItems as $item) {
                $itemStmt->execute([
                    'oid'     => $orderId,
                    'pid'     => $item['productId'] ?? null,
                    'pname'   => $item['name'],
                    'varid'   => $item['variantId'] ?? null,
                    'varname' => $item['color'] ?? 'Tiêu chuẩn',
                    'price'   => $item['price'],
                    'qty'     => $item['quantity'],
                    'img'     => $item['image'] ?? null,
                ]);
                if (!empty($item['variantId'])) {
                    $variantStockStmt->execute(['qty' => $item['quantity'], 'vid' => $item['variantId']]);
                }
                if (!empty($item['productId'])) {
                    $productStockStmt->execute(['qty' => $item['quantity'], 'pid' => $item['productId']]);
                }
            }

            // Record initial payment entry inside transaction
            $payStmt = $this->db->prepare(
                "INSERT INTO payments (order_id, payment_type, method, amount, status, transaction_code, note, created_at)
                 VALUES (:oid, 'deposit', :method, :amount, 'processing', :tx, :note, NOW())"
            );
            $payStmt->execute([
                'oid'    => $orderId,
                'method' => $orderData['payment_method'] ?? 'vnpay_qr',
                'amount' => $orderData['deposit_amount'],
                'tx'     => 'DEP-' . $orderCode,
                'note'   => 'Đặt cọc giữ xe đơn #' . $orderCode,
            ]);

            $this->commit();
            return $this->findById($orderId);
        } catch (\Throwable $e) {
            $this->rollBack();
            error_log('[Order createOrder Failed] ' . $e->getMessage());
            return null;
        }
    }

    public function findById(int $id): ?array {
        $order = $this->fetchOne("SELECT * FROM orders WHERE id = :id LIMIT 1", ['id' => $id]);
        if ($order) {
            $order['items'] = $this->getOrderItems($id);
        }
        return $order;
    }

    public function findByCode(string $code): ?array {
        $order = $this->fetchOne("SELECT * FROM orders WHERE order_code = :code LIMIT 1", ['code' => trim($code)]);
        if ($order) {
            $order['items'] = $this->getOrderItems((int)$order['id']);
        }
        return $order;
    }

    public function getOrderItems(int $orderId): array {
        return $this->fetchAll("SELECT * FROM order_items WHERE order_id = :oid ORDER BY id ASC", ['oid' => $orderId]);
    }

    public function getByUserId(int $userId): array {
        $orders = $this->fetchAll("SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC", ['uid' => $userId]);
        foreach ($orders as &$ord) {
            $ord['items'] = $this->getOrderItems((int)$ord['id']);
        }
        return $orders;
    }

    public function getAllOrders(?string $status = null, ?string $paymentStatus = null, ?string $search = null): array {
        $conditions = ['1=1'];
        $params = [];
        if ($status && $status !== 'all') {
            $conditions[] = 'order_status = :status';
            $params['status'] = $status;
        }
        if ($paymentStatus && $paymentStatus !== 'all') {
            $conditions[] = 'payment_status = :pstatus';
            $params['pstatus'] = $paymentStatus;
        }
        if ($search) {
            $conditions[] = '(order_code LIKE :s OR customer_name LIKE :s OR customer_phone LIKE :s)';
            $params['s'] = '%' . $search . '%';
        }
        $sql = 'SELECT * FROM orders WHERE ' . implode(' AND ', $conditions) . ' ORDER BY id DESC';
        $orders = $this->fetchAll($sql, $params);
        foreach ($orders as &$ord) {
            $ord['items'] = $this->getOrderItems((int)$ord['id']);
        }
        return $orders;
    }

    public function approveDeposit(int $orderId): bool {
        if (!$this->beginTransaction()) {
            return false;
        }
        try {
            $stmt = $this->db->prepare("UPDATE orders SET payment_status = 'paid_deposit', deposit_approved_at = NOW() WHERE id = :id");
            $stmt->execute(['id' => $orderId]);
            $pStmt = $this->db->prepare("UPDATE payments SET status = 'paid', paid_at = COALESCE(paid_at, NOW()) WHERE order_id = :oid AND payment_type = 'deposit'");
            $pStmt->execute(['oid' => $orderId]);
            $this->commit();
            return true;
        } catch (\Throwable $e) {
            $this->rollBack();
            return false;
        }
    }

    public function completeFullPayment(int $orderId): bool {
        $order = $this->findById($orderId);
        if (!$order || !$this->beginTransaction()) {
            return false;
        }
        try {
            $remaining = (float)($order['remaining_amount'] ?? 0);
            $stmt = $this->db->prepare("UPDATE orders SET payment_status = 'paid', remaining_amount = 0 WHERE id = :id");
            $stmt->execute(['id' => $orderId]);
            if ($remaining > 0) {
                $pStmt = $this->db->prepare(
                    "INSERT INTO payments (order_id, payment_type, method, amount, status, transaction_code, note, paid_at, created_at)
                     VALUES (:oid, 'settlement', :method, :amount, 'paid', :tx, :note, NOW(), NOW())"
                );
                $pStmt->execute([
                    'oid'    => $orderId,
                    'method' => $order['payment_method'] ?? 'vnpay_qr',
                    'amount' => $remaining,
                    'tx'     => 'SET-' . $order['order_code'],
                    'note'   => 'Tất toán nhận xe đơn #' . $order['order_code'],
                ]);
            }
            $this->commit();
            return true;
        } catch (\Throwable $e) {
            $this->rollBack();
            return false;
        }
    }

    /**
     * Cancel order safely inside transaction and restore stock.
     */
    public function cancelOrder(int $orderId): bool {
        $order = $this->findById($orderId);
        if (!$order || $order['order_status'] === 'cancelled' || $order['order_status'] === 'completed') {
            return false;
        }
        if (!$this->beginTransaction()) {
            return false;
        }
        try {
            $this->db->prepare("UPDATE orders SET order_status = 'cancelled' WHERE id = :id")->execute(['id' => $orderId]);
            $this->db->prepare("UPDATE payments SET status = 'cancelled' WHERE order_id = :oid AND status IN ('pending','processing')")->execute(['oid' => $orderId]);

            $varRestore = $this->db->prepare("UPDATE product_variants SET stock = stock + :qty WHERE id = :vid");
            $prodRestore = $this->db->prepare("UPDATE products SET stock_quantity = stock_quantity + :qty WHERE id = :pid");
            foreach ($order['items'] as $item) {
                if (!empty($item['variant_id'])) {
                    $varRestore->execute(['qty' => $item['quantity'], 'vid' => $item['variant_id']]);
                }
                if (!empty($item['product_id'])) {
                    $prodRestore->execute(['qty' => $item['quantity'], 'pid' => $item['product_id']]);
                }
            }
            $this->commit();
            return true;
        } catch (\Throwable $e) {
            $this->rollBack();
            return false;
        }
    }

    public function updateStatus(int $orderId, string $status): bool {
        $allowed = ['processing', 'shipping', 'completed', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }
        if ($status === 'cancelled') {
            return $this->cancelOrder($orderId);
        }
        $order = $this->findById($orderId);
        if (!$order) {
            return false;
        }
        // State transition guard
        $transitions = [
            'processing' => ['processing', 'shipping', 'completed', 'cancelled'],
            'shipping'   => ['shipping', 'completed', 'cancelled'],
            'completed'  => ['completed'],
            'cancelled'  => ['cancelled'],
        ];
        $current = $order['order_status'];
        if (!in_array($status, $transitions[$current] ?? [], true)) {
            return false;
        }
        return $this->execute("UPDATE orders SET order_status = :st WHERE id = :id", ['st' => $status, 'id' => $orderId]);
    }

    public function updatePaymentStatus(int $orderId, string $paymentStatus): bool {
        $allowed = ['unpaid', 'pending_deposit_approval', 'paid_deposit', 'paid'];
        if (!in_array($paymentStatus, $allowed, true)) {
            return false;
        }
        return $this->execute("UPDATE orders SET payment_status = :pst WHERE id = :id", ['pst' => $paymentStatus, 'id' => $orderId]);
    }

    public function countPendingDeposits(): int {
        $res = $this->fetchOne("SELECT COUNT(*) AS cnt FROM orders WHERE payment_status = 'pending_deposit_approval' AND order_status != 'cancelled'");
        return $res ? (int)$res['cnt'] : 0;
    }

    public function countPaidOrders(): int {
        $res = $this->fetchOne("SELECT COUNT(*) AS cnt FROM orders WHERE payment_status IN ('paid_deposit', 'paid') AND order_status != 'cancelled'");
        return $res ? (int)$res['cnt'] : 0;
    }

    public function getTotalRevenue(): float {
        $res = $this->fetchOne(
            "SELECT SUM(CASE WHEN payment_status = 'paid' THEN total_amount WHEN payment_status = 'paid_deposit' THEN deposit_amount ELSE 0 END) AS rev
             FROM orders WHERE order_status != 'cancelled'"
        );
        return $res && $res['rev'] ? (float)$res['rev'] : 0.0;
    }

    public function getMonthlyRevenue(): array {
        return $this->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_key,
                    COUNT(*) AS order_count,
                    SUM(total_amount) AS gross_value,
                    SUM(CASE WHEN payment_status = 'paid' THEN total_amount WHEN payment_status = 'paid_deposit' THEN deposit_amount ELSE 0 END) AS collected_revenue
             FROM orders
             WHERE order_status != 'cancelled'
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY month_key DESC
             LIMIT 12"
        );
    }

    public function getTopSellingProducts(int $limit = 5): array {
        return $this->fetchAll(
            "SELECT oi.product_id, oi.product_name, SUM(oi.quantity) AS total_qty, SUM(oi.price * oi.quantity) AS total_sales
             FROM order_items oi
             INNER JOIN orders o ON oi.order_id = o.id
             WHERE o.order_status != 'cancelled'
             GROUP BY oi.product_id, oi.product_name
             ORDER BY total_qty DESC
             LIMIT " . max(1, (int)$limit)
        );
    }
}
