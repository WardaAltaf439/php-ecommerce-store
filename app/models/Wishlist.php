<?php
class Wishlist
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function ids(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT product_id FROM wishlist WHERE user_id = :u');
        $stmt->execute(['u' => $userId]);

        return array_map('intval', array_column($stmt->fetchAll(), 'product_id'));
    }

    // Add ho gaya to true, hata diya to false
    public function toggle(int $userId, int $productId): bool
    {
        $check = $this->db->prepare('SELECT 1 FROM wishlist WHERE user_id = :u AND product_id = :p');
        $check->execute(['u' => $userId, 'p' => $productId]);

        if ($check->fetchColumn()) {
            $del = $this->db->prepare('DELETE FROM wishlist WHERE user_id = :u AND product_id = :p');
            $del->execute(['u' => $userId, 'p' => $productId]);

            return false;
        }

        $add = $this->db->prepare('INSERT INTO wishlist (user_id, product_id) VALUES (:u, :p)');
        $add->execute(['u' => $userId, 'p' => $productId]);

        return true;
    }

    public function items(int $userId): array
    {
        $stmt = $this->db->prepare(
            Product::selectSql() .
            ' JOIN wishlist w ON w.product_id = p.id WHERE w.user_id = :u ORDER BY w.created_at DESC'
        );
        $stmt->execute(['u' => $userId]);

        return $stmt->fetchAll();
    }
}
