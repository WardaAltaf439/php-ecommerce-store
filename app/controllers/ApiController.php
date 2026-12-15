<?php
// Read-only JSON API
class ApiController extends Controller
{
    private Product $products;

    public function __construct()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            jsonResponse(['error' => 'Method not allowed. This API is read-only (GET).'], 405);
        }

        $this->products = new Product();
    }

    public function index(): void
    {
        jsonResponse([
            'name'      => SITE_NAME . ' API',
            'version'   => '1.0',
            'endpoints' => [
                'GET /api/products'      => 'List products (q, category, sort, page, per_page)',
                'GET /api/products/{id}' => 'Single product',
                'GET /api/categories'    => 'List categories',
                'GET /api/suggest?q='    => 'Search suggestions',
            ],
        ]);
    }

    // /api/products  ya  /api/products/5
    public function products($id = null): void
    {
        if ($id !== null && $id !== '') {
            $product = $this->products->findWithCategory((int) $id);

            if (!$product) {
                jsonResponse(['error' => 'Product not found.'], 404);
            }

            jsonResponse(['data' => $this->format($product)]);
        }

        $category = (int) $this->param('category');
        $q        = mb_substr($this->param('q'), 0, 100);
        $sort     = $this->param('sort') ?: 'newest';
        $page     = max(1, (int) $this->param('page'));
        $perPage  = min(50, max(1, (int) ($this->param('per_page') ?: 12)));

        $result     = $this->products->browse($category ?: null, $q, $sort, $page, $perPage);
        $totalPages = max(1, (int) ceil($result['total'] / $perPage));

        jsonResponse([
            'data' => array_map([$this, 'format'], $result['items']),
            'meta' => [
                'total'       => $result['total'],
                'page'        => $page,
                'per_page'    => $perPage,
                'total_pages' => $totalPages,
            ],
        ]);
    }

    public function categories(): void
    {
        $data = array_map(fn($c) => [
            'id'       => (int) $c['id'],
            'name'     => $c['name'],
            'products' => (int) $c['product_count'],
        ], (new Category())->allWithCounts());

        jsonResponse(['data' => $data]);
    }

    public function suggest(): void
    {
        $q = mb_substr($this->param('q'), 0, 100);

        if (mb_strlen($q) < 2) {
            jsonResponse(['data' => []]);
        }

        jsonResponse(['data' => array_map([$this, 'format'], $this->products->suggest($q, 6))]);
    }

    private function format(array $p): array
    {
        return [
            'id'          => (int) $p['id'],
            'name'        => $p['name'],
            'description' => $p['description'],
            'price'       => (float) $p['price'],
            'stock'       => (int) $p['stock'],
            'category'    => ['id' => (int) $p['category_id'], 'name' => $p['category_name']],
            'image'       => $p['image'] ? UPLOAD_URL . '/' . $p['image'] : null,
            'rating'      => $p['avg_rating'] !== null ? (float) $p['avg_rating'] : null,
            'reviews'     => (int) $p['review_count'],
            'url'         => BASE_URL . '/products/show/' . (int) $p['id'],
        ];
    }

    private function param(string $key): string
    {
        $value = $_GET[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }
}
