<h1>Your Cart</h1>

<?php if (!empty($couponMessage)): ?>
  <div class="alert alert-error"><p><?= e($couponMessage) ?></p></div>
<?php endif; ?>

<?php if (empty($items)): ?>
  <p class="cart-empty">Your cart is empty.</p>
  <a class="btn" href="<?= BASE_URL ?>/products">Continue shopping</a>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <?php $product = $item['product']; ?>
          <tr>
            <td>
              <div class="cart-product">
                <?php if ($product['image']): ?>
                  <img class="thumb" src="<?= UPLOAD_URL . '/' . e($product['image']) ?>" alt="">
                <?php else: ?>
                  <span class="thumb thumb-empty">No image</span>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/products/show/<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a>
              </div>
            </td>
            <td><?= money($product['price']) ?></td>
            <td>
              <form method="post" action="<?= BASE_URL ?>/cart/update" class="qty-form">
                <?= csrfField() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <input type="number" name="qty" value="<?= (int) $item['qty'] ?>" min="1" max="<?= (int) $product['stock'] ?>" class="qty-input">
                <button type="submit" class="btn btn-small">Update</button>
              </form>
            </td>
            <td><?= money($item['subtotal']) ?></td>
            <td>
              <form method="post" action="<?= BASE_URL ?>/cart/remove">
                <?= csrfField() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <button type="submit" class="btn btn-small btn-danger">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="cart-bottom">
    <div class="order-box coupon-box">
      <h3>Discount code</h3>

      <?php if ($coupon): ?>
        <p class="coupon-applied">
          &#10003; <strong><?= e($coupon['code']) ?></strong> applied (-<?= money($discount) ?>)
        </p>
        <form method="post" action="<?= BASE_URL ?>/cart/removeCoupon">
          <?= csrfField() ?>
          <button type="submit" class="btn btn-small btn-danger">Remove coupon</button>
        </form>
      <?php else: ?>
        <form method="post" action="<?= BASE_URL ?>/cart/applyCoupon" class="qty-form">
          <?= csrfField() ?>
          <input type="text" name="code" placeholder="Enter code" maxlength="20" class="coupon-input" required>
          <button type="submit" class="btn btn-small">Apply</button>
        </form>
      <?php endif; ?>
    </div>

    <div class="order-box totals-box">
      <div class="summary-row"><span>Subtotal</span><span><?= money($subtotal) ?></span></div>

      <?php if ($discount > 0): ?>
        <div class="summary-row discount-row"><span>Discount</span><span>-<?= money($discount) ?></span></div>
      <?php endif; ?>

      <div class="summary-row summary-total"><span>Total</span><span><?= money($total) ?></span></div>

      <a class="btn" href="<?= BASE_URL ?>/checkout">Proceed to checkout</a>
    </div>
  </div>
<?php endif; ?>
