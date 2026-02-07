# Documentation

E-commerce Platform – rskworld.in  
Author: Molla Samser (Founder - RSK World) | Year: 2026

---

## Project Structure

```
ecommerce-platform/
├── admin/              # Admin panel (login, dashboard, orders, products, categories, users)
├── assets/
│   ├── css/style.css   # Main styles
│   └── js/main.js      # Toast, back-to-top, add-to-cart
├── config/
│   ├── config.php      # SITE_NAME, USE_DATABASE, RSK World constants
│   └── database.php    # DB connection (skipped when USE_DATABASE = false)
├── database/
│   ├── schema.sql      # Tables and sample data
│   └── add_is_active_column.sql  # Optional migration
├── includes/
│   ├── auth.php        # Session start
│   ├── functions.php   # Helpers, getProducts, getCategories, wishlist, breadcrumb, etc.
│   ├── cart-handler.php# Add/update/remove cart (DB or session)
│   ├── demo-data.php   # Demo categories & products (when no DB)
│   ├── header.php      # Navbar, wishlist/cart counts
│   ├── footer.php      # Footer, back-to-top, toast container
│   └── product-card.php# Reusable product card partial
├── uploads/            # Product images (writable)
├── index.php           # Home (hero, categories, featured products)
├── products.php        # Catalog (search, sort, pagination)
├── product-detail.php  # Single product, related, recently viewed
├── cart.php            # Cart page
├── checkout.php        # Checkout (login required)
├── order-success.php   # Thank-you page
├── login.php           # Customer login
├── register.php        # Registration
├── logout.php
├── profile.php         # Edit profile, change password
├── my-orders.php       # Order history
├── order-detail.php    # Single order (customer)
├── wishlist.php        # Wishlist page and toggle
├── contact.php         # Contact form and RSK World info
├── README.md
├── LICENSE
├── CHANGELOG.md
├── CONTRIBUTING.md
├── INSTALL.md
├── SECURITY.md
└── DOCS.md             # This file
```

---

## Configuration

| File | Key | Description |
|------|-----|-------------|
| `config/config.php` | `USE_DATABASE` | `false` = demo/session only, `true` = MySQL |
| `config/config.php` | `SITE_NAME`, `CURRENCY` | Site title and currency symbol |
| `config/config.php` | `RSK_*` | Your credits (author, website, email, etc.) |
| `config/database.php` | `USE_LOCAL_DB` | `true` = local (e.g. Laragon), `false` = remote DB |
| `config/database.php` | `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` | MySQL credentials when USE_DATABASE is true |

---

## Features Overview

- **Storefront:** Categories, product list with search/sort/pagination, product detail, cart, wishlist, checkout, order success.
- **User:** Register, login, profile, my orders, order detail.
- **Admin:** Dashboard, orders (with status update), products (CRUD + image), categories (CRUD), users list.
- **Demo mode:** No database; products/cart/orders/wishlist in session; demo login (admin@demo.com / demo123).

---

## License & Credits

- **License:** [MIT](LICENSE)  
- **Author:** Molla Samser (Founder - RSK World)  
- **Website:** https://rskworld.in  
- **Email:** help@rskworld.in | support@rskworld.in  
