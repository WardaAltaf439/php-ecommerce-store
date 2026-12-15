<?php
class CartController extends Controller
{
    private Product $products;

    public function __construct()
    {
        $this->products = new Product();

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function index(): void
    {
        $this->view('cart/index', ['title' => 'Your Cart'] + Cart::summary());
    }

    public function add(): void
    {
        $this->guardPost();

        $id  = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));

        $product = $this->products->find($id);

        if (!$product || (int) $product['stock'] < 1) {
            if (isAjax()) {
                jsonResponse(['ok' => false, 'message' => 'This product is not available.'], 422);
            }

            setFlash('error', 'This product is not available.');
            redirect('/products');
        }

        $current = $_SESSION['cart'][$id] ?? 0;
        $_SESSION['cart'][$id] = min($current + $qty, (int) $product['stock']);

        if (isAjax()) {
            jsonResponse(['ok' => true, 'message' => 'Added to cart.', 'count' => cartCount()]);
        }

        setFlash('success', 'Added to cart.');
        redirect('/cart');
    }

    public function update(): void
    {
        $this->guardPost();

        $id  = (int) ($_POST['product_id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 0);

        $product = $this->products->find($id);

        if (!$product || $qty < 1) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = min($qty, (int) $product['stock']);
        }

        redirect('/cart');
    }

    public function remove(): void
    {
        $this->guardPost();

        unset($_SESSION['cart'][(int) ($_POST['product_id'] ?? 0)]);

        setFlash('success', 'Item removed.');
        redirect('/cart');
    }

    public function applyCoupon(): void
    {
        $this->guardPost();

        $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
        $base = Cart::load();

        [$coupon, $error] = (new Coupon())->validate($code, $base['total']);

        if ($coupon) {
            $_SESSION['coupon'] = $coupon['code'];
            setFlash('success', 'Coupon applied.');
        } else {
            setFlash('error', $error);
        }

        redirect('/cart');
    }

    public function removeCoupon(): void
    {
        $this->guardPost();

        unset($_SESSION['coupon']);

        setFlash('success', 'Coupon removed.');
        redirect('/cart');
    }

    private function guardPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            if (isAjax()) {
                jsonResponse(['ok' => false, 'message' => 'Session expired. Please refresh the page.'], 403);
            }

            redirect('/cart');
        }
    }
}
