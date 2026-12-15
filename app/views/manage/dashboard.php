<div class="page-head">
  <h1>Dashboard</h1>
  <div class="quick-links">
    <a class="btn btn-small" href="<?= BASE_URL ?>/admin/create">+ Add product</a>
    <a class="btn btn-small" href="<?= BASE_URL ?>/admin/products">Products</a>
    <a class="btn btn-small" href="<?= BASE_URL ?>/manage/orders">Orders</a>
    <a class="btn btn-small" href="<?= BASE_URL ?>/manage/categories">Categories</a>
    <a class="btn btn-small" href="<?= BASE_URL ?>/manage/coupons">Coupons</a>
  </div>
</div>

<div class="stat-grid">
  <div class="stat">
    <span class="stat-label">Revenue</span>
    <strong><?= money($stats['revenue']) ?></strong>
    <small>Cancelled orders excluded</small>
  </div>
  <div class="stat">
    <span class="stat-label">Orders</span>
    <strong><?= (int) $stats['orders'] ?></strong>
  </div>
  <div class="stat">
    <span class="stat-label">Pending orders</span>
    <strong><?= (int) $stats['pending'] ?></strong>
  </div>
  <div class="stat">
    <span class="stat-label">Products</span>
    <strong><?= (int) $stats['products'] ?></strong>
  </div>
  <div class="stat">
    <span class="stat-label">Customers</span>
    <strong><?= (int) $stats['customers'] ?></strong>
  </div>
</div>

<div class="chart-box">
  <h2>Sales - last 14 days</h2>
  <canvas id="salesChart" height="110" aria-label="Sales chart"></canvas>
</div>

<div class="dash-cols">
  <div>
    <h2>Recent orders</h2>
    <?php if (empty($recent)): ?>
      <p class="muted">No orders yet.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $order): ?>
              <tr>
                <td>#<?= (int) $order['id'] ?></td>
                <td><?= e($order['customer_name']) ?></td>
                <td><?= money($order['total']) ?></td>
                <td><span class="badge badge-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></td>
                <td><a class="btn btn-small" href="<?= BASE_URL ?>/manage/order/<?= (int) $order['id'] ?>">View</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div>
    <h2>Low stock (5 or less)</h2>
    <?php if (empty($lowStock)): ?>
      <p class="muted">All products are well stocked.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr><th>Product</th><th>Stock</th><th></th></tr>
          </thead>
          <tbody>
            <?php foreach ($lowStock as $product): ?>
              <tr>
                <td><?= e($product['name']) ?></td>
                <td><?= (int) $product['stock'] === 0 ? '<span class="out-of-stock">0</span>' : (int) $product['stock'] ?></td>
                <td><a class="btn btn-small" href="<?= BASE_URL ?>/admin/edit/<?= (int) $product['id'] ?>">Edit</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<h2 class="top-title">Top selling products</h2>

<?php if (empty($top)): ?>
  <p class="muted">No sales yet.</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr><th>Product</th><th>Units sold</th><th>Revenue</th></tr>
      </thead>
      <tbody>
        <?php foreach ($top as $row): ?>
          <tr>
            <td><?= e($row['product_name']) ?></td>
            <td><?= (int) $row['sold'] ?></td>
            <td><?= money($row['revenue']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  var data = <?= json_encode($chart, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  var canvas = document.getElementById('salesChart');

  if (!canvas || typeof Chart === 'undefined') { return; }

  new Chart(canvas, {
    type: 'bar',
    data: {
      labels: data.labels,
      datasets: [
        { type: 'bar', label: 'Revenue (Rs.)', data: data.revenue, backgroundColor: 'rgba(112, 76, 104, .75)', borderRadius: 6, yAxisID: 'y' },
        { type: 'line', label: 'Orders', data: data.orders, borderColor: '#c0392b', backgroundColor: '#c0392b', tension: .3, yAxisID: 'y1' }
      ]
    },
    options: {
      responsive: true,
      interaction: { mode: 'index', intersect: false },
      scales: {
        y:  { beginAtZero: true, title: { display: true, text: 'Revenue' } },
        y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { precision: 0 }, title: { display: true, text: 'Orders' } }
      }
    }
  });
})();
</script>
