# E-commerce Platform

**PHP Projects – rskworld.in**

Complete e-commerce platform with product catalog, shopping cart, user authentication, payment integration, and admin dashboard. Built with PHP and MySQL.

---

## Credits & Contact

- **Author:** Molla Samser (Founder - RSK World)
- **Website:** https://rskworld.in
- **Email:** help@rskworld.in | support@rskworld.in
- **Phone:** +91 93305 39277
- **Address:** Nutanhat, Mongolkote, Purba Burdwan, West Bengal, India, 713147
- **Year:** 2026

---

## Features

- **Store:** Product catalog with categories, search, sort (price/name/newest), pagination
- **Product detail:** View product, add to cart (out-of-stock handling)
- **Shopping cart:** Add/update/remove items (session + logged-in user)
- **User:** Registration, login, profile edit (name, email, phone, address, change password)
- **Orders:** Checkout (login required), order success, My Orders, order detail
- **Contact:** Contact page with RSK World details and message form
- **Admin dashboard:** Orders, products, categories, users counts and quick links
- **Admin – Categories:** Add, edit, delete categories (slug auto-generated)
- **Admin – Products:** Add, edit, delete products with image upload (JPG/PNG/GIF/WebP)
- **Admin – Orders:** List orders, view order detail, update status (pending/paid/shipped/delivered/cancelled)
- **Admin – Users:** List all users and roles
- **Inventory:** Stock decreases on order placement
- Payment mode (demo; extendable for Razorpay/Stripe)

## Run Without Database (Demo Mode)

By default the site runs **without MySQL**. In `config/config.php`:

- **`USE_DATABASE = false`** (default): No database needed. Products and categories are demo data; cart and orders are stored in session. Ideal for quick tryout or when DB is not set up.
- **`USE_DATABASE = true`**: Use MySQL. Create the database and run `database/schema.sql`, then set this to `true`.

**Demo login (when USE_DATABASE is false):**

- **Admin:** email `admin@demo.com`, password `demo123`
- **Customer:** any email, password `demo123`

## Requirements

- PHP 7.4+ (PDO MySQL only when `USE_DATABASE` is true)
- MySQL 5.7+ / MariaDB (optional; only if using database)
- Web server (Apache/Laragon)

## Installation (With Database)

1. Create the database and run `database/schema.sql` in phpMyAdmin or MySQL CLI.
2. In `config/config.php` set **`USE_DATABASE`** to **`true`**.
3. In `config/database.php` set DB_HOST, DB_NAME, DB_USER, DB_PASS (and USE_LOCAL_DB for Laragon vs remote).
4. Open the site in the browser.

## Default Admin (When Using Database)

- **Email:** admin@rskworld.in  
- **Password:** password *(change after first login)*  

## Documentation

| File | Description |
|------|-------------|
| [README.md](README.md) | This file – overview and quick start |
| [LICENSE](LICENSE) | MIT License – use, modify, distribute |
| [INSTALL.md](INSTALL.md) | Installation (with and without database) |
| [DOCS.md](DOCS.md) | Project structure and configuration |
| [CHANGELOG.md](CHANGELOG.md) | Version history |
| [CONTRIBUTING.md](CONTRIBUTING.md) | How to contribute |
| [SECURITY.md](SECURITY.md) | Security and reporting vulnerabilities |

## License

This project is licensed under the **MIT License** – see the [LICENSE](LICENSE) file.

Free for learning and development.  
**RSK World** – https://rskworld.in – 2026.
