<?php
// Session cart ko database ke asli products se match karta hai
class Cart
{
    public static function load(): array
    {
        $cart  = $_SESSION['cart'] ?? [];
        $items = [];
        $clean = [];
        $total = 0.0;

        foreach ((new Product())->findMany(array_keys($cart)) as $product) {
            $id  = (int) $product['id'];
            $qty = min((int) $cart[$id], (int) $product['stock']);

            if ($qty < 1) {
                continue;
            }

            // Price hamesha database se, session se nahi
            $subtotal = (float) $product['price'] * $qty;

            $items[]    = ['product' => $product, 'qty' => $qty, 'subtotal' => $subtotal];
            $clean[$id] = $qty;
            $total     += $subtotal;
        }

        $_SESSION['cart'] = $clean;

        return ['items' => $items, 'total' => $total];
    }

    // Items + coupon + discount + final total
    public static function summary(): array
    {
        $base     = self::load();
        $coupon   = null;
        $discount = 0.0;
        $message  = null;
        $code     = $_SESSION['coupon'] ?? null;

        if ($code) {
            [$coupon, $error] = (new Coupon())->validate($code, $base['total']);

            if ($coupon) {
                $discount = Coupon::discountFor($coupon, $base['total']);
            } else {
                unset($_SESSION['coupon']);
                $message = $error;
            }
        }

        return [
            'items'         => $base['items'],
            'subtotal'      => $base['total'],
            'discount'      => $discount,
            'total'         => max(0.0, $base['total'] - $discount),
            'coupon'        => $coupon,
            'couponMessage' => $message,
        ];
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
        unset($_SESSION['coupon']);
    }
}
