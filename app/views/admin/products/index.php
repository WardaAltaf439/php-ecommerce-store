
<div class="page-head">
  <h1>Manage Products</h1>
  <a class="btn" href="<?= BASE_URL ?>/admin/create">+ Add Product</a>
</div>

<?php if (empty($products)): ?>
  <p>No products yet. Add your first product.</p>
<?php else: ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $product): ?>
          <tr>
            <td>
              <?php if ($product['image']): ?>
                <img class="thumb" src="<?= UPLOAD_URL . '/' . e($product['image']) ?>" alt="">
              <?php else: ?>
                <span class="thumb thumb-empty">No image</span>
              <?php endif; ?>
            </td>
            <td><?= e($product['name']) ?></td>
            <td><?= e($product['category_name']) ?></td>
            <td>Rs. <?= number_format((float) $product['price'], 2) ?></td>
            <td><?= (int) $product['stock'] ?></td>
            <td class="actions">
              <a class="btn btn-small" href="<?= BASE_URL ?>/admin/edit/<?= (int) $product['id'] ?>">Edit</a>

              <form method="post" action="<?= BASE_URL ?>/admin/delete"
                    onsubmit="return confirm('Delete this product?');">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                <button type="submit" class="btn btn-small btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
