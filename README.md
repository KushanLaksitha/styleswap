# 🌿 StyleSwap – Sustainable Fashion eCommerce

> A full-featured Laravel eCommerce platform with a unique item-swapping system, built with clean MVC architecture, Eloquent relationships, and a powerful admin panel.

---

## ✨ Features

### 👤 User Side
- Browse & filter products (category, brand, size, condition, price, type)
- Add to cart & checkout (Cash on Delivery / dummy payment)
- Swap system — offer your item in exchange for another
- Wishlist, product reviews & star ratings
- Personal dashboard (orders, products, swaps, profile)
- Upload & sell items (pending admin approval)

### 🛡️ Admin Panel (`/admin`)
- Dashboard with Chart.js revenue & order status charts
- User management (activate/deactivate, verify sellers)
- Product moderation (approve/reject/feature)
- Order management + status tracking with delivery timeline
- Swap request management (approve/reject with admin notes)
- Category management

---

## 🗂️ Project Structure

```
styleswap/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── ProductController.php
│   │   │   ├── CartController.php
│   │   │   ├── SwapController.php
│   │   │   ├── UserDashboardController.php
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── ProductController.php
│   │   │       ├── UserController.php
│   │   │       ├── OrderController.php
│   │   │       └── SwapController.php
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php
│   │   └── Kernel.php
│   └── Models/
│       ├── User.php
│       ├── Product.php
│       ├── Category.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Cart.php
│       ├── SwapRequest.php
│       ├── Review.php
│       └── Wishlist.php
├── database/
│   ├── migrations/          (5 migration files)
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php    (main layout)
│   │   └── admin.blade.php  (admin layout with sidebar)
│   ├── home/index.blade.php
│   ├── products/
│   │   ├── index.blade.php
│   │   ├── show.blade.php
│   │   ├── create.blade.php
│   │   └── partials/card.blade.php
│   ├── cart/
│   │   ├── index.blade.php
│   │   └── checkout.blade.php
│   ├── swap/
│   │   ├── index.blade.php
│   │   └── request.blade.php
│   ├── user/
│   │   ├── dashboard.blade.php
│   │   ├── orders.blade.php
│   │   ├── order-show.blade.php
│   │   ├── products.blade.php
│   │   ├── swaps.blade.php
│   │   ├── wishlist.blade.php
│   │   ├── profile.blade.php
│   │   └── partials/sidebar.blade.php
│   └── admin/
│       ├── dashboard.blade.php
│       ├── categories.blade.php
│       ├── products/index.blade.php
│       ├── users/index.blade.php
│       ├── orders/
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       └── swaps/index.blade.php
└── routes/web.php
```

---

## 🚀 Installation Guide (CodeAnywhere / Any Server)

### Step 1 – Clone & Setup

```bash
# Clone your GitHub repo (already connected to CodeAnywhere)
git clone https://github.com/YOUR_USERNAME/styleswap.git
cd styleswap

# Copy all project files into this directory
```

### Step 2 – Install Dependencies

```bash
composer install
npm install
```

### Step 3 – Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:
```env
DB_DATABASE=styleswap
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 4 – Database Setup

```bash
# Create database first (in MySQL):
# CREATE DATABASE styleswap;

php artisan migrate
php artisan db:seed
```

### Step 5 – Storage Link

```bash
php artisan storage:link
```

### Step 6 – Install Laravel Breeze (Auth)

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
php artisan migrate
npm run build
```

### Step 7 – Run

```bash
php artisan serve
# Visit: http://localhost:8000
```

---

## 🔐 Demo Accounts

| Role   | Email                    | Password   |
|--------|--------------------------|------------|
| Admin  | admin@styleswap.com      | password   |
| Seller | seller@styleswap.com     | password   |
| User   | user@styleswap.com       | password   |

---

## 🗄️ Database Schema

```
users          → id, name, email, password, role, status, avatar, phone, address, seller_verified
categories     → id, name, slug, icon, description, active
products       → id, user_id, category_id, name, slug, description, price, stock, brand, size, color,
                 condition, type, status, featured, available_for_swap, image, gallery, views
orders         → id, user_id, order_number, total, status, payment_method, payment_status,
                 shipping_name, shipping_phone, shipping_address, notes, shipped_at, delivered_at
order_items    → id, order_id, product_id, quantity, price, size
carts          → id, user_id, product_id, quantity
swap_requests  → id, requester_id, owner_id, requested_product_id, offered_product_id,
                 status, message, admin_note, approved_at
wishlists      → id, user_id, product_id
reviews        → id, user_id, product_id, rating, comment, approved
```

---

## 🏗️ Eloquent Relationships

```
User         → hasMany: products, orders, carts, wishlists, reviews, swapRequestsSent, swapRequestsReceived
Product      → belongsTo: user, category | hasMany: reviews, orderItems, wishlists
Order        → belongsTo: user | hasMany: items (OrderItem)
OrderItem    → belongsTo: order, product
SwapRequest  → belongsTo: requester(User), owner(User), requestedProduct, offeredProduct
Category     → hasMany: products
```

---

## 📱 Tech Stack

| Layer       | Technology           |
|-------------|----------------------|
| Backend     | Laravel 10           |
| Frontend    | Blade + Bootstrap 5  |
| Database    | MySQL                |
| Auth        | Laravel Breeze       |
| Charts      | Chart.js 4           |
| Icons       | Bootstrap Icons      |
| Fonts       | Playfair Display + DM Sans (Google Fonts) |

---

## 🌟 Key Design Decisions

1. **Separate Admin Layout** – `/layouts/admin.blade.php` with sidebar, completely isolated from user UI
2. **Middleware Protection** – `AdminMiddleware` blocks non-admin access to `/admin/*`
3. **Swap Approval Flow** – Swaps go through admin review before completion, preventing fraud
4. **Product Moderation** – All listings require admin approval before appearing publicly
5. **Slugs** – Products and categories use slugs for SEO-friendly URLs
6. **Image Storage** – Laravel storage with `storage:link` for public product images

---

## 🔄 Swap System Flow

```
User A uploads item (type: swap/both) → Admin approves product
User B sees item → clicks "Request Swap" → selects their item to offer
Swap Request created (status: pending)
Admin reviews both items → Approves or Rejects (with note)
If approved → both products marked unavailable
Both users notified
```

---

*Built with ❤️ for sustainable fashion*
