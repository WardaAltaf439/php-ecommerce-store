<?php
// Output safe karne ke liye (XSS se bachata hai)
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

// Wapas usi page par jahan se aaye the (sirf apni site ke andar)
function redirectBack(string $fallback = '/'): void
{
    $ref = str_replace(["\r", "\n"], '', $_SERVER['HTTP_REFERER'] ?? '');

    if ($ref !== '' && str_starts_with($ref, BASE_URL)) {
        header('Location: ' . $ref);
        exit;
    }

    redirect($fallback);
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return ($_SESSION['user_role'] ?? '') === 'admin';
}

// Ek dafa dikhne wala message (success / error)
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

// CSRF protection (forms ko fake requests se bachata hai)
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

function verifyCsrf(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// Cart mein kul kitni items hain (navbar ke liye)
function cartCount(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}

function money($amount): string
{
    return 'Rs. ' . number_format((float) $amount, 2);
}

// 4.3 -> ★★★★☆
function stars($rating): string
{
    if ($rating === null || $rating === '') {
        return '';
    }

    $full = max(0, min(5, (int) round((float) $rating)));

    return str_repeat('★', $full) . str_repeat('☆', 5 - $full);
}

// Shop page ka link (search, category, sort aur page yaad rakhta hai)
function shopUrl(array $params = []): string
{
    if (($params['page'] ?? 1) <= 1) {
        unset($params['page']);
    }

    if (($params['sort'] ?? '') === 'newest') {
        unset($params['sort']);
    }

    $params = array_filter($params, fn($v) => $v !== '' && $v !== null && $v !== 0);

    return BASE_URL . '/products' . ($params ? '?' . http_build_query($params) : '');
}

// Logged in user ke wishlist products ki ids (ek request mein ek hi dafa query)
function wishlistIds(): array
{
    static $ids = null;

    if ($ids === null) {
        $ids = isLoggedIn() ? (new Wishlist())->ids((int) $_SESSION['user_id']) : [];
    }

    return $ids;
}

// Header ki category bar ke liye (ek request mein ek hi dafa query)
function navCategories(): array
{
    static $categories = null;

    if ($categories === null) {
        $categories = (new Product())->categories();
    }

    return $categories;
}

// Chhote SVG icons (header ke liye)
function icon(string $name): string
{
    $paths = [
        'heart'  => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'user'   => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'bag'    => '<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
        'menu'   => '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
    ];

    return '<svg class="icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" '
         . 'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . ($paths[$name] ?? '') . '</svg>';
}

// Kya ye request JavaScript (fetch) se aayi hai?
function isAjax(): bool
{
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
}

function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}
