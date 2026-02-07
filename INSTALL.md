# Installation Guide

E-commerce Platform – rskworld.in  
Author: Molla Samser (Founder - RSK World) | Year: 2026

---

## Quick Start (No Database)

1. Place the project in your web server document root (e.g. Laragon `www` or Apache `htdocs`).
2. Ensure **`config/config.php`** has **`USE_DATABASE`** set to **`false`** (default).
3. Open the site in the browser (e.g. `http://localhost/ecommerce-platform/`).
4. Use **demo login:**  
   - Admin: `admin@demo.com` / `demo123`  
   - Customer: any email / `demo123`

No database or extra setup required.

---

## Installation With Database

### 1. Requirements

- PHP 7.4+ with PDO MySQL extension
- MySQL 5.7+ or MariaDB
- Web server (Apache, Nginx, or Laragon)

### 2. Create Database

- Create a database (e.g. `ecommerce_platform`).
- Import **`database/schema.sql`** via phpMyAdmin or CLI:
  ```bash
  mysql -u root -p < database/schema.sql
  ```
- If the `products` table is missing the `is_active` column, run **`database/add_is_active_column.sql`**.

### 3. Configure

- In **`config/config.php`** set:
  ```php
  define('USE_DATABASE', true);
  ```
- In **`config/database.php`** set:
  - **Local (e.g. Laragon):** `USE_LOCAL_DB = true` and correct DB_NAME, DB_USER, DB_PASS.
  - **Remote (e.g. shared hosting):** `USE_LOCAL_DB = false` and use the host, database name, user, and password from your hosting panel.

### 4. Run

- Open the site in the browser.
- **Default admin (when using database):**  
  - Email: `admin@rskworld.in`  
  - Password: `password`  
  Change this after first login.

---

## Folder Permissions

- **`uploads/`** – must be writable by the web server (for product images in admin).

---

## License

See [LICENSE](LICENSE).  
Credits: RSK World – https://rskworld.in
