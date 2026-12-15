<?php
class WishlistController extends Controller
{
    private Wishlist $wishlist;

    public function __construct()
    {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to use your wishlist.');
            redirect('/auth/login');
        }

        $this->wishlist = new Wishlist();
    }

    public function index(): void
    {
        $this->view('wishlist/index', [
            'title'    => 'My Wishlist',
            'products' => $this->wishlist->items((int) $_SESSION['user_id']),
        ]);
    }

    public function toggle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/wishlist');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);

        if (!(new Product())->find($productId)) {
            setFlash('error', 'Product not found.');
            redirectBack('/products');
        }

        $added = $this->wishlist->toggle((int) $_SESSION['user_id'], $productId);

        setFlash('success', $added ? 'Added to your wishlist.' : 'Removed from your wishlist.');
        redirectBack('/wishlist');
    }
}
