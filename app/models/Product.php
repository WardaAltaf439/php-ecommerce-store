<?php
class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Products + category naam + average rating
    public static function selectSql(): string
    {
        return 'SELECT p.*, c.name AS category_name,
                  (SELECT ROUND(AVG(r.rating), 1) FROM reviews r WHERE r.product_id = p.id) AS avg_rating,
                  (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
                FROM products p
                JOIN categories c ON c.id = p.category_id';
    }

    public function all(): array
    {
        return $this->db->query(self::selectSql() . ' ORDER BY p.id DESC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function categories(): array
    {
        return $this->db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public function create(array $d): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (category_id, name, description, price, stock, image)
             VALUES (:category_id, :name, :description, :price, :stock, :image)'
        );

        return $stmt->execute($d);
    }

    public function update(int $id, array $d): bool
    {
        $d['id'] = $id;

        $stmt = $this->db->prepare(
            'UPDATE products
             SET category_id = :category_id, name = :name, description = :description,
                 price = :price, stock = :stock, image = :image
             WHERE id = :id'
        );

        return $stmt->execute($d);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    // Shop page: search + category + sort + pagination
    public function browse(?int $categoryId, string $q, string $sort, int $page, int $perPage = 8): array
    {
        $where  = [];
        $params = [];

        if ($categoryId) {
            $where[] = 'p.category_id = :cid';
            $params['cid'] = $categoryId;
        }

        if ($q !== '') {
            $where[] = '(p.name LIKE :q1 OR p.description LIKE :q2)';
            $params['q1'] = '%' . $q . '%';
            $params['q2'] = '%' . $q . '%';
        }

        $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

        $orders = [
            'newest'     => 'p.id DESC',
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'name'       => 'p.name ASC',
            'rating'     => 'avg_rating DESC, p.id DESC',
        ];
        $orderSql = $orders[$sort] ?? $orders['newest'];

        $count = $this->db->prepare('SELECT COUNT(*) FROM products p' . $whereSql);
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $perPage = max(1, $perPage);
        $offset  = max(0, ($page - 1) * $perPage);

        $stmt = $this->db->prepare(
            self::selectSql() . $whereSql . " ORDER BY $orderSql LIMIT $perPage OFFSET $offset"
        );
        $stmt->execute($params);

        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    public function latest(int $limit = 8): array
    {
        $limit = (int) $limit;

        return $this->db->query(self::selectSql() . " ORDER BY p.id DESC LIMIT $limit")->fetchAll();
    }

    public function findWithCategory(int $id): ?array
    {
        $stmt = $this->db->prepare(self::selectSql() . ' WHERE p.id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    // Isi category ke doosre products
    public function related(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $limit = (int) $limit;

        $stmt = $this->db->prepare(
            self::selectSql() . " WHERE p.category_id = :cid AND p.id <> :id ORDER BY p.id DESC LIMIT $limit"
        );
        $stmt->execute(['cid' => $categoryId, 'id' => $excludeId]);

        return $stmt->fetchAll();
    }

    // Cart ke liye: kai products ek saath
    public function findMany(array $ids): array
    {
        if (!$ids) {
            return [];
        }

        $ids   = array_map('intval', $ids);
        $marks = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $this->db->prepare("SELECT * FROM products WHERE id IN ($marks)");
        $stmt->execute($ids);

        return $stmt->fetchAll();
    }

    // Admin dashboard: kam stock wale products
    public function lowStock(int $threshold = 5, int $limit = 8): array
    {
        $threshold = (int) $threshold;
        $limit     = (int) $limit;

        return $this->db->query(
            self::selectSql() . " WHERE p.stock <= $threshold ORDER BY p.stock ASC, p.id DESC LIMIT $limit"
        )->fetchAll();
    }

    // Header ke live search suggestions
    public function suggest(string $q, int $limit = 6): array
    {
        $limit = (int) $limit;

        $stmt = $this->db->prepare(
            self::selectSql() .
            " WHERE p.name LIKE :q1 OR p.description LIKE :q2
              ORDER BY (p.name LIKE :q3) DESC, p.id DESC
              LIMIT $limit"
        );
        $stmt->execute(['q1' => '%' . $q . '%', 'q2' => '%' . $q . '%', 'q3' => $q . '%']);

        return $stmt->fetchAll();
    }
}
