<?php
class ReviewsController extends Controller
{
    public function save(): void
    {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to write a review.');
            redirect('/auth/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/products');
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $rating    = (int) ($_POST['rating'] ?? 0);
        $comment   = mb_substr(trim((string) ($_POST['comment'] ?? '')), 0, 1000);

        if (!(new Product())->find($productId)) {
            setFlash('error', 'Product not found.');
            redirect('/products');
        }

        if ($rating < 1 || $rating > 5) {
            setFlash('error', 'Please select a rating from 1 to 5.');
            redirect('/products/show/' . $productId);
        }

        (new Review())->save($productId, (int) $_SESSION['user_id'], $rating, $comment);

        setFlash('success', 'Thank you for your review!');
        redirect('/products/show/' . $productId);
    }
}
