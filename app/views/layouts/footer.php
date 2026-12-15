</main>

<footer class="site-footer">
  <div class="wrap footer-grid">
    <div>
      <h4><?= e(SITE_NAME) ?></h4>
      <p>Quality products, easy ordering and cash on delivery.</p>
    </div>

    <div>
      <h4>Shop</h4>
      <a href="<?= BASE_URL ?>/products">All products</a>
      <a href="<?= BASE_URL ?>/cart">Cart</a>
      <?php if (isLoggedIn()): ?>
        <a href="<?= BASE_URL ?>/wishlist">Wishlist</a>
      <?php endif; ?>
    </div>

    <div>
      <h4>Account</h4>
      <?php if (isLoggedIn()): ?>
        <a href="<?= BASE_URL ?>/account">My account</a>
        <a href="<?= BASE_URL ?>/orders">My orders</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/auth/login">Login</a>
        <a href="<?= BASE_URL ?>/auth/register">Register</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="footer-bottom">
    &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.
  </div>
</footer>

<script src="<?= BASE_URL ?>/js/slider.js"></script>
<script src="<?= BASE_URL ?>/js/site.js"></script>

</body>
</html>
