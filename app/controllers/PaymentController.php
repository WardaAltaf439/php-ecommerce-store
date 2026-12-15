<?php
// Demo card payment page
class PaymentController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private Order $orders;

    public function __construct()
    {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to continue.');
            redirect('/auth/login');
        }

        $this->orders = new Order();
    }

    public function pay($id = 0): void
    {
        $id    = (int) $id;
        $order = $this->orders->find($id, (int) $_SESSION['user_id']);

        $payable = $order
            && $order['payment_method'] === Order::PAY_CARD
            && $order['status'] !== 'cancelled'
            && in_array($order['payment_status'], ['pending', 'failed'], true);

        if (!$payable) {
            setFlash('error', 'This order does not need a payment.');
            redirect('/orders');
        }

        $errors = [];
        $holder = (string) ($_SESSION['user_name'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf()) {
                die('Invalid request.');
            }

            $holder = trim((string) ($_POST['holder'] ?? ''));
            $number = preg_replace('/\D/', '', (string) ($_POST['number'] ?? ''));
            $expiry = trim((string) ($_POST['expiry'] ?? ''));
            $cvc    = trim((string) ($_POST['cvc'] ?? ''));

            if (($_SESSION['pay_attempts'][$id] ?? 0) >= self::MAX_ATTEMPTS) {
                $errors[] = 'Too many attempts. Please try again later.';
            }

            if (strlen($holder) < 2) {
                $errors[] = 'Please enter the name on the card.';
            }

            if (strlen($number) < 13 || strlen($number) > 19 || !PaymentGateway::luhn($number)) {
                $errors[] = 'Please enter a valid card number.';
            }

            if (!preg_match('#^(0[1-9]|1[0-2])\s*/\s*(\d{2})$#', $expiry, $m)) {
                $errors[] = 'Expiry must be in MM/YY format.';
            } else {
                $end = new DateTime(sprintf('%04d-%02d-01 23:59:59', 2000 + (int) $m[2], (int) $m[1]));
                $end->modify('last day of this month');

                if ($end < new DateTime()) {
                    $errors[] = 'This card has expired.';
                }
            }

            if (!preg_match('/^\d{3,4}$/', $cvc)) {
                $errors[] = 'Please enter a valid CVC.';
            }

            if (!$errors) {
                $_SESSION['pay_attempts'][$id] = ($_SESSION['pay_attempts'][$id] ?? 0) + 1;

                // Card number sirf is call tak rehta hai, kahin save ya log nahi hota
                $result = PaymentGateway::charge($number, (float) $order['total']);

                if ($result['ok'] && $this->orders->markPaid($id, $result['reference'])) {
                    unset($_SESSION['pay_attempts'][$id]);
                    OrderMail::paymentReceived($id);

                    setFlash('success', 'Payment successful. Thank you!');
                    redirect('/orders/show/' . $id);
                }

                $this->orders->markFailed($id);
                $errors[] = $result['message'];
            }
        }

        $this->view('payment/pay', [
            'title'  => 'Payment',
            'order'  => $order,
            'errors' => $errors,
            'holder' => $holder,
        ]);
    }
}
