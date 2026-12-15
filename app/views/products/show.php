<?php
$avg       = $product['avg_rating'];
$count     = (int) $product['review_count'];
$inWishlist = isLoggedIn() && in_array((int) $product['id'], wishlistIds(), true);
?>

<nav class="breadcrumb" aria-label="Breadcrumb">
  <a href="<?= BASE_URL ?>/">Home</a>
  <span>/</span>
  <a href="<?= BASE_URL ?>/products">Shop</a>
  <span>/</span>
  <a href="<?= shopUrl(['category' => (int) $product['category_id']]) ?>"><?= e($product['category_name']) ?></a>
  <span>/</span>
  <span class="current"><?= e($product['name']) ?></span>
</nav>

<div class="detail">
  <div class="detail-image">
    <?php if ($product['image']): ?>
      <img src="<?= UPLOAD_URL . '/' . e($product['image']) ?>" alt="<?= e($product['name']) ?>">
    <?php else: ?>
      <div class="product-img product-img-empty">No image</div>
    <?php endif; ?>
  </div>

  <div class="detail-info">
    <p class="product-cat"><?= e($product['category_name']) ?></p>
    <h1><?= e($product['name']) ?></h1>

    <p class="rating">
      <?php if ($avg !== null): ?>
        <span class="stars"><?= stars($avg) ?></span>
        <span class="muted"><?= e((string) $avg) ?> out of 5 (<?= $count ?> review<?= $count === 1 ? '' : 's' ?>)</span>
      <?php else: ?>
        <span class="muted">No reviews yet</span>
      <?php endif; ?>
    </p>

    <p class="product-price big"><?= money($product['price']) ?></p>
    <p class="detail-desc"><?= nl2br(e($product['description'])) ?></p>

    <?php if ((int) $product['stock'] > 0): ?>
      <p class="in-stock"><?= (int) $product['stock'] ?> in stock</p>

      <form method="post" action="<?= BASE_URL ?>/cart/add">
        <?= csrfField() ?>
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

        <label for="qty">Quantity</label>
        <input type="number" id="qty" name="qty" value="1" min="1" max="<?= (int) $product['stock'] ?>" class="qty-input">

        <button type="submit" class="btn">Add to cart</button>
      </form>
    <?php else: ?>
      <p class="out-of-stock">Out of stock</p>
    <?php endif; ?>

    <div class="detail-actions">
      <?php if (isLoggedIn()): ?>
        <form method="post" action="<?= BASE_URL ?>/wishlist/toggle">
          <?= csrfField() ?>
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
          <button type="submit" class="btn btn-outline-dark btn-small">
            <?= $inWishlist ? '♥ Remove from wishlist' : '♡ Add to wishlist' ?>
          </button>
        </form>
      <?php else: ?>
        <a class="btn btn-outline-dark btn-small" href="<?= BASE_URL ?>/auth/login">♡ Login to save</a>
      <?php endif; ?>

      <a class="cancel-link" href="<?= BASE_URL ?>/products">&larr; Back to shop</a>
    </div>
  </div>
</div>

<section class="reviews">
  <h2>Customer reviews</h2>

  <?php if (empty($reviews)): ?>
    <p class="muted">No reviews yet. Be the first to review this product.</p>
  <?php else: ?>
    <?php foreach ($reviews as $review): ?>
      <div class="review">
        <div class="review-head">
          <strong><?= e($review['user_name']) ?></strong>
          <span class="stars"><?= stars($review['rating']) ?></span>
          <span class="muted"><?= e(date('d M Y', strtotime($review['created_at']))) ?></span>
        </div>
        <?php if ($review['comment'] !== null && $review['comment'] !== ''): ?>
          <p><?= nl2br(e($review['comment'])) ?></p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if (isLoggedIn()): ?>
    <div class="auth-box review-form">
      <h3><?= $userReview ? 'Update your review' : 'Write a review' ?></h3>

      <form method="post" action="<?= BASE_URL ?>/reviews/save">
        <?= csrfField() ?>
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

        <label for="rating">Rating</label>
        <select id="rating" name="rating" required>
          <option value="">Select rating</option>
          <?php foreach ([5 => 'Excellent', 4 => 'Good', 3 => 'Okay', 2 => 'Poor', 1 => 'Terrible'] as $value => $label): ?>
            <option value="<?= $value ?>" <?= $userReview && (int) $userReview['rating'] === $value ? 'selected' : '' ?>>
              <?= $value ?> - <?= e($label) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="comment">Comment (optional)</label>
        <textarea id="comment" name="comment" rows="3" maxlength="1000"><?= e($userReview['comment'] ?? '') ?></textarea>

        <button type="submit" class="btn"><?= $userReview ? 'Update review' : 'Submit review' ?></button>
      </form>
    </div>
  <?php else: ?>
    <p><a class="cancel-link" href="<?= BASE_URL ?>/auth/login">Login</a> to write a review.</p>
  <?php endif; ?>
</section>

<?php if (!empty($related)): ?>
  <h2 class="section-title">You may also like</h2>
  <div class="product-grid">
    <?php foreach ($related as $product): ?>
      <?php require APP_ROOT . '/views/partials/product-card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
