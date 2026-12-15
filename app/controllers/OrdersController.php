<?php
// Customer ke apne orders
class OrdersController extends Controller
{
    private Order $orders;

    public function __construct()
    {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to see your orders.');
            redirect('/auth/login');
        }

        $this->orders = new Order();
    }

    public function index(): void
    {
        $this->view('orders/index', [
            'title'  => 'My Orders',
            'orders' => $this->orders->forUser((int) $_SESSION['user_id']),
        ]);
    }

    public function show($id = 0): void
    {
        // Sirf apna hi order dekh sakti hai
        $order = $this->orders->find((int) $id, (int) $_SESSION['user_id']);

        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/orders');
        }

        $this->view('orders/show', [
            'title' => 'Order #' . $order['id'],
            'order' => $order,
            'items' => $this->orders->items((int) $order['id']),
        ]);
    }

    public function cancel(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrf()) {
            redirect('/orders');
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($this->orders->cancelByUser($id, (int) $_SESSION['user_id'])) {
            setFlash('success', 'Your order has been cancelled.');
        } else {
            setFlash('error', 'This order can no longer be cancelled.');
        }

        redirect('/orders/show/' . $id);
    }

    // Printable invoice (sirf apna order)
    public function invoice($id = 0): void
    {
        $order = $this->orders->find((int) $id, (int) $_SESSION['user_id']);

        if (!$order) {
            setFlash('error', 'Order not found.');
            redirect('/orders');
        }

        $items   = $this->orders->items((int) $order['id']);
        $backUrl = BASE_URL . '/orders/show/' . (int) $order['id'];

        require APP_ROOT . '/views/orders/invoice.php';
    }
}
