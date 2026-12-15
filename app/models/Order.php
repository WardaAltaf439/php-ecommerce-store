<?php
class Order
{
    public const STATUSES = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    public const PAY_COD  = 'Cash on Delivery';
    public const PAY_CARD = 'Card (Demo)';

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // $items = [['product' => row, 'qty' => int], ...]
    // Transaction: ya to order + items + stock sab hota hai, ya kuch bhi nahi
    public function create(int $userId, array $shipping, array $items, ?array $coupon = null): int
    {
        $subtotal = 0.0;

        foreach ($items as $item) {
            $subtotal += (float) $item['product']['price'] * $item['qty'];
        }

        // Discount hamesha server par calculate hota hai
        $discount = $coupon ? Coupon::discountFor($coupon, $subtotal) : 0.0;
        $total    = max(0.0, $subtotal - $discount);
        $method   = ($shipping['payment_method'] ?? '') === self::PAY_CARD ? self::PAY_CARD : self::PAY_COD;

        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO orders (user_id, total, discount, coupon_code, payment_method, payment_status, shipping_name, phone, address, city)
                 VALUES (:user_id, :total, :discount, :coupon_code, :payment_method, :payment_status, :name, :phone, :address, :city)'
            );
            $stmt->execute([
                'user_id' => $userId,
                'total'   => $total,
                'discount' => $discount,
                'coupon_code' => $coupon['code'] ?? null,
                'payment_method' => $method,
                'payment_status' => $method === self::PAY_CARD ? 'pending' : 'unpaid',
                'name'    => $shipping['name'],
                'phone'   => $shipping['phone'],
                'address' => $shipping['address'],
                'city'    => $shipping['city'],
            ]);

            $orderId = (int) $this->db->lastInsertId();

            // Coupon ki usage count barhao (limit poori ho chuki ho to order fail)
            if ($coupon) {
                $useStmt = $this->db->prepare(
                    'UPDATE coupons SET used_count = used_count + 1
                     WHERE id = :id AND (max_uses IS NULL OR used_count < max_uses)'
                );
                $useStmt->execute(['id' => $coupon['id']]);

                if ($useStmt->rowCount() === 0) {
                    throw new RuntimeException('This coupon is no longer available.');
                }
            }

            $itemStmt = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                 VALUES (:order_id, :product_id, :product_name, :price, :quantity)'
            );

            // stock >= need ki shart se stock minus mein nahi ja sakta
            $stockStmt = $this->db->prepare(
                'UPDATE products SET stock = stock - :take WHERE id = :id AND stock >= :need'
            );

            foreach ($items as $item) {
                $product = $item['product'];

                $stockStmt->execute([
                    'take' => $item['qty'],
                    'id'   => $product['id'],
                    'need' => $item['qty'],
                ]);

                if ($stockStmt->rowCount() === 0) {
                    throw new RuntimeException('Not enough stock for "' . $product['name'] . '".');
                }

                $itemStmt->execute([
                    'order_id'     => $orderId,
                    'product_id'   => $product['id'],
                    'product_name' => $product['name'],
                    'price'        => $product['price'],
                    'quantity'     => $item['qty'],
                ]);
            }

            $this->db->commit();

            return $orderId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC');
        $stmt->execute(['uid' => $userId]);

        return $stmt->fetchAll();
    }

    // $userId dene par sirf usi user ka order milta hai
    public function find(int $id, ?int $userId = null): ?array
    {
        $sql = 'SELECT o.*, u.name AS customer_name, u.email AS customer_email
                FROM orders o
                JOIN users u ON u.id = o.user_id
                WHERE o.id = :id';
        $params = ['id' => $id];

        if ($userId !== null) {
            $sql .= ' AND o.user_id = :uid';
            $params['uid'] = $userId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch() ?: null;
    }

    public function items(int $orderId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = :id');
        $stmt->execute(['id' => $orderId]);

        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT o.*, u.name AS customer_name
             FROM orders o
             JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC'
        )->fetchAll();
    }

    // Admin: status aur search (order number, naam, email) se filter
    public function search(string $q = '', string $status = ''): array
    {
        $where  = [];
        $params = [];

        if ($status !== '' && in_array($status, self::STATUSES, true)) {
            $where[] = 'o.status = :status';
            $params['status'] = $status;
        }

        if ($q !== '') {
            $where[] = '(o.id = :id OR u.name LIKE :q1 OR u.email LIKE :q2 OR o.shipping_name LIKE :q3)';
            $params['id'] = ctype_digit($q) ? (int) $q : 0;
            $params['q1'] = '%' . $q . '%';
            $params['q2'] = '%' . $q . '%';
            $params['q3'] = '%' . $q . '%';
        }

        $sql = 'SELECT o.*, u.name AS customer_name, u.email AS customer_email
                FROM orders o
                JOIN users u ON u.id = o.user_id'
             . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
             . ' ORDER BY o.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function markPaid(int $id, string $reference): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE orders SET payment_status = 'paid', payment_reference = :ref, paid_at = NOW()
             WHERE id = :id AND status <> 'cancelled' AND payment_status IN ('pending', 'failed')"
        );
        $stmt->execute(['ref' => $reference, 'id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function markFailed(int $id): void
    {
        $stmt = $this->db->prepare(
            "UPDATE orders SET payment_status = 'failed' WHERE id = :id AND payment_status = 'pending'"
        );
        $stmt->execute(['id' => $id]);
    }

    public function recent(int $limit = 5): array
    {
        $limit = (int) $limit;

        return $this->db->query(
            "SELECT o.*, u.name AS customer_name
             FROM orders o
             JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC
             LIMIT $limit"
        )->fetchAll();
    }

    // Status badalta hai. Cancel hone par stock wapas aa jata hai.
    // Cancelled order dobara badla nahi ja sakta.
    public function updateStatus(int $id, string $status): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare('SELECT status FROM orders WHERE id = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $current = $stmt->fetchColumn();

            if ($current === false || $current === 'cancelled' || $current === $status) {
                $this->db->rollBack();
                return false;
            }

            if ($status === 'cancelled') {
                $restore = $this->db->prepare(
                    'UPDATE products p
                     INNER JOIN order_items i ON i.product_id = p.id
                     SET p.stock = p.stock + i.quantity
                     WHERE i.order_id = :id'
                );
                $restore->execute(['id' => $id]);

                // Cancel hone par coupon ki usage wapas
                $couponBack = $this->db->prepare(
                    'UPDATE coupons SET used_count = GREATEST(used_count - 1, 0)
                     WHERE code = (SELECT coupon_code FROM orders WHERE id = :id)'
                );
                $couponBack->execute(['id' => $id]);

                // Paid order cancel ho to payment "refunded" mark hoti hai (demo)
                $refund = $this->db->prepare(
                    "UPDATE orders SET payment_status = 'refunded' WHERE id = :id AND payment_status = 'paid'"
                );
                $refund->execute(['id' => $id]);
            }

            $update = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
            $update->execute(['status' => $status, 'id' => $id]);

            // Cash on Delivery order deliver ho gaya to payment mil gayi
            if ($status === 'delivered') {
                $cod = $this->db->prepare(
                    "UPDATE orders SET payment_status = 'paid', paid_at = NOW()
                     WHERE id = :id AND payment_status = 'unpaid'"
                );
                $cod->execute(['id' => $id]);
            }

            $this->db->commit();

            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Customer sirf apna pending order cancel kar sakta hai
    public function cancelByUser(int $id, int $userId): bool
    {
        $order = $this->find($id, $userId);

        if (!$order || $order['status'] !== 'pending') {
            return false;
        }

        return $this->updateStatus($id, 'cancelled');
    }
}
