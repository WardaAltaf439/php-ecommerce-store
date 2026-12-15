<div class="page-head">
  <h1>Manage Categories</h1>
  <a class="btn btn-small" href="<?= BASE_URL ?>/manage/dashboard">&larr; Dashboard</a>
</div>

<div class="auth-box wide category-add">
  <form method="post" action="<?= BASE_URL ?>/manage/addCategory" class="qty-form">
    <?= csrfField() ?>
    <input type="text" name="name" placeholder="New category name" maxlength="60" required>
    <button type="submit" class="btn btn-small">Add category</button>
  </form>
</div>

<div class="table-wrap">
  <table class="table">
    <thead>
      <tr><th>Category</th><th>Products</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $category): ?>
        <tr>
          <td><?= e($category['name']) ?></td>
          <td><?= (int) $category['product_count'] ?></td>
          <td>
            <?php if ((int) $category['product_count'] === 0): ?>
              <form method="post" action="<?= BASE_URL ?>/manage/deleteCategory"
                    onsubmit="return confirm('Delete this category?');">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                <button type="submit" class="btn btn-small btn-danger">Delete</button>
              </form>
            <?php else: ?>
              <span class="muted">In use</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
