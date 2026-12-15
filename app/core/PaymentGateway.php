<?php
// DEMO payment gateway (test mode). Koi asli paisa nahi katta aur card number kahin save nahi hota.
//   4242 4242 4242 4242  -> payment successful
//   4000 0000 0000 0002  -> card declined
//   4000 0000 0000 9995  -> insufficient funds
class PaymentGateway
{
    // Card number ka basic checksum (Luhn)
    public static function luhn(string $number): bool
    {
        $sum = 0;
        $alt = false;

        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int) $number[$i];

            if ($alt) {
                $digit *= 2;

                if ($digit > 9) {
                    $digit -= 9;
                }
            }

            $sum += $digit;
            $alt = !$alt;
        }

        return $sum % 10 === 0;
    }

    public static function charge(string $number, float $amount): array
    {
        usleep(700000); // processing ka ehsaas

        $reference = 'DEMO-' . strtoupper(bin2hex(random_bytes(5)));

        switch ($number) {
            case '4242424242424242':
                return ['ok' => true, 'reference' => $reference, 'message' => 'Payment successful.'];

            case '4000000000000002':
                return ['ok' => false, 'reference' => $reference, 'message' => 'Your card was declined.'];

            case '4000000000009995':
                return ['ok' => false, 'reference' => $reference, 'message' => 'Your card has insufficient funds.'];

            default:
                return ['ok' => false, 'reference' => $reference, 'message' => 'Demo gateway: please use the test card 4242 4242 4242 4242.'];
        }
    }
}
