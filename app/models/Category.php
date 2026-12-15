<?php
class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function allWithCounts(): array
    {
        return $this->db->query(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
             FROM categories c
             ORDER BY c.name'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
             FROM categories c WHERE c.id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function exists(string $name): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM categories WHERE LOWER(name) = LOWER(:name)');
        $stmt->execute(['name' => $name]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $name): bool
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name) VALUES (:name)');

        return $stmt->execute(['name' => $name]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
