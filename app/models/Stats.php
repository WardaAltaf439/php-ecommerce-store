<?php
// Admin dashboard ke numbers
class Stats
{
    public static function summary(): array
    {
        $db = Database::connect();

        return [
            'revenue'   => (float) $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'")->fetchColumn(),
            'orders'    => (int) $db->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'pending'   => (int) $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
            'products'  => (int) $db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'customers' => (int) $db->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
        ];
    }

    // Pichle N dinon ki sales (database ki "aaj ki tareekh" se, taake timezone ka masla na ho)
    public static function salesByDay(int $days = 14): array
    {
        $days = max(1, (int) $days);
        $db   = Database::connect();

        $today = (string) $db->query('SELECT CURDATE()')->fetchColumn();

        $stmt = $db->prepare(
            "SELECT DATE(created_at) AS d, COALESCE(SUM(total), 0) AS revenue, COUNT(*) AS orders
             FROM orders
             WHERE status <> 'cancelled' AND created_at >= (CURDATE() - INTERVAL :n DAY)
             GROUP BY DATE(created_at)"
        );
        $stmt->bindValue('n', $days - 1, PDO::PARAM_INT);
        $stmt->execute();

        $rows = [];
        foreach ($stmt->fetchAll() as $row) {
            $rows[$row['d']] = $row;
        }

        $labels = $revenue = $orders = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = (new DateTime($today))->modify("-$i days");
            $key = $day->format('Y-m-d');

            $labels[]  = $day->format('d M');
            $revenue[] = (float) ($rows[$key]['revenue'] ?? 0);
            $orders[]  = (int) ($rows[$key]['orders'] ?? 0);
        }

        return ['labels' => $labels, 'revenue' => $revenue, 'orders' => $orders];
    }

    public static function topProducts(int $limit = 5): array
    {
        $limit = (int) $limit;

        return Database::connect()->query(
            "SELECT i.product_name, SUM(i.quantity) AS sold, SUM(i.quantity * i.price) AS revenue
             FROM order_items i
             JOIN orders o ON o.id = i.order_id
             WHERE o.status <> 'cancelled'
             GROUP BY i.product_name
             ORDER BY sold DESC
             LIMIT $limit"
        )->fetchAll();
    }
}
