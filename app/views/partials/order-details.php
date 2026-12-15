<div class="order-meta">
  <h1>
    Order #<?= (int) $order['id'] ?>
    <span class="badge badge-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span>
  </h1>
  <p>Placed on <?= e(date('d M Y, h:i A', strtotime($order['created_at']))) ?></p>
</div>

<div class="order-cols">
  <div class="order-box">
    <h3>Shipping details</h3>
    <p><?= e($order['shipping_name']) ?></p>
    <p><?= e($order['phone']) ?></p>
    <p><?= e($order['address']) ?>, <?= e($order['city']) ?></p>
    <?php $payStatus = $order['payment_status'] ?? 'unpaid'; ?>
    <p class="muted">Payment: <?= e($order['payment_method']) ?>
      <span class="badge badge-pay-<?= e($payStatus) ?>"><?= e(ucfirst($payStatus)) ?></span>
    </p>
    <?php if (!empty($order['payment_reference'])): ?>
      <p class="muted">Reference: <?= e($order['payment_reference']) ?></p>
    <?php endif; ?>
  </div>

  <?php if (!empty($showCustomer)): ?>
    <div class="order-box">
      <h3>Customer</h3>
      <p><?= e($order['customer_name']) ?></p>
      <p><?= e($order['customer_email']) ?></p>
    </div>
  <?php endif; ?>
</div>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= e($item['product_name']) ?></td>
          <td>Rs. <?= number_format((float) $item['price'], 2) ?></td>
          <td><?= (int) $item['quantity'] ?></td>
          <td>Rs. <?= number_format((float) $item['price'] * (int) $item['quantity'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php $orderSubtotal = (float) $order['total'] + (float) $order['discount']; ?>
<div class="cart-total order-totals">
  <p>Subtotal: <?= money($orderSubtotal) ?></p>
  <?php if ((float) $order['discount'] > 0): ?>
    <p class="discount-row">Discount (<?= e($order['coupon_code']) ?>): -<?= money($order['discount']) ?></p>
  <?php endif; ?>
  <p>Total: <strong><?= money($order['total']) ?></strong></p>
</div>
