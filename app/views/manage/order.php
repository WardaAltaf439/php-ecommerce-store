<?php require APP_ROOT . '/views/partials/order-details.php'; ?>

<p class="invoice-link">
  <a class="btn btn-small" target="_blank" href="<?= BASE_URL ?>/manage/invoice/<?= (int) $order['id'] ?>">Print invoice</a>
</p>

<div class="order-box status-box">
  <h3>Update status</h3>

  <?php if ($order['status'] === 'cancelled'): ?>
    <p class="muted">This order is cancelled. Its status cannot be changed.</p>
  <?php else: ?>
    <form method="post" action="<?= BASE_URL ?>/manage/status" class="qty-form">
      <?= csrfField() ?>
      <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">

      <select name="status" class="status-select">
        <?php foreach ($statuses as $status): ?>
          <option value="<?= e($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>>
            <?= e(ucfirst($status)) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button type="submit" class="btn btn-small">Save</button>
    </form>
    <p class="muted pay-note">Choosing Cancelled returns the items to stock.</p>
  <?php endif; ?>
</div>

<a class="cancel-link" href="<?= BASE_URL ?>/manage/orders">&larr; All orders</a>
