<div class="auth-box">
  <h1>Create account</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <?php foreach ($errors as $error): ?>
        <p><?= e($error) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= BASE_URL ?>/auth/register">
    <?= csrfField() ?>

    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <label for="confirm_password">Confirm password</label>
    <input type="password" id="confirm_password" name="confirm_password" required>

    <button type="submit" class="btn">Register</button>
  </form>

  <p class="auth-switch">Already have an account? <a href="<?= BASE_URL ?>/auth/login">Login</a></p>
</div>