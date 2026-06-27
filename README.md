<div align="center">

  <h1>☕ Black Coffee</h1>

  <p>
    <strong>A PHP web application for managing a café's menu and products</strong><br>
    <em>Built with vanilla PHP, PDO, and a warm custom UI — no frameworks needed</em>
  </p>

  <p>
    <img src="https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/PDO-Prepared_Statements-green" alt="PDO">
    <img src="https://img.shields.io/badge/XAMPP-Compatible-FB7A24?logo=apache&logoColor=white" alt="XAMPP">
    <img src="https://img.shields.io/badge/License-Educational-blue" alt="License">
    <img src="https://img.shields.io/badge/Made%20in-Tunisia%20🇹🇳-E70013" alt="Tunisia">
  </p>

</div>

---

## About

**Black Coffee** is a full-featured café website and admin panel built in pure PHP. It lets visitors browse a dynamic menu by category, get in touch via a contact form, and view featured specialities on the homepage — all served from a MySQL database. Admins can log in to a protected dashboard to add, edit, and delete products with optional image uploads.

---

## Features

- 🏠 **Homepage** — Animated hero section with 3 featured products pulled live from the database
- 📋 **Dynamic Menu** — Full product listing grouped by category with JS-powered filter buttons and availability badges
- 📬 **Contact Form** — Server-side validated form with field repopulation on error and success feedback
- 🔐 **Admin Authentication** — Secure session-based login with password hashing, session regeneration, and 2-hour auto-timeout
- 📦 **Product Management** — Full CRUD: add, edit, and delete products with image upload (JPG/PNG/WEBP, max 2 MB)
- 📊 **Admin Dashboard** — Stats panel (total products, available, categories) and a sortable product table
- 🌐 **REST-like API** — JSON endpoints for products and categories (`GET`, `POST`) with proper HTTP status codes
- 🛡️ **Security** — PDO prepared statements throughout, `htmlspecialchars()` output escaping, foreign-key delete protection
- 📱 **Responsive Design** — Custom CSS with Google Fonts (Playfair Display + Poppins + Dancing Script), sticky nav, and mobile breakpoints

---

## Tech Stack

| Layer | Technology |
|---|---|
| Language | PHP 8.0+ |
| Database | MySQL 8.0 via PDO |
| Frontend | HTML5, CSS3, Vanilla JS |
| Typography | Google Fonts (Playfair Display, Poppins, Dancing Script) |
| Local Server | XAMPP / Apache |
| Image Upload | PHP `move_uploaded_file()` + Pillow-free |
| Auth | PHP Sessions + `password_verify()` |

---

## Database Models

**`categories`** — `id`, `nom`, `slug`, `description`, `created_at`

**`produits`** — `id`, `categorie_id` (FK → categories), `nom`, `description`, `prix` (DT), `image`, `disponible`, `created_at`

**`admins`** — `id`, `username`, `password` (bcrypt hash), `created_at`

**`vue_menu`** — SQL view joining `produits` + `categories` for the menu page

---

## Project Structure

```
cafe_malouf_php/
├── accueil.php              # Homepage with hero and featured products
├── menu.php                 # Full menu with category filters
├── contact.php              # Contact form with validation
├── login.php                # Admin login page
├── logout.php               # Session destruction + redirect
├── config/
│   └── config.php           # PDO connection (singleton pattern)
├── includes/
│   ├── header.php           # Shared nav + auth zone (login/logout badge)
│   ├── footer.php           # Shared footer with hours and contact info
│   └── auth.php             # Session guard + 2h auto-timeout middleware
├── admin/
│   ├── index.php            # Dashboard: product list + quick stats
│   ├── add.php              # Add product form
│   └── edit.php             # Edit product form (pre-populated)
├── api/
│   ├── getProducts.php      # GET  — products (filterable by category)
│   ├── getCategories.php    # GET  — all categories with product count
│   ├── addProduct.php       # POST — create product (JSON or form-data)
│   ├── updateProduct.php    # POST — update product by ID
│   └── deleteProduct.php    # POST — delete product by ID
└── uploads/
    └── images/              # Uploaded product images (auto-named with uniqid)
```

---

## Getting Started

```bash
# 1. Clone the repository into your XAMPP htdocs folder
git clone https://github.com/your-username/black-coffee.git
cd /xampp/htdocs/cafe_malouf_php

# 2. Start Apache and MySQL in XAMPP Control Panel

# 3. Create the database
#    Open http://localhost/phpmyadmin
#    Create a database named: black_coffee
#    Import the provided SQL file (schema + seed data)

# 4. Configure the connection (defaults work out of the box with XAMPP)
#    Edit config/config.php if needed:
#    DB_HOST = localhost
#    DB_NAME = black_coffee
#    DB_USER = root
#    DB_PASS = (empty by default)

# 5. Open the site
#    http://localhost/cafe_malouf_php/accueil.php

# 6. Access the admin panel
#    http://localhost/cafe_malouf_php/login.php
#    Username: admin
#    Password: admin123
```

> ⚠️ **Change the default admin credentials before deploying to production.**

---

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/api/getProducts.php` | All available products |
| `GET` | `/api/getProducts.php?categorie_id=1` | Products filtered by category ID |
| `GET` | `/api/getProducts.php?categorie=cafes-chauds` | Products filtered by category slug |
| `GET` | `/api/getCategories.php` | All categories with product count |
| `POST` | `/api/addProduct.php` | Create a new product (JSON body) |
| `POST` | `/api/updateProduct.php` | Update a product by `id` |
| `POST` | `/api/deleteProduct.php` | Delete a product by `id` |

All endpoints return JSON with a `success` boolean and appropriate HTTP status codes (`200`, `201`, `404`, `405`, `422`, `500`).

---

## Pages & Usage

| Page | URL | Access |
|---|---|---|
| Homepage | `/accueil.php` | Public |
| Menu | `/menu.php` | Public |
| Contact | `/contact.php` | Public |
| Admin Login | `/login.php` | Public |
| Admin Dashboard | `/admin/index.php` | 🔐 Admin only |
| Add Product | `/admin/add.php` | 🔐 Admin only |
| Edit Product | `/admin/edit.php?id=N` | 🔐 Admin only |

---

## Security Notes

- All database queries use **PDO prepared statements** — no raw SQL interpolation
- All output is escaped with `htmlspecialchars()` to prevent XSS
- Passwords are stored as **bcrypt hashes** via `password_hash()` / `password_verify()`
- Sessions are **regenerated** on login (`session_regenerate_id(true)`) to prevent fixation attacks
- Admin sessions **expire automatically** after 2 hours of inactivity
- File uploads are **validated by extension and size** before being saved

---

## License

This project is for **educational purposes only**.
