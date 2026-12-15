<h1>Checkout</h1>

<?php if (!empty($errors)): ?>
  <div class="alert alert-error">
    <?php foreach ($errors as $error): ?>
      <p><?= e($error) ?></p>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="checkout-grid">

  <div class="auth-box checkout-form">
    <h2>Shipping details</h2>

    <form method="post" action="<?= BASE_URL ?>/checkout">
      <?= csrfField() ?>

      <label for="name">Full name</label>
      <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>

      <label for="phone">Phone</label>
      <input type="text" id="phone" name="phone" value="<?= e($old['phone']) ?>" required>

      <label for="city">City</label>
      <input type="text" id="city" name="city" value="<?= e($old['city']) ?>" required>

      <label for="address">Complete address</label>
      <textarea id="address" name="address" rows="3" required><?= e($old['address']) ?></textarea>

      <p class="field-label">Payment method</p>

      <label class="pay-option">
        <input type="radio" name="payment" value="cod" <?= $old['payment_method'] === Order::PAY_COD ? 'checked' : '' ?>>
        <span><strong>Cash on Delivery</strong><small>Pay when your order arrives</small></span>
      </label>

      <label class="pay-option">
        <input type="radio" name="payment" value="card" <?= $old['payment_method'] === Order::PAY_CARD ? 'checked' : '' ?>>
        <span><strong>Card payment (demo)</strong><small>Test mode only. No real money is charged.</small></span>
      </label>

      <label class="check-row">
        <input type="checkbox" name="save_address" value="1" <?= $saveAddress ? 'checked' : '' ?>>
        Save this address to my account
      </label>

      <button type="submit" class="btn">Place order</button>
    </form>
  </div>

  <div class="order-box summary-box">
    <h2>Order summary</h2>

    <?php foreach ($items as $item): ?>
      <div class="summary-row">
        <span><?= e($item['product']['name']) ?> &times; <?= (int) $item['qty'] ?></span>
        <span><?= money($item['subtotal']) ?></span>
      </div>
    <?php endforeach; ?>

    <div class="summary-row"><span>Subtotal</span><span><?= money($subtotal) ?></span></div>

    <?php if ($discount > 0): ?>
      <div class="summary-row discount-row">
        <span>Discount (<?= e($coupon['code']) ?>)</span>
        <span>-<?= money($discount) ?></span>
      </div>
    <?php endif; ?>

    <div class="summary-row summary-total">
      <span>Total</span>
      <span><?= money($total) ?></span>
    </div>

    <a class="cancel-link" href="<?= BASE_URL ?>/cart">&larr; Back to cart</a>
  </div>

</div>
