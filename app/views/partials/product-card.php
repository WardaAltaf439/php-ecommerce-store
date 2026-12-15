<?php
$inWishlist = in_array((int) $product['id'], wishlistIds(), true);
$rating     = $product['avg_rating'] ?? null;
?>
<article class="product-card">
  <div class="product-media">
    <a href="<?= BASE_URL ?>/products/show/<?= (int) $product['id'] ?>">
      <?php if ($product['image']): ?>
        <img class="product-img" src="<?= UPLOAD_URL . '/' . e($product['image']) ?>" alt="<?= e($product['name']) ?>">
      <?php else: ?>
        <div class="product-img product-img-empty">No image</div>
      <?php endif; ?>
    </a>

    <?php if (isLoggedIn()): ?>
      <form method="post" action="<?= BASE_URL ?>/wishlist/toggle" class="wish-form">
        <?= csrfField() ?>
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
        <button type="submit" class="wish-btn <?= $inWishlist ? 'active' : '' ?>"
                title="<?= $inWishlist ? 'Remove from wishlist' : 'Add to wishlist' ?>"
                aria-label="Toggle wishlist"><?= $inWishlist ? '♥' : '♡' ?></button>
      </form>
    <?php else: ?>
      <a class="wish-btn wish-link" href="<?= BASE_URL ?>/auth/login" title="Login to save">♡</a>
    <?php endif; ?>

    <?php if ((int) $product['stock'] > 0 && (int) $product['stock'] <= 5): ?>
      <span class="stock-tag">Only <?= (int) $product['stock'] ?> left</span>
    <?php endif; ?>
  </div>

  <div class="product-body">
    <p class="product-cat"><?= e($product['category_name']) ?></p>
    <h3>
      <a href="<?= BASE_URL ?>/products/show/<?= (int) $product['id'] ?>"><?= e($product['name']) ?></a>
    </h3>

    <?php if ($rating !== null): ?>
      <p class="rating">
        <span class="stars"><?= stars($rating) ?></span>
        <span class="muted">(<?= (int) $product['review_count'] ?>)</span>
      </p>
    <?php endif; ?>

    <p class="product-price"><?= money($product['price']) ?></p>

    <?php if ((int) $product['stock'] > 0): ?>
      <form method="post" action="<?= BASE_URL ?>/cart/add">
        <?= csrfField() ?>
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
        <input type="hidden" name="qty" value="1">
        <button type="submit" class="btn btn-small">Add to cart</button>
      </form>
    <?php else: ?>
      <p class="out-of-stock">Out of stock</p>
    <?php endif; ?>
  </div>
</article>
