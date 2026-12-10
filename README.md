# E-Commerce Music Album Store (Core PHP)

A core PHP & MySQL e-commerce web application for browsing and purchasing music albums, complete with user authentication, wishlist & cart management, admin dashboard, order tracking, and eSewa payment integration.

## Features

- **User Side**
  - Browse music albums with search & live search suggestions
  - User registration, login, and session management
  - Wishlist and shopping cart management
  - Checkout flow with eSewa payment gateway integration (UAT/Test)
  - Order history and transaction status tracking

- **Admin Side**
  - Admin dashboard (`nayantandukar@gmail.com`)
  - Add, update, and delete music album products with image uploads
  - Manage registered users
  - View all orders and update order statuses (`Pending`, `Processing`, `Shipped`, `Delivered`, `Cancelled`)

## Project Structure

```text
E-Commerce-Music-Album-Store/
├── README.md
└── Nayan_Tandukar_Cart/
    ├── connection.php          # Centralized MySQLi connection (supports env vars)
    ├── database.sql            # Full MySQL database & table schema
    ├── setup_db.php            # One-step PHP script to create DB & tables
    ├── index.php               # Storefront landing page
    ├── login.php               # User & admin login
    ├── register.php            # User registration
    ├── user_dashboard.php      # Customer dashboard
    ├── admin_dashboard.php     # Admin dashboard
    ├── products.php            # Admin product management
    ├── add_product.php         # Add new album
    ├── update_product.php      # Edit album
    ├── delete_product.php      # Delete album
    ├── cart.php                # Shopping cart
    ├── wishlist.php            # Wishlist
    ├── checkout.php            # Order checkout
    ├── uorders.php             # Customer order history
    ├── orders.php              # Admin order management
    ├── users.php               # Admin user management
    ├── esewa/                  # eSewa payment integration
    │   ├── process_esewa.php
    │   ├── passed.php
    │   └── failed.php
    └── uploads/                # Uploaded album cover images
```

## Requirements

- PHP 8.x (with `mysqli` extension enabled)
- MySQL 5.7+ / MariaDB 10.3+
- Apache / Nginx (XAMPP, LAMP, MAMP) or PHP's built-in development server

## Database Setup

### 1. Configure Connection (Optional)

`Nayan_Tandukar_Cart/connection.php` defaults to standard local MySQL credentials:

| Setting | Env Variable | Default |
| --- | --- | --- |
| Host | `DB_HOST` | `localhost` |
| User | `DB_USER` | `root` |
| Password | `DB_PASS` | `""` (empty) |
| Database | `DB_NAME` | `ecomm` |
| Port | `DB_PORT` | `3306` |

You can either set those environment variables or edit `Nayan_Tandukar_Cart/connection.php` directly.

### 2. Create Database & Tables

Choose either method:

**Option A — Run the PHP setup script (CLI or Browser):**

```bash
php Nayan_Tandukar_Cart/setup_db.php
```

Or open `http://localhost/Nayan_Tandukar_Cart/setup_db.php` in your browser.

**Option B — Import `database.sql` via MySQL CLI or phpMyAdmin:**

```bash
mysql -u root -p < Nayan_Tandukar_Cart/database.sql
```

### Database Tables Created

1. `users` — Registered user accounts (`id`, `name`, `email`, `password`, `created_at`)
2. `products` — Music album catalog (`product_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`)
3. `cart` — Shopping cart items (`cart_id`, `user_email`, `product_id`, `quantity`, `created_at`)
4. `wishlist` — Saved wishlist items (`wishlist_id`, `user_email`, `product_id`, `created_at`)
5. `transactions` — eSewa payment records (`id`, `reference_id`, `amount`, `status`, `user_email`, `created_at`)
6. `admin_orders` — Order headers (`order_id`, `user_email`, `total_amount`, `order_status`, `transaction_id`, `created_at`)
7. `user_orders` — Order line items (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`)

## Running Locally

Using PHP's built-in server:

```bash
cd Nayan_Tandukar_Cart
php -S localhost:8000
```

Then open [http://localhost:8000](http://localhost:8000) in your browser.
