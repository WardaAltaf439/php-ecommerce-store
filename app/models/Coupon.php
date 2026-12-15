<?php
class Coupon
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM coupons ORDER BY id DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM coupons WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM coupons WHERE code = :code');
        $stmt->execute(['code' => $code]);

        return $stmt->fetch() ?: null;
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO coupons (code, type, value, min_total, max_uses, expires_at)
             VALUES (:code, :type, :value, :min_total, :max_uses, :expires_at)'
        );

        return $stmt->execute($d);
    }

    public function toggle(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE coupons SET is_active = 1 - is_active WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM coupons WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    // [coupon, error] wapas deta hai
    public function validate(string $code, float $subtotal): array
    {
        $coupon = $this->findByCode(strtoupper(trim($code)));

        if (!$coupon || !(int) $coupon['is_active']) {
            return [null, 'Invalid coupon code.'];
        }

        if ($coupon['expires_at'] !== null && $coupon['expires_at'] < date('Y-m-d')) {
            return [null, 'This coupon has expired.'];
        }

        if ($coupon['max_uses'] !== null && (int) $coupon['used_count'] >= (int) $coupon['max_uses']) {
            return [null, 'This coupon has reached its usage limit.'];
        }

        if ($subtotal < (float) $coupon['min_total']) {
            return [null, 'Spend at least ' . money($coupon['min_total']) . ' to use this coupon.'];
        }

        return [$coupon, null];
    }

    // Discount kabhi subtotal se zyada nahi hota
    public static function discountFor(array $coupon, float $subtotal): float
    {
        $discount = $coupon['type'] === 'percent'
            ? $subtotal * (float) $coupon['value'] / 100
            : (float) $coupon['value'];

        return round(min($discount, $subtotal), 2);
    }
}
