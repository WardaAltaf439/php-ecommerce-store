<section class="slider" id="homeSlider" aria-label="Featured">
  <div class="slides">

    <div class="slide slide-brand active">
      <div class="slide-text">
        <span class="slide-tag">Welcome</span>
        <h1>Welcome to <?= e(SITE_NAME) ?></h1>
        <p>Quality products, easy ordering and cash on delivery.</p>
        <a class="btn btn-light" href="<?= BASE_URL ?>/products">Shop now</a>
      </div>
      <div class="slide-art" aria-hidden="true"><span></span><span></span><span></span></div>
    </div>

    <?php foreach ($slides as $i => $slide): ?>
      <div class="slide slide-product slide-v<?= $i % 2 ?>">
        <div class="slide-text">
          <span class="slide-tag"><?= e($slide['category_name']) ?></span>
          <h2><?= e($slide['name']) ?></h2>
          <p><?= e(mb_strimwidth((string) $slide['description'], 0, 110, '...')) ?></p>
          <p class="slide-price"><?= money($slide['price']) ?></p>
          <a class="btn btn-light" href="<?= BASE_URL ?>/products/show/<?= (int) $slide['id'] ?>">View product</a>
        </div>
        <div class="slide-image">
          <img src="<?= UPLOAD_URL . '/' . e($slide['image']) ?>" alt="<?= e($slide['name']) ?>">
        </div>
      </div>
    <?php endforeach; ?>

  </div>

  <button type="button" class="slider-arrow prev" aria-label="Previous slide">&#8249;</button>
  <button type="button" class="slider-arrow next" aria-label="Next slide">&#8250;</button>
  <div class="slider-dots"></div>
</section>

<?php if (!empty($categories)): ?>
  <h2 class="section-title">Shop by category</h2>
  <div class="category-tiles">
    <?php foreach ($categories as $category): ?>
      <a class="category-tile" href="<?= shopUrl(['category' => (int) $category['id']]) ?>">
        <strong><?= e($category['name']) ?></strong>
        <span><?= (int) $category['product_count'] ?> products</span>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="features-strip">
  <div><strong>Cash on Delivery</strong><span>Pay when your order arrives</span></div>
  <div><strong>Discount codes</strong><span>Apply a coupon at the cart</span></div>
  <div><strong>Track your orders</strong><span>See the status and print invoices</span></div>
  <div><strong>Wishlist &amp; reviews</strong><span>Save favourites and share feedback</span></div>
</div>

<h2 class="section-title">New arrivals</h2>

<?php if (empty($products)): ?>
  <p>No products yet. Please check back soon.</p>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($products as $product): ?>
      <?php require APP_ROOT . '/views/partials/product-card.php'; ?>
    <?php endforeach; ?>
  </div>

  <p class="center-link"><a class="btn" href="<?= BASE_URL ?>/products">View all products</a></p>
<?php endif; ?>
