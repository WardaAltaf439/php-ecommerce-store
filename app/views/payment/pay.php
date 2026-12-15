<div class="test-banner">
  <strong>TEST MODE.</strong> This is a demo payment page. No real money is charged.
  Please do not enter your real card details.
</div>

<div class="pay-layout">

  <div class="auth-box pay-card">
    <h1>Card payment</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
          <p><?= e($error) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>/payment/pay/<?= (int) $order['id'] ?>" autocomplete="off">
      <?= csrfField() ?>

      <label for="holder">Name on card</label>
      <input type="text" id="holder" name="holder" value="<?= e($holder) ?>" required>

      <label for="number">Card number</label>
      <input type="text" id="number" name="number" inputmode="numeric" placeholder="4242 4242 4242 4242" maxlength="23" required>

      <div class="pay-row">
        <div>
          <label for="expiry">Expiry (MM/YY)</label>
          <input type="text" id="expiry" name="expiry" inputmode="numeric" placeholder="12/30" maxlength="5" required>
        </div>
        <div>
          <label for="cvc">CVC</label>
          <input type="password" id="cvc" name="cvc" inputmode="numeric" placeholder="123" maxlength="4" required>
        </div>
      </div>

      <button type="submit" class="btn pay-submit">Pay <?= money($order['total']) ?></button>
    </form>

    <a class="cancel-link" href="<?= BASE_URL ?>/orders/show/<?= (int) $order['id'] ?>">Pay later</a>
  </div>

  <div class="order-box">
    <h3>Order #<?= (int) $order['id'] ?></h3>
    <p class="muted">Amount to pay</p>
    <p class="pay-amount"><?= money($order['total']) ?></p>

    <div class="test-cards">
      <h4>Test cards</h4>
      <p><code>4242 4242 4242 4242</code> payment succeeds</p>
      <p><code>4000 0000 0000 0002</code> card declined</p>
      <p><code>4000 0000 0000 9995</code> insufficient funds</p>
      <p class="muted">Use any future expiry date and any 3 digit CVC.</p>
    </div>
  </div>

</div>

<script>
(function () {
  var number = document.getElementById('number');
  var expiry = document.getElementById('expiry');

  if (number) {
    number.addEventListener('input', function () {
      var digits = number.value.replace(/\D/g, '').slice(0, 19);
      number.value = digits.replace(/(.{4})/g, '$1 ').trim();
    });
  }

  if (expiry) {
    expiry.addEventListener('input', function () {
      var digits = expiry.value.replace(/\D/g, '').slice(0, 4);
      expiry.value = digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
    });
  }
})();
</script>
