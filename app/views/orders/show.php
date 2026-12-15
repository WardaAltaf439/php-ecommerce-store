<?php require APP_ROOT . '/views/partials/order-details.php'; ?>

<p class="invoice-link">
  <a class="btn btn-small" target="_blank" href="<?= BASE_URL ?>/orders/invoice/<?= (int) $order['id'] ?>">Print invoice</a>
</p>

<?php if ($order['payment_method'] === Order::PAY_CARD && $order['status'] !== 'cancelled'
          && in_array($order['payment_status'] ?? '', ['pending', 'failed'], true)): ?>
  <p class="invoice-link">
    <a class="btn" href="<?= BASE_URL ?>/payment/pay/<?= (int) $order['id'] ?>">Pay now</a>
  </p>
<?php endif; ?>

<?php if ($order['status'] === 'pending'): ?>
  <form method="post" action="<?= BASE_URL ?>/orders/cancel"
        onsubmit="return confirm('Cancel this order?');" class="cancel-order">
    <?= csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
    <button type="submit" class="btn btn-small btn-danger">Cancel order</button>
  </form>
<?php endif; ?>

<a class="cancel-link" href="<?= BASE_URL ?>/orders">&larr; All my orders</a>
