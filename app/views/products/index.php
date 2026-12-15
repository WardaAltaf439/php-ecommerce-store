<div class="page-head">
  <h1>Shop</h1>
</div>

<form method="get" action="<?= BASE_URL ?>/products" class="shop-bar">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search products...">

  <?php if ($activeCategory): ?>
    <input type="hidden" name="category" value="<?= (int) $activeCategory ?>">
  <?php endif; ?>

  <select name="sort" onchange="this.form.submit()" aria-label="Sort products">
    <?php foreach ($sortOptions as $value => $label): ?>
      <option value="<?= e($value) ?>" <?= $sort === $value ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit" class="btn btn-small">Search</button>
</form>

<div class="filters">
  <a class="chip <?= !$activeCategory ? 'active' : '' ?>"
     href="<?= shopUrl(['q' => $q, 'sort' => $sort]) ?>">All</a>

  <?php foreach ($categories as $category): ?>
    <a class="chip <?= $activeCategory === (int) $category['id'] ? 'active' : '' ?>"
       href="<?= shopUrl(['category' => (int) $category['id'], 'q' => $q, 'sort' => $sort]) ?>">
      <?= e($category['name']) ?>
    </a>
  <?php endforeach; ?>
</div>

<p class="results-note">
  <?= (int) $total ?> product<?= $total === 1 ? '' : 's' ?> found<?= $q !== '' ? ' for "' . e($q) . '"' : '' ?>
</p>

<?php if (empty($products)): ?>
  <p class="cart-empty">No products found. Try a different search or category.</p>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($products as $product): ?>
      <?php require APP_ROOT . '/views/partials/product-card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($totalPages > 1): ?>
  <nav class="pagination" aria-label="Pages">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <a class="<?= $i === $page ? 'active' : '' ?>"
         href="<?= shopUrl(['category' => (int) $activeCategory, 'q' => $q, 'sort' => $sort, 'page' => $i]) ?>"><?= $i ?></a>
    <?php endfor; ?>
  </nav>
<?php endif; ?>
