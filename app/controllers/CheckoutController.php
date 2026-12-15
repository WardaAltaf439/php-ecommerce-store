<?php
class CheckoutController extends Controller
{
    public function __construct()
    {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to checkout.');
            redirect('/auth/login');
        }
    }

    public function index(): void
    {
        $cart = Cart::summary();

        if (empty($cart['items'])) {
            setFlash('error', 'Your cart is empty.');
            redirect('/cart');
        }

        $users  = new User();
        $userId = (int) $_SESSION['user_id'];
        $saved  = $users->find($userId) ?? [];

        $errors = [];
        $old = [
            'name'    => $saved['name'] ?? ($_SESSION['user_name'] ?? ''),
            'phone'   => $saved['phone'] ?? '',
            'city'    => $saved['city'] ?? '',
            'address' => $saved['address'] ?? '',
            'payment_method' => Order::PAY_COD,
        ];
        $saveAddress = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf()) {
                die('Invalid request.');
            }

            foreach (['name', 'phone', 'city', 'address'] as $field) {
                $old[$field] = trim($_POST[$field] ?? '');
            }

            $saveAddress = !empty($_POST['save_address']);
            $old['payment_method'] = ($_POST['payment'] ?? 'cod') === 'card' ? Order::PAY_CARD : Order::PAY_COD;

            if (strlen($old['name']) < 2) {
                $errors[] = 'Please enter your full name.';
            }

            if (!preg_match('/^[0-9+\-\s]{7,20}$/', $old['phone'])) {
                $errors[] = 'Please enter a valid phone number.';
            }

            if (strlen($old['city']) < 2) {
                $errors[] = 'Please enter your city.';
            }

            if (strlen($old['address']) < 10) {
                $errors[] = 'Please enter your complete address.';
            }

            if (!$errors) {
                try {
                    $orderId = (new Order())->create($userId, $old, $cart['items'], $cart['coupon']);

                    if ($saveAddress) {
                        $users->saveAddress($userId, $old['phone'], $old['address'], $old['city']);
                    }

                    Cart::clear();
                    OrderMail::confirmation($orderId);

                    if ($old['payment_method'] === Order::PAY_CARD) {
                        setFlash('success', 'Your order has been placed. Please complete your payment.');
                        redirect('/payment/pay/' . $orderId);
                    }

                    setFlash('success', 'Thank you! Your order has been placed.');
                    redirect('/orders/show/' . $orderId);
                } catch (RuntimeException $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        $this->view('checkout/index', [
            'title'       => 'Checkout',
            'items'       => $cart['items'],
            'subtotal'    => $cart['subtotal'],
            'discount'    => $cart['discount'],
            'total'       => $cart['total'],
            'coupon'      => $cart['coupon'],
            'errors'      => $errors,
            'old'         => $old,
            'saveAddress' => $saveAddress,
        ]);
    }
}
