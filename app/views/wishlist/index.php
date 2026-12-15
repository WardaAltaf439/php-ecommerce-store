<h1>My Wishlist</h1>

<?php if (empty($products)): ?>
  <p class="cart-empty">Your wishlist is empty. Tap the heart on any product to save it here.</p>
  <a class="btn" href="<?= BASE_URL ?>/products">Browse products</a>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($products as $product): ?>
      <?php require APP_ROOT . '/views/partials/product-card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
