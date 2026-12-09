# StyleHub – Online Fashion & E-Commerce Management System

A web engineering lab project built with **Laravel**. Customers can browse fashion products, fill a shopping cart and place orders. Admins manage products and orders from a dashboard.

## Features

**Customer side**
- Browse products with search and category filter
- Shopping cart (add, change quantity, remove)
- Register, log in, checkout with a delivery address (cash on delivery)
- "My orders" page with order status

**Admin side**
- Dashboard: total products, orders, revenue, pending orders, sales by category, low-stock list, recent orders
- Product management: add, edit and delete products (name, category, price, stock, sizes, emoji icon)
- Customer orders: view all orders and update their status (pending, processing, shipped, delivered, cancelled)
- Stock is reduced automatically at checkout and restored when an order is cancelled

## Tech stack

- Laravel 11+ (PHP 8.2+), Blade templates
- SQLite by default (MySQL works by editing `.env`)
- Plain CSS with light and dark theme (`public/css/style.css`)

## Getting started

```bash
git clone https://github.com/YOUR_USERNAME/stylehub.git
cd stylehub
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open http://127.0.0.1:8000.

### Demo logins

| Role     | Email            | Password |
|----------|------------------|----------|
| Admin    | admin@shop.test  | password |
| Customer | user@shop.test   | password |

## Database

| Table         | Purpose                                   |
|---------------|-------------------------------------------|
| `users`       | Customers and admins (`is_admin` flag)    |
| `categories`  | Men, Women, Kids, Accessories             |
| `products`    | Name, price, stock, sizes, emoji, category |
| `orders`      | Customer, total, address, status          |
| `order_items` | Products, quantity and price per order    |

## Project structure

```
app/Http/Controllers/        Shop, Cart, Order, Auth
app/Http/Controllers/Admin/  Dashboard, Product, Order
app/Http/Middleware/         AdminOnly (admin-only access)
app/Models/                  Category, Product, Order, OrderItem
database/migrations/         Shop tables
database/seeders/            Demo users and products
resources/views/             Blade pages (shop, cart, orders, admin/*)
routes/web.php               All routes
```

## Author

Your Name – Web Engineering Lab
