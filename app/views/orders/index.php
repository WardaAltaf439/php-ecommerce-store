<h1>My Orders</h1>

<?php if (empty($orders)): ?>
  <p class="cart-empty">You have not placed any orders yet.</p>
  <a class="btn" href="<?= BASE_URL ?>/products">Start shopping</a>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td>#<?= (int) $order['id'] ?></td>
            <td><?= e(date('d M Y', strtotime($order['created_at']))) ?></td>
            <td>Rs. <?= number_format((float) $order['total'], 2) ?></td>
            <td><span class="badge badge-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></td>
            <td><a class="btn btn-small" href="<?= BASE_URL ?>/orders/show/<?= (int) $order['id'] ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
