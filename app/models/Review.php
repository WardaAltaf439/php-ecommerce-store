<?php
class Review
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function forProduct(int $productId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.name AS user_name
             FROM reviews r
             JOIN users u ON u.id = r.user_id
             WHERE r.product_id = :p
             ORDER BY r.id DESC'
        );
        $stmt->execute(['p' => $productId]);

        return $stmt->fetchAll();
    }

    public function findByUser(int $productId, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM reviews WHERE product_id = :p AND user_id = :u');
        $stmt->execute(['p' => $productId, 'u' => $userId]);

        return $stmt->fetch() ?: null;
    }

    // Ek user ka ek product par ek hi review: dobara bhejne par update ho jata hai
    public function save(int $productId, int $userId, int $rating, string $comment): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO reviews (product_id, user_id, rating, comment)
             VALUES (:p, :u, :r, :c)
             ON DUPLICATE KEY UPDATE rating = :r2, comment = :c2'
        );

        return $stmt->execute([
            'p' => $productId, 'u' => $userId, 'r' => $rating, 'c' => $comment,
            'r2' => $rating, 'c2' => $comment,
        ]);
    }
}
