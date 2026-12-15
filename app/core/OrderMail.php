<?php
// Order se judi emails. Email fail ho to bhi order ya payment kabhi nahi rukta.
class OrderMail
{
    public static function confirmation(int $orderId): void
    {
        self::send($orderId, 'Order #%d confirmation', function (array $order): array {
            $payLater = $order['payment_method'] === Order::PAY_CARD && ($order['payment_status'] ?? '') !== 'paid';

            return [
                'Thank you for your order!',
                $payLater
                    ? 'We have received your order. Please complete your card payment to confirm it.'
                    : 'We have received your order and will start processing it soon.',
            ];
        });
    }

    public static function statusUpdate(int $orderId): void
    {
        self::send($orderId, 'Update on your order #%d', function (array $order): array {
            $messages = [
                'pending'    => 'Your order is pending.',
                'processing' => 'We are preparing your order.',
                'shipped'    => 'Good news! Your order is on its way.',
                'delivered'  => 'Your order has been delivered. We hope you enjoy it!',
                'cancelled'  => 'Your order has been cancelled.',
            ];

            return ['Order status: ' . ucfirst($order['status']), $messages[$order['status']] ?? ''];
        });
    }

    public static function paymentReceived(int $orderId): void
    {
        self::send($orderId, 'Payment received for order #%d', fn(array $order): array => [
            'Payment received',
            'We have received your payment. Thank you!',
        ]);
    }

    private static function send(int $orderId, string $subjectFormat, callable $text): void
    {
        $level = ob_get_level();

        try {
            $orders = new Order();
            $order  = $orders->find($orderId);

            if (!$order) {
                return;
            }

            $items = $orders->items($orderId);
            [$heading, $intro] = $text($order);

            ob_start();
            require APP_ROOT . '/views/emails/order.php';
            $html = ob_get_clean();

            Mailer::send($order['customer_email'], sprintf($subjectFormat, $orderId) . ' | ' . SITE_NAME, $html);
        } catch (Throwable $e) {
            while (ob_get_level() > $level) {
                ob_end_clean();
            }

            Mailer::logError('OrderMail failed: ' . $e->getMessage());
        }
    }
}
