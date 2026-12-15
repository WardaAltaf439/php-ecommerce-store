<?php
class ProductsController extends Controller
{
    private const PER_PAGE = 8;

    private Product $products;

    public function __construct()
    {
        $this->products = new Product();
    }

    public function index(): void
    {
        $categoryId = (int) $this->getString('category');
        $q          = mb_substr($this->getString('q'), 0, 100);
        $sort       = $this->getString('sort') ?: 'newest';
        $page       = max(1, (int) $this->getString('page'));

        $result     = $this->products->browse($categoryId ?: null, $q, $sort, $page, self::PER_PAGE);
        $totalPages = max(1, (int) ceil($result['total'] / self::PER_PAGE));

        // Agar page number zyada ho to aakhri page dikhao
        if ($page > $totalPages) {
            $page   = $totalPages;
            $result = $this->products->browse($categoryId ?: null, $q, $sort, $page, self::PER_PAGE);
        }

        $this->view('products/index', [
            'title'          => 'Shop',
            'products'       => $result['items'],
            'total'          => $result['total'],
            'categories'     => $this->products->categories(),
            'activeCategory' => $categoryId,
            'q'              => $q,
            'sort'           => $sort,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'sortOptions'    => [
                'newest'     => 'Newest',
                'price_asc'  => 'Price: low to high',
                'price_desc' => 'Price: high to low',
                'name'       => 'Name: A to Z',
                'rating'     => 'Top rated',
            ],
        ]);
    }

    public function show($id = 0): void
    {
        $product = $this->products->findWithCategory((int) $id);

        if (!$product) {
            setFlash('error', 'Product not found.');
            redirect('/products');
        }

        $reviews    = new Review();
        $userReview = isLoggedIn()
            ? $reviews->findByUser((int) $product['id'], (int) $_SESSION['user_id'])
            : null;

        $this->view('products/show', [
            'title'      => $product['name'],
            'product'    => $product,
            'reviews'    => $reviews->forProduct((int) $product['id']),
            'userReview' => $userReview,
            'related'    => $this->products->related((int) $product['category_id'], (int) $product['id'], 4),
        ]);
    }

    // URL se aayi value ko safe string banata hai
    private function getString(string $key): string
    {
        $value = $_GET[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }
}
