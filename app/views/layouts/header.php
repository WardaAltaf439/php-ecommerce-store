<?php
// Header ke liye chhote variables (hdr prefix taake page ke variables se na takrayein)
$hdrPath   = trim((string) ($_GET['url'] ?? ''), '/');
$hdrCat    = isset($_GET['category']) && is_string($_GET['category']) ? (int) $_GET['category'] : 0;
$hdrOnShop = $hdrPath === 'products';
$hdrQuery  = $hdrOnShop && isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$hdrWish   = isLoggedIn() ? count(wishlistIds()) : 0;
$hdrCart   = cartCount();

$hdrInitial = e(mb_strtoupper(mb_substr(SITE_NAME, 0, 1)));
$hdrFavicon = 'data:image/svg+xml,' . rawurlencode(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" rx="14" fill="#704c68"/>'
    . '<text x="32" y="44" font-size="36" text-anchor="middle" fill="#fff" font-family="Georgia,serif" font-weight="bold">'
    . $hdrInitial . '</text></svg>'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#704c68">
  <title><?= e($title ?? 'Home') ?> | <?= e(SITE_NAME) ?></title>
  <link rel="icon" href="<?= $hdrFavicon ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/orders.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/store.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/modern.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/header.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/ajax.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/css/payment.css">
</head>
<body data-base="<?= e(BASE_URL) ?>">

<div class="topbar">
  <div class="wrap">Cash on Delivery available on all orders</div>
</div>

<header class="store-header" id="storeHeader">
  <div class="wrap header-main">

    <button type="button" class="menu-btn" id="menuBtn" aria-label="Open menu" aria-expanded="false">
      <?= icon('menu') ?>
    </button>

    <a class="logo" href="<?= BASE_URL ?>/"><?= e(SITE_NAME) ?></a>

    <div class="search-wrap">
      <form class="header-search" method="get" action="<?= BASE_URL ?>/products" role="search" autocomplete="off">
        <input type="search" name="q" value="<?= e($hdrQuery) ?>" placeholder="Search for products..." aria-label="Search products" id="searchInput">
        <button type="submit" aria-label="Search"><?= icon('search') ?></button>
      </form>
      <div class="search-suggest" id="searchSuggest" hidden></div>
    </div>

    <div class="header-actions">

      <?php if (isLoggedIn()): ?>
        <a class="action" href="<?= BASE_URL ?>/wishlist" aria-label="Wishlist">
          <?= icon('heart') ?>
          <?php if ($hdrWish > 0): ?><span class="badge-count"><?= (int) $hdrWish ?></span><?php endif; ?>
          <span class="action-label">Wishlist</span>
        </a>

        <details class="user-menu">
          <summary class="action">
            <?= icon('user') ?>
            <span class="action-label"><?= e($_SESSION['user_name']) ?></span>
          </summary>

          <div class="menu-panel">
            <a href="<?= BASE_URL ?>/account">My account</a>
            <a href="<?= BASE_URL ?>/orders">My orders</a>
            <a href="<?= BASE_URL ?>/wishlist">Wishlist</a>

            <?php if (isAdmin()): ?>
              <div class="menu-sep"></div>
              <p class="menu-label">Admin</p>
              <a href="<?= BASE_URL ?>/manage/dashboard">Dashboard</a>
              <a href="<?= BASE_URL ?>/admin/products">Manage products</a>
              <a href="<?= BASE_URL ?>/manage/orders">Manage orders</a>
            <?php endif; ?>

            <div class="menu-sep"></div>
            <form method="post" action="<?= BASE_URL ?>/auth/logout">
              <?= csrfField() ?>
              <button type="submit" class="menu-logout">Logout</button>
            </form>
          </div>
        </details>
      <?php else: ?>
        <a class="action" href="<?= BASE_URL ?>/auth/login">
          <?= icon('user') ?>
          <span class="action-label">Login</span>
        </a>
        <a class="header-register" href="<?= BASE_URL ?>/auth/register">Register</a>
      <?php endif; ?>

      <a class="action cart-link" href="<?= BASE_URL ?>/cart" aria-label="Cart">
        <?= icon('bag') ?>
        <span class="badge-count" id="cartBadge" <?= $hdrCart > 0 ? '' : 'hidden' ?>><?= (int) $hdrCart ?></span>
        <span class="action-label">Cart</span>
      </a>

    </div>
  </div>

  <nav class="catbar" aria-label="Categories">
    <div class="wrap">
      <a class="<?= $hdrPath === '' ? 'active' : '' ?>" href="<?= BASE_URL ?>/">Home</a>
      <a class="<?= $hdrOnShop && !$hdrCat ? 'active' : '' ?>" href="<?= BASE_URL ?>/products">All products</a>

      <?php foreach (navCategories() as $navCategory): ?>
        <a class="<?= $hdrOnShop && $hdrCat === (int) $navCategory['id'] ? 'active' : '' ?>"
           href="<?= shopUrl(['category' => (int) $navCategory['id']]) ?>">
          <?= e($navCategory['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </nav>
</header>

<main class="wrap">

<?php if ($flash = getFlash()): ?>
  <div class="alert alert-<?= e($flash['type']) ?>">
    <p><?= e($flash['message']) ?></p>
  </div>
<?php endif; ?>
