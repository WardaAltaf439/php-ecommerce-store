<div class="page-head">
  <h1>My Account</h1>
  <a class="btn btn-small" href="<?= BASE_URL ?>/orders">My orders</a>
</div>

<div class="account-grid">

  <div class="auth-box account-box">
    <h2>Profile and saved address</h2>

    <form method="post" action="<?= BASE_URL ?>/account/updateProfile">
      <?= csrfField() ?>

      <label for="name">Name</label>
      <input type="text" id="name" name="name" value="<?= e($user['name']) ?>" required>

      <label for="email">Email</label>
      <input type="email" id="email" value="<?= e($user['email']) ?>" disabled>

      <label for="phone">Phone</label>
      <input type="text" id="phone" name="phone" value="<?= e($user['phone']) ?>">

      <label for="city">City</label>
      <input type="text" id="city" name="city" value="<?= e($user['city']) ?>">

      <label for="address">Address</label>
      <textarea id="address" name="address" rows="3"><?= e($user['address']) ?></textarea>

      <button type="submit" class="btn">Save profile</button>
    </form>
  </div>

  <div class="auth-box account-box">
    <h2>Change password</h2>

    <form method="post" action="<?= BASE_URL ?>/account/updatePassword">
      <?= csrfField() ?>

      <label for="current_password">Current password</label>
      <input type="password" id="current_password" name="current_password" required>

      <label for="new_password">New password</label>
      <input type="password" id="new_password" name="new_password" minlength="8" required>

      <label for="confirm_password">Confirm new password</label>
      <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>

      <button type="submit" class="btn">Change password</button>
    </form>
  </div>

</div>
