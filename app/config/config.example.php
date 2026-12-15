<?php
// Is file ko copy karke config.php naam rakhein aur apni values daalein
define('APP_ROOT', dirname(__DIR__));

define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', 'http://localhost/ecommerce/public');
define('SITE_NAME', 'My Store');

define('UPLOAD_DIR', dirname(APP_ROOT) . '/public/uploads/products');
define('UPLOAD_URL', BASE_URL . '/uploads/products');

// ---- Email ----
// 'log'  = emails storage/emails folder mein HTML file ban kar save hoti hain (setup ki zaroorat nahi)
// 'smtp' = asli email bhejta hai (neeche ki values chahiye)
define('MAIL_MODE', 'log');
define('MAIL_FROM', 'noreply@example.com');
define('MAIL_FROM_NAME', SITE_NAME);

// Sirf MAIL_MODE 'smtp' ho tab. Gmail ke liye: smtp.gmail.com, 587, 'tls' aur App Password
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');   // 'tls' (587) ya 'ssl' (465)
define('SMTP_USER', '');
define('SMTP_PASS', '');
