<?php
// Standalone printable invoice. Variables: $order, $items, $backUrl, $showCustomer (optional)
$subtotal = (float) $order['total'] + (float) $order['discount'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice #<?= (int) $order['id'] ?> | <?= e(SITE_NAME) ?></title>
  <style>
    * { box-sizing: border-box; }
    body { font-family: Arial, sans-serif; color: #333; margin: 0; padding: 30px; background: #f3eef3; }
    .sheet { max-width: 780px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 10px; }
    .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 30px; }
    .brand { font-size: 26px; font-weight: bold; color: #704c68; }
    h1 { margin: 0; font-size: 28px; letter-spacing: 2px; color: #493447; text-align: right; }
    .meta { text-align: right; font-size: 14px; line-height: 1.7; }
    .cols { display: flex; justify-content: space-between; gap: 20px; margin-bottom: 26px; font-size: 14px; line-height: 1.7; }
    .cols h3 { margin: 0 0 6px; font-size: 12px; letter-spacing: 1px; color: #987594; text-transform: uppercase; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    th { text-align: left; background: #f5ecf4; color: #5a3d54; padding: 10px; }
    td { padding: 10px; border-bottom: 1px solid #eee; }
    .num { text-align: right; }
    .totals { margin: 20px 0 0 auto; width: 280px; font-size: 14px; }
    .totals div { display: flex; justify-content: space-between; padding: 6px 0; }
    .totals .grand { border-top: 2px solid #704c68; margin-top: 6px; padding-top: 10px; font-size: 18px; font-weight: bold; }
    .thanks { margin-top: 36px; text-align: center; color: #888; font-size: 13px; }
    .actions { max-width: 780px; margin: 0 auto 16px; display: flex; gap: 10px; }
    .actions a, .actions button {
      padding: 9px 18px; border: 0; border-radius: 8px; background: #704c68; color: #fff;
      font-size: 14px; cursor: pointer; text-decoration: none;
    }
    .actions a { background: #fff; color: #704c68; border: 1px solid #704c68; }
    @media print {
      body { background: #fff; padding: 0; }
      .sheet { padding: 0; }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body>

<div class="actions no-print">
  <button type="button" onclick="window.print()">Print invoice</button>
  <a href="<?= e($backUrl) ?>">&larr; Back</a>
</div>

<div class="sheet">
  <div class="top">
    <div class="brand"><?= e(SITE_NAME) ?></div>
    <div>
      <h1>INVOICE</h1>
      <div class="meta">
        <div>Invoice no: INV-<?= str_pad((string) (int) $order['id'], 5, '0', STR_PAD_LEFT) ?></div>
        <div>Date: <?= e(date('d M Y', strtotime($order['created_at']))) ?></div>
        <div>Status: <?= e(ucfirst($order['status'])) ?></div>
      </div>
    </div>
  </div>

  <div class="cols">
    <div>
      <h3>Bill to</h3>
      <div><?= e($order['shipping_name']) ?></div>
      <div><?= e($order['phone']) ?></div>
      <div><?= e($order['address']) ?>, <?= e($order['city']) ?></div>
      <?php if (!empty($showCustomer)): ?>
        <div><?= e($order['customer_email']) ?></div>
      <?php endif; ?>
    </div>
    <div>
      <h3>Payment</h3>
      <div><?= e($order['payment_method']) ?></div>
      <div>Status: <?= e(ucfirst($order['payment_status'] ?? 'unpaid')) ?></div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Item</th>
        <th class="num">Price</th>
        <th class="num">Qty</th>
        <th class="num">Amount</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= e($item['product_name']) ?></td>
          <td class="num"><?= money($item['price']) ?></td>
          <td class="num"><?= (int) $item['quantity'] ?></td>
          <td class="num"><?= money((float) $item['price'] * (int) $item['quantity']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="totals">
    <div><span>Subtotal</span><span><?= money($subtotal) ?></span></div>
    <?php if ((float) $order['discount'] > 0): ?>
      <div><span>Discount (<?= e($order['coupon_code']) ?>)</span><span>-<?= money($order['discount']) ?></span></div>
    <?php endif; ?>
    <div class="grand"><span>Total</span><span><?= money($order['total']) ?></span></div>
  </div>

  <p class="thanks">Thank you for shopping with <?= e(SITE_NAME) ?>.</p>
</div>

</body>
</html>
