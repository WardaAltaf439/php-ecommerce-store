<div class="page-head">
  <h1>Manage Coupons</h1>
  <a class="btn btn-small" href="<?= BASE_URL ?>/manage/dashboard">&larr; Dashboard</a>
</div>

<div class="auth-box wide coupon-add">
  <h3>Create a coupon</h3>

  <form method="post" action="<?= BASE_URL ?>/manage/addCoupon">
    <?= csrfField() ?>

    <label for="code">Code (letters and numbers)</label>
    <input type="text" id="code" name="code" maxlength="20" placeholder="SAVE20" required>

    <label for="type">Discount type</label>
    <select id="type" name="type" required>
      <option value="percent">Percent (%)</option>
      <option value="fixed">Fixed amount (Rs.)</option>
    </select>

    <label for="value">Value</label>
    <input type="number" id="value" name="value" step="0.01" min="0.01" required>

    <label for="min_total">Minimum order total (Rs.) - optional</label>
    <input type="number" id="min_total" name="min_total" step="0.01" min="0" value="0">

    <label for="max_uses">Max uses - optional</label>
    <input type="number" id="max_uses" name="max_uses" min="1">

    <label for="expires_at">Expiry date - optional</label>
    <input type="date" id="expires_at" name="expires_at">

    <button type="submit" class="btn">Create coupon</button>
  </form>
</div>

<?php if (empty($coupons)): ?>
  <p>No coupons yet.</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Code</th>
          <th>Discount</th>
          <th>Min total</th>
          <th>Used</th>
          <th>Expires</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($coupons as $coupon): ?>
          <tr>
            <td><strong><?= e($coupon['code']) ?></strong></td>
            <td><?= $coupon['type'] === 'percent' ? e(rtrim(rtrim((string) $coupon['value'], '0'), '.')) . '%' : money($coupon['value']) ?></td>
            <td><?= money($coupon['min_total']) ?></td>
            <td><?= (int) $coupon['used_count'] ?><?= $coupon['max_uses'] !== null ? ' / ' . (int) $coupon['max_uses'] : '' ?></td>
            <td><?= $coupon['expires_at'] ? e(date('d M Y', strtotime($coupon['expires_at']))) : '-' ?></td>
            <td>
              <span class="badge badge-<?= (int) $coupon['is_active'] ? 'delivered' : 'cancelled' ?>">
                <?= (int) $coupon['is_active'] ? 'Active' : 'Disabled' ?>
              </span>
            </td>
            <td class="actions">
              <form method="post" action="<?= BASE_URL ?>/manage/toggleCoupon">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $coupon['id'] ?>">
                <button type="submit" class="btn btn-small"><?= (int) $coupon['is_active'] ? 'Disable' : 'Enable' ?></button>
              </form>

              <form method="post" action="<?= BASE_URL ?>/manage/deleteCoupon"
                    onsubmit="return confirm('Delete this coupon?');">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $coupon['id'] ?>">
                <button type="submit" class="btn btn-small btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
