<div class="auth-box wide">
  <h1><?= e($title) ?></h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <?php foreach ($errors as $error): ?>
        <p><?= e($error) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <?= csrfField() ?>

    <label for="name">Product name</label>
    <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
      <option value="">Select category</option>
      <?php foreach ($categories as $category): ?>
        <option value="<?= (int) $category['id'] ?>"
          <?= (int) $old['category_id'] === (int) $category['id'] ? 'selected' : '' ?>>
          <?= e($category['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= e($old['description']) ?></textarea>

    <label for="price">Price (Rs.)</label>
    <input type="number" id="price" name="price" step="0.01" min="0" value="<?= e((string) $old['price']) ?>" required>

    <label for="stock">Stock</label>
    <input type="number" id="stock" name="stock" min="0" value="<?= e((string) $old['stock']) ?>" required>

    <label for="image">Image (JPG, PNG or WEBP, max 2MB)</label>
    <?php if (!empty($old['image'])): ?>
      <img class="thumb thumb-large" src="<?= UPLOAD_URL . '/' . e($old['image']) ?>" alt="">
    <?php endif; ?>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">

    <button type="submit" class="btn"><?= $isEdit ? 'Update Product' : 'Add Product' ?></button>
    <a href="<?= BASE_URL ?>/admin/products" class="cancel-link">Cancel</a>
  </form>
</div>