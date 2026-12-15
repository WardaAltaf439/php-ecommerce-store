<?php $exportQuery = http_build_query(array_filter(['q' => $q, 'status' => $status])); ?>

<div class="page-head">
  <h1>Manage Orders</h1>
  <a class="btn btn-small" href="<?= BASE_URL ?>/manage/exportOrders<?= $exportQuery ? '?' . $exportQuery : '' ?>">Export CSV</a>
</div>

<form method="get" action="<?= BASE_URL ?>/manage/orders" class="shop-bar">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search by order number, name or email">

  <select name="status" aria-label="Filter by status">
    <option value="">All statuses</option>
    <?php foreach ($statuses as $s): ?>
      <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit" class="btn btn-small">Filter</button>

  <?php if ($q !== '' || $status !== ''): ?>
    <a class="cancel-link" href="<?= BASE_URL ?>/manage/orders">Clear</a>
  <?php endif; ?>
</form>

<p class="results-note"><?= count($orders) ?> order<?= count($orders) === 1 ? '' : 's' ?> found</p>

<?php if (empty($orders)): ?>
  <p>No orders match your search.</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Order</th>
          <th>Customer</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
          <th>Payment</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td>#<?= (int) $order['id'] ?></td>
            <td><?= e($order['customer_name']) ?></td>
            <td><?= e(date('d M Y', strtotime($order['created_at']))) ?></td>
            <td><?= money($order['total']) ?></td>
            <td><span class="badge badge-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></td>
            <td><span class="badge badge-pay-<?= e($order['payment_status'] ?? 'unpaid') ?>"><?= e(ucfirst($order['payment_status'] ?? 'unpaid')) ?></span></td>
            <td><a class="btn btn-small" href="<?= BASE_URL ?>/manage/order/<?= (int) $order['id'] ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
