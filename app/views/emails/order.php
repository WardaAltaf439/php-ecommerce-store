<?php
// Variables: $order, $items, $heading, $intro
$subtotal = (float) $order['total'] + (float) $order['discount'];
$link     = BASE_URL . '/orders/show/' . (int) $order['id'];
?>
<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f3eef3;font-family:Arial,sans-serif;color:#333;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:10px;">
    <tr>
      <td style="padding:24px 28px;background:#704c68;border-radius:10px 10px 0 0;color:#ffffff;font-size:22px;font-weight:bold;">
        <?= e(SITE_NAME) ?>
      </td>
    </tr>
    <tr>
      <td style="padding:28px;">
        <h2 style="margin:0 0 8px;color:#493447;"><?= e($heading) ?></h2>
        <p style="margin:0 0 20px;color:#555;">Hi <?= e($order['shipping_name']) ?>, <?= e($intro) ?></p>

        <p style="margin:0 0 6px;"><strong>Order #<?= (int) $order['id'] ?></strong>
          (<?= e(date('d M Y', strtotime($order['created_at']))) ?>)</p>

        <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;margin:12px 0;">
          <tr style="background:#f5ecf4;">
            <th align="left">Item</th>
            <th align="center">Qty</th>
            <th align="right">Amount</th>
          </tr>
          <?php foreach ($items as $item): ?>
            <tr>
              <td style="border-bottom:1px solid #eee;"><?= e($item['product_name']) ?></td>
              <td align="center" style="border-bottom:1px solid #eee;"><?= (int) $item['quantity'] ?></td>
              <td align="right" style="border-bottom:1px solid #eee;"><?= money((float) $item['price'] * (int) $item['quantity']) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>

        <p style="text-align:right;margin:4px 0;">Subtotal: <?= money($subtotal) ?></p>
        <?php if ((float) $order['discount'] > 0): ?>
          <p style="text-align:right;margin:4px 0;color:#1e6b34;">Discount (<?= e($order['coupon_code']) ?>): -<?= money($order['discount']) ?></p>
        <?php endif; ?>
        <p style="text-align:right;margin:4px 0;font-size:18px;"><strong>Total: <?= money($order['total']) ?></strong></p>

        <p style="margin:20px 0 4px;"><strong>Shipping to</strong></p>
        <p style="margin:0;color:#555;line-height:1.6;">
          <?= e($order['shipping_name']) ?><br>
          <?= e($order['phone']) ?><br>
          <?= e($order['address']) ?>, <?= e($order['city']) ?>
        </p>

        <p style="margin:16px 0 0;color:#555;">
          Payment: <?= e($order['payment_method']) ?> (<?= e(ucfirst($order['payment_status'] ?? 'unpaid')) ?>)
        </p>

        <p style="margin:26px 0 0;text-align:center;">
          <a href="<?= e($link) ?>" style="display:inline-block;padding:12px 26px;background:#704c68;color:#ffffff;text-decoration:none;border-radius:30px;font-weight:bold;">View your order</a>
        </p>
      </td>
    </tr>
    <tr>
      <td style="padding:16px 28px;text-align:center;font-size:12px;color:#999;">
        &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>
      </td>
    </tr>
  </table>
</body>
</html>
