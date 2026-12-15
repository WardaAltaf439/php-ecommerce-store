# PHP E-Commerce Store

A full-stack online store built with **plain PHP (no framework)** using the **MVC pattern**, **PDO** and **MySQL**.
Customers can search and browse products, save favourites, review products and place orders.
Admins get a dashboard to manage products, categories and orders.

## Features

**Customer**
- Register and login (passwords hashed with `password_hash`)
- Home page banner slider and responsive modern layout
- Live search suggestions and add-to-cart without page reload (AJAX)
- Product search, category filter, sorting (price, name, rating) and pagination
- Product detail pages with related products
- Ratings and reviews (one review per user per product, editable)
- Wishlist (save and remove favourites)
- Session-based shopping cart with stock limits
- Checkout with Cash on Delivery or a demo card payment (test mode, built-in payment gateway simulator)
- Email notifications for order confirmation, payment and status changes (SMTP, or saved to `storage/emails` in development)
- Discount coupons (percent or fixed, minimum total, usage limit, expiry) applied in the cart
- Account page with saved address (prefilled at checkout) and password change
- Order history, order details, printable invoices and cancelling pending orders (stock and coupon use are restored)

**Admin**
- Dashboard with revenue, order counts, customers, low-stock alerts and recent orders
- Add, edit and delete products with image upload
- Sales chart (last 14 days), top selling products, orders search and CSV export
- Manage categories and discount coupons
- View all orders and update their status (pending, processing, shipped, delivered, cancelled)

## REST API (read-only JSON)

| Endpoint | Description |
|----------|-------------|
| `GET /api` | List of endpoints |
| `GET /api/products` | Products. Query: `q`, `category`, `sort` (newest, price_asc, price_desc, name, rating), `page`, `per_page` |
| `GET /api/products/{id}` | Single product |
| `GET /api/categories` | Categories with product counts |
| `GET /api/suggest?q=` | Search suggestions (used by the live search box) |

## Tech stack

- PHP 8, MySQL
- PDO with prepared statements
- Custom MVC structure: front controller, router, controllers, models, views
- HTML and CSS (no frontend framework)

## Security practices

- SQL injection protection through PDO prepared statements
- XSS protection: all output escaped
- CSRF tokens on every form
- Password hashing and session ID regeneration on login
- Image upload validation (real MIME type check, size limit, random file names)
- Card numbers are validated (Luhn) but never stored or logged; the demo gateway never charges real money
- Order totals calculated on the server from database prices
- Orders created inside a database transaction, with stock checked so it cannot go negative
- Role-based access for admin pages, and users can only view their own orders

## Project structure

```
app/
  config/       configuration
  core/         Router, Controller base class, Database, helpers
  controllers/  Auth, Account, Products, Cart, Checkout, Orders, Reviews, Wishlist, Admin, Manage
  models/       User, Product, Category, Order, Cart, Coupon, Review, Wishlist, Stats
  views/        page templates
public/         front controller (index.php), CSS, uploads
database.sql   database schema
```

## Setup

1. Install XAMPP (or any PHP 8 + MySQL setup) and put this folder in `htdocs/ecommerce`.
2. Create the database: import `database.sql` in phpMyAdmin.
3. Copy `app/config/config.example.php` to `app/config/config.php` and update the values.
4. Make sure `mod_rewrite` is enabled in Apache.
5. Open `http://localhost/ecommerce/public/`.
6. (Optional) Emails: by default they are saved as HTML files in `storage/emails`. For real emails set `MAIL_MODE` to `smtp` and fill in the SMTP values in `config.php` (for Gmail use an App Password).
7. Demo card payments: use test card `4242 4242 4242 4242` with any future expiry and any CVC.
8. Register an account, then set `role = 'admin'` for it in the `users` table to access the admin dashboard.

## Screenshots

![Home](docs/screenshots/home.png)
![Shop](docs/screenshots/shop.png)
![Product](docs/screenshots/product.png)
![Cart](docs/screenshots/cart.png)
![Checkout](docs/screenshots/checkout.png)
![Admin dashboard](docs/screenshots/dashboard.png)
## Author

Warda Altaf
