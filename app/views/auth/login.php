<div class="auth-box">
  <h1>Login</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <?php foreach ($errors as $error): ?>
        <p><?= e($error) ?></p>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= BASE_URL ?>/auth/login">
    <?= csrfField() ?>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit" class="btn">Login</button>
  </form>

  <p class="auth-switch">New here? <a href="<?= BASE_URL ?>/auth/register">Create an account</a></p>
</div>