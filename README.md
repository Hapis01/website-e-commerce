# Beliin ID - Platform E-Commerce Indonesia

[![Laravel](https://img.shields.io/badge/Laravel-11.0-red)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)](https://www.mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.0+-blue)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

**Beliin ID** adalah platform e-commerce Indonesia yang dibangun dengan Laravel 11, menyediakan solusi lengkap untuk mengelola toko online dengan fitur admin dashboard yang powerful, manajemen produk, pesanan, pengiriman, dan pengalaman berbelanja yang intuitif untuk pelanggan.

## 🎯 Fitur Utama

### 👥 Untuk Pelanggan (User)
- **Autentikasi** - Registrasi dan login dengan validasi email
- **Browsing Produk** - Tampilan hero slider animasi, daftar produk dengan filter kategori dan pencarian
- **Detail Produk** - Informasi lengkap, harga, stok, dan ulasan dari pengguna lain
- **Keranjang Belanja** - Tambah, ubah kuantitas, dan hapus item dengan perhitungan otomatis
- **Checkout** - Pengisian alamat pengiriman & penagihan, pilihan metode pembayaran
- **Manajemen Pesanan** - Lihat riwayat pesanan, status, dan lacak pengiriman real-time
- **Wishlist** - Simpan produk favorit untuk dibeli nanti
- **Ulasan Produk** - Beri rating dan komentar pada produk yang dibeli

### 🛠️ Untuk Admin
- **Dashboard** - Statistik real-time: jumlah pesanan, revenue, produk, dan pengguna
- **Manajemen Produk** - CRUD lengkap dengan upload multiple images, SKU, kategori
- **Manajemen Kategori** - Tambah dan kelola kategori produk
- **Manajemen Pesanan** - Lihat semua pesanan, filter berdasarkan status dan pembayaran
- **Update Status Pesanan** - Ubah status pesanan menjadi: Dikemas, Sedang Diantar, Sampai Tujuan
- **Manajemen Pengiriman** - Buat nomor tracking, update status pengiriman, atur penjadwalan
- **Tracking Pesanan** - Catat update pengiriman dengan lokasi dan catatan
- **Laporan & Analytics** - Visualisasi data penjualan dan performa toko

### 💡 Fitur Tambahan
- **Multi-image Products** - Upload multiple foto untuk setiap produk dengan primary image
- **Filtering & Search** - Cari produk berdasarkan nama, kategori, dan harga
- **Cart Persistence** - Keranjang disimpan di database untuk user login dan session untuk guest
- **Tax & Shipping Calculation** - Pajak otomatis 10%, ongkir Rp10.000 + Rp2.000/item
- **Payment Methods** - Dukungan: Credit Card, Bank Transfer, E-Wallet, COD (Cash on Delivery)
- **Order Tracking** - Sistem tracking lengkap dengan update status pengiriman
- **Localization** - UI dan pesan dalam Bahasa Indonesia dengan currency Rupiah
- **Responsive Design** - Optimasi untuk desktop, tablet, dan mobile
- **Loading Animation** - Animasi loading pada klik button untuk UX yang lebih baik
- **Session Management** - Database session driver untuk keamanan maksimal

## 🛠️ Tech Stack

| Komponen | Versi | Deskripsi |
|----------|-------|-----------|
| **Backend Framework** | Laravel | 11.0+ |
| **Language** | PHP | 8.2+ |
| **Database** | MySQL | 5.7+ / MariaDB 10.3+ |
| **Template Engine** | Blade | Laravel Blade templating |
| **Frontend** | Tailwind CSS | CSS utility framework |
| **CSS CDN** | Tailwind | CDN untuk quick setup |
| **JavaScript** | Vanilla JS | Custom JS untuk interaktivitas |
| **Asset Building** | Vite | Modern asset bundler |
| **Authentication** | Laravel Auth | Session-based authentication |
| **ORM** | Eloquent | Laravel ORM |

## 📋 Persyaratan Sistem

Sebelum instalasi, pastikan sistem Anda memiliki:

- **PHP** 8.2 atau lebih tinggi
- **Composer** - Package manager PHP
- **MySQL/MariaDB** 5.7 atau lebih tinggi
- **Node.js & npm** - Untuk asset management (opsional jika pakai CDN)
- **Git** - Untuk clone repository
- **Web Server** - Apache, Nginx, atau built-in PHP server

## 🚀 Panduan Instalasi Step-by-Step

### 1️⃣ Clone Repository
```bash
git clone https://github.com/yourusername/beliin-id.git
cd beliin-id
```

### 2️⃣ Install PHP Dependencies
```bash
composer install
```

### 3️⃣ Setup Environment File
```bash
cp .env.example .env
php artisan key:generate
```

### 4️⃣ Konfigurasi Database
Edit file `.env` dan sesuaikan dengan database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beliin_id
DB_USERNAME=root
DB_PASSWORD=
```

Jika menggunakan XAMPP, default:
- **Host**: `127.0.0.1`
- **Username**: `root`
- **Password**: (kosong)

### 5️⃣ Jalankan Migrations & Seeding
```bash
php artisan migrate
php artisan db:seed
```

Perintah ini akan:
- Membuat semua tabel database
- Seed data awal (admin user, kategori, produk sample)
- Setup sessions table untuk database driver

### 6️⃣ (Opsional) Install & Build Assets
Jika tidak menggunakan Tailwind CDN:
```bash
npm install
npm run build
```

### 7️⃣ Jalankan Development Server
```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://127.0.0.1:8000**

Atau jika menggunakan XAMPP:
- Tempatkan folder di `C:\xampp\htdocs\beliin-id`
- Akses via **http://localhost/beliin-id/public**

### 8️⃣ Login Default
Setelah seeding, gunakan akun berikut:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`
- Role: `admin`

**User Account:**
- Email: `user@example.com`
- Password: `password`
- Role: `user`

## 📁 Struktur Folder & Arsitektur

```
beliin-id/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ProductController.php          # Browse & detail produk
│   │   │   ├── CartController.php             # Manajemen keranjang
│   │   │   ├── CheckoutController.php         # Proses checkout
│   │   │   ├── OrderController.php            # Order user
│   │   │   ├── WishlistController.php         # Wishlist management
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php        # Login & authentication
│   │   │   │   └── RegisterController.php     # Registrasi user
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php    # Admin dashboard
│   │   │       ├── ProductController.php      # Admin produk CRUD
│   │   │       ├── CategoryController.php     # Kategori management
│   │   │       ├── OrderController.php        # Admin order management
│   │   │       └── ShipmentController.php     # Pengiriman & tracking
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php            # Check if user is admin
│   │       └── Authenticate.php               # Auth middleware
│   ├── Models/
│   │   ├── User.php                           # User model
│   │   ├── Product.php                        # Produk model dengan scopes
│   │   ├── Category.php                       # Kategori produk
│   │   ├── ProductImage.php                   # Multiple images per produk
│   │   ├── ProductReview.php                  # User reviews
│   │   ├── Cart.php                           # Shopping cart
│   │   ├── CartItem.php                       # Item dalam cart
│   │   ├── Order.php                          # Pesanan
│   │   ├── OrderItem.php                      # Item dalam pesanan
│   │   ├── Shipment.php                       # Pengiriman
│   │   ├── ShipmentTrack.php                  # Tracking updates
│   │   ├── Coupon.php                         # Coupon (schema ready)
│   │   ├── OrderCoupon.php                    # Coupon applied to order
│   │   └── Wishlist.php                       # Wishlist
│   └── Providers/
│       └── AppServiceProvider.php             # Service configuration
├── config/
│   ├── auth.php                               # Auth configuration
│   ├── database.php                           # Database config
│   ├── mail.php                               # Mail config
│   └── session.php                            # Session config
├── database/
│   ├── migrations/                            # Database migrations
│   │   ├── *_create_users_table.php
│   │   ├── *_create_categories_table.php
│   │   ├── *_create_products_table.php
│   │   ├── *_create_product_images_table.php
│   │   ├── *_create_product_reviews_table.php
│   │   ├── *_create_carts_table.php
│   │   ├── *_create_cart_items_table.php
│   │   ├── *_create_orders_table.php
│   │   ├── *_create_order_items_table.php
│   │   ├── *_create_shipments_table.php
│   │   ├── *_create_shipment_tracks_table.php
│   │   ├── *_create_wishlists_table.php
│   │   ├── *_create_coupons_table.php
│   │   ├── *_create_order_coupons_table.php
│   │   └── *_create_sessions_table.php
│   └── seeders/
│       └── DatabaseSeeder.php                 # Seeder dengan data awal
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php                 # Master layout dengan navbar
│   │   ├── auth/
│   │   │   ├── login.blade.php               # Login page
│   │   │   └── register.blade.php            # Register page
│   │   ├── products/
│   │   │   ├── index.blade.php               # Products list dengan slider
│   │   │   └── show.blade.php                # Product detail
│   │   ├── cart/
│   │   │   └── index.blade.php               # Cart page
│   │   ├── checkout/
│   │   │   └── show.blade.php                # Checkout form
│   │   ├── orders/
│   │   │   ├── index.blade.php               # Order history
│   │   │   ├── show.blade.php                # Order detail
│   │   │   └── track.blade.php               # Shipment tracking
│   │   ├── wishlist/
│   │   │   └── index.blade.php               # Wishlist products
│   │   └── admin/
│   │       ├── dashboard/
│   │       │   └── index.blade.php           # Admin dashboard
│   │       ├── products/
│   │       │   ├── index.blade.php
│   │       │   ├── create.blade.php
│   │       │   └── edit.blade.php
│   │       ├── categories/
│   │       │   └── index.blade.php
│   │       └── orders/
│   │           ├── index.blade.php
│   │           └── show.blade.php
│   ├── css/
│   │   └── app.css                           # Custom styles
│   └── js/
│       ├── app.js                            # Loading animation script
│       └── bootstrap.js                      # Bootstrap script
├── routes/
│   ├── web.php                                # Web routes
│   └── auth.php                               # Auth routes
├── public/
│   ├── img/
│   │   ├── logo.png                          # Brand logo (transparent)
│   │   └── product/                          # Product images
│   └── index.php                             # Entry point
├── .env.example                               # Environment template
├── composer.json                              # PHP dependencies
├── package.json                               # Node.js dependencies
├── vite.config.js                            # Vite configuration
└── README.md                                  # Dokumentasi ini
```

## 🔐 Sistem Autentikasi & Otorisasi

### Flow Autentikasi
```
Guest → Login/Register → User/Admin ← Auth Middleware
```

### Guards & Providers
- **Guard**: `web` (default) - Untuk user biasa dan admin
- **Model**: `App\Models\User` dengan kolom `role` ('user' atau 'admin')
- **Provider**: `users` - Eloquent user provider

### Middleware Protection

**Checkout Route** (Auth required):
```php
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show']);
    Route::post('/checkout/process', [CheckoutController::class, 'process']);
});
```

**Admin Routes** (Auth + Admin required):
```php
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    // ... admin routes
});
```

Jika guest mencoba akses checkout, akan diminta login dengan notifikasi "Silakan login terlebih dahulu untuk melanjutkan."

### Role Checking
Di User model:
```php
public function isAdmin(): bool
{
    return $this->role === 'admin';
}
```

## 📊 Database Schema & Relasi

### Entity Relationship Diagram

```
Users (1) ─── (N) Products
           └─── (N) Orders
           └─── (N) Carts
           └─── (N) Wishlists
           └─── (N) ProductReviews

Products (1) ─── (N) ProductImages
          └─── (N) ProductReviews
          └─── (N) OrderItems
          └─── (N) CartItems

Categories (1) ─── (N) Products

Orders (1) ─── (N) OrderItems
       └─── (1) Shipment ─── (N) ShipmentTracks
       └─── (N) OrderCoupons ─── Coupons

Carts (1) ─── (N) CartItems
Wishlists (1) ─── (N) Products
```

### Tabel Penting & Kolom Utama

#### `users`
```sql
id              INTEGER PRIMARY KEY AUTO_INCREMENT
name            VARCHAR(255) NOT NULL
email           VARCHAR(255) UNIQUE NOT NULL
password        VARCHAR(255) NOT NULL
role            ENUM('user', 'admin') DEFAULT 'user'
email_verified_at TIMESTAMP NULL
remember_token  VARCHAR(100) NULL
created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

#### `products`
```sql
id              INTEGER PRIMARY KEY AUTO_INCREMENT
slug            VARCHAR(255) UNIQUE NOT NULL
name            VARCHAR(255) NOT NULL
description     LONGTEXT
short_description VARCHAR(500)
price           DECIMAL(10,2) NOT NULL           -- Rupiah
compare_price   DECIMAL(10,2)
cost            DECIMAL(10,2)
sku             VARCHAR(100) UNIQUE
barcode         VARCHAR(100)
quantity        INTEGER DEFAULT 0
track_quantity  BOOLEAN DEFAULT TRUE
is_visible      BOOLEAN DEFAULT TRUE
is_featured     BOOLEAN DEFAULT FALSE
published_at    TIMESTAMP
category_id     INTEGER FOREIGN KEY → categories.id
user_id         INTEGER FOREIGN KEY → users.id  -- Admin yang buat
brand           VARCHAR(255)
model           VARCHAR(255)
weight          DECIMAL(8,2)
dimensions      VARCHAR(255)
created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

#### `categories`
```sql
id              INTEGER PRIMARY KEY AUTO_INCREMENT
name            VARCHAR(255) NOT NULL
slug            VARCHAR(255) UNIQUE NOT NULL
created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

#### `orders`
```sql
id              INTEGER PRIMARY KEY AUTO_INCREMENT
order_number    VARCHAR(50) UNIQUE NOT NULL      -- Nomor pesanan
user_id         INTEGER FOREIGN KEY → users.id
status          ENUM('pending','confirmed','processing','shipped','delivered','cancelled','refunded')
payment_method  VARCHAR(50)
payment_status  ENUM('pending','paid','failed','refunded')
total_amount    DECIMAL(12,2) NOT NULL
shipping_cost   DECIMAL(10,2)
tax_amount      DECIMAL(10,2)                    -- 10% dari total
discount_amount DECIMAL(10,2) DEFAULT 0
final_amount    DECIMAL(12,2) NOT NULL
billing_address JSON                             -- Format JSON
shipping_address JSON
customer_note   TEXT
admin_note      TEXT
created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

#### `shipments`
```sql
id              INTEGER PRIMARY KEY AUTO_INCREMENT
order_id        INTEGER FOREIGN KEY → orders.id
tracking_number VARCHAR(100) UNIQUE
carrier         VARCHAR(100)
service         VARCHAR(100)
estimated_delivery DATE
status          ENUM('pending','in_transit','delivered','failed')
shipping_cost   DECIMAL(10,2)
created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

#### `shipment_tracks`
```sql
id              INTEGER PRIMARY KEY AUTO_INCREMENT
shipment_id     INTEGER FOREIGN KEY → shipments.id
status_update   TEXT NOT NULL
location        VARCHAR(255)
note            TEXT
track_date      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
```

Semua kolom harga menggunakan **DECIMAL(10,2)** untuk presisi rupiah. Format currency di view menggunakan `number_format($price, 0, ',', '.')`.

## 🛣️ Routes & Endpoints Lengkap

### Public Routes (Tidak perlu login)
```
GET  /                              Home / Products listing
GET  /products                      Products index dengan filter
GET  /products/{slug}               Detail produk
GET  /login                         Login form
POST /login                         Process login
GET  /register                      Register form
POST /register                      Process register
POST /logout                        Logout
GET  /cart                          Shopping cart
POST /cart/add/{product}            Add to cart
PUT  /cart/update/{cartItem}        Update cart item qty
DELETE /cart/remove/{cartItem}      Remove from cart
POST /cart/clear                    Clear cart
```

### Protected Routes (Memerlukan Login)
```
GET  /checkout                      Checkout form
POST /checkout/process              Process order
GET  /orders                        Order history
GET  /orders/{order}                Order detail
GET  /orders/{order}/track          Shipment tracking
GET  /wishlist                      Wishlist products
POST /wishlist/add/{product}        Add to wishlist
DELETE /wishlist/remove/{wishlist}  Remove from wishlist
POST /products/{product}/review     Add product review
```

### Admin Routes (Auth + Admin Role Required)
```
GET  /admin/dashboard                          Dashboard
GET  /admin/products                           Products list
GET  /admin/products/create                    Create product form
POST /admin/products                           Store product
GET  /admin/products/{product}/edit            Edit product form
PUT  /admin/products/{product}                 Update product
DELETE /admin/products/{product}               Delete product
POST /admin/products/{product}/images/{image}/primary  Set primary image
DELETE /admin/products/{product}/images/{image}       Delete image
GET  /admin/categories                         Categories list
POST /admin/categories                         Store category
PUT  /admin/categories/{category}              Update category
DELETE /admin/categories/{category}            Delete category
GET  /admin/orders                             Orders list
GET  /admin/orders/{order}                     Order detail
PUT  /admin/orders/{order}/status              Update order status
PUT  /admin/orders/{order}/payment-status      Update payment status
POST /admin/orders/{order}/shipment            Create/update shipment
POST /admin/shipments/{shipment}/track         Add tracking update
```

## 🔄 Business Logic & Flow

### 1️⃣ Product Browsing Flow
```
1. User buka homepage / /products
2. ProductController@index fetch products dengan filter kategori/search
3. Display hero slider + featured products + all products
4. User klik product detail → ProductController@show
5. Tampilkan detail, reviews, related products
```

### 2️⃣ Shopping Cart Flow
```
1. User klik "Tambah ke Keranjang"
2. CartController@add cek apakah user/guest
   - Jika login: simpan ke carts + cart_items table dengan user_id
   - Jika guest: simpan ke sessions table dengan session_id
3. Update cart quantity / remove item
4. Cart persisted di database
```

### 3️⃣ Checkout & Order Flow
```
1. User klik "Lanjut ke Checkout"
2. CheckoutController@show validasi:
   - Jika guest → redirect login dengan notifikasi
   - Jika user → tampilkan form checkout
3. User isi alamat pengiriman & bilangan + pilih metode pembayaran
4. Klik "Buat Pesanan" → CheckoutController@process:
   a. Validasi form input
   b. Database transaction begin
   c. Hitung: subtotal, tax (10%), shipping (Rp10k + Rp2k/item)
   d. Create Order record
   e. Create OrderItems dari CartItems
   f. Decrement product quantity jika track_quantity = true
   g. Create Shipment dengan tracking number otomatis
   h. Clear cart
   i. Database transaction commit
   j. Return back dengan flash success message
5. User tetap di checkout page dengan notifikasi "Pesanan berhasil dibuat!"
```

### 4️⃣ Order Management Flow (Admin)
```
1. Admin buka /admin/dashboard → lihat statistik
2. Admin buka /admin/orders → list semua orders
3. Klik order → AdminOrderController@show:
   a. Tampilkan order details + items
   b. Form dropdown untuk ubah status (Dikemas/Sedang Diantar/Sampai Tujuan)
   c. Form shipment untuk buat/update pengiriman
   d. Form tracking untuk tambah update pengiriman
4. Admin update status → Order status berubah
5. Admin buat shipment → Generate tracking number otomatis
6. Admin add tracking → ShipmentTrack record ditambah
7. User bisa lihat update tracking di /orders/{order}/track
```

### 5️⃣ Wishlist Flow
```
1. User klik "Wishlist" di product detail
2. WishlistController@add simpan ke wishlists table
3. User buka /wishlist → lihat semua wishlist items
4. User bisa remove dari wishlist
```

## 💰 Pricing & Currency

- **Currency**: Indonesian Rupiah (Rp)
- **Price Range**: Rp 50.000 - Rp 100.000 (sample products)
- **Calculation Decimal**: `DECIMAL(10,2)` di database
- **Display Format**: `number_format($price, 0, ',', '.')` → Rp 50.000

### Order Amount Calculation
```php
$subtotal = sum of (product_price × quantity)
$tax = (int) round($subtotal × 0.10)  // 10% tax
$shipping = 10000 + (2000 × total_items)  // Base Rp10k + Rp2k per item
$final = $subtotal + $tax + $shipping - $discount
```

## 🎨 UI/UX Features

### Frontend Stack
- **CSS Framework**: Tailwind CSS (via CDN)
- **Navbar**: Gradient indigo-purple, responsive
- **Logo**: Transparent PNG dari `public/img/logo.png`, ukuran h-12
- **Colors**: Indigo-600 untuk primary, green-600 untuk success, red-600 untuk danger
- **Typography**: Figtree font via CDN, sizes: sm, base, lg, xl, 2xl, 3xl

### Animasi & Interaksi
1. **Hero Slider**
   - Auto-advance setiap 4 detik
   - Prev/Next buttons
   - Smooth transition CSS
   - Menggunakan product images dari `public/img/product/`

2. **Button Loading Animation**
   - `data-loading="true"` trigger spinner
   - Text berubah ke "Loading..."
   - Button disabled saat loading
   - Applied pada: Checkout, Add to Cart, Filter, Login/Register

3. **Smooth Hover Effects**
   - Product cards: shadow transition
   - Buttons: opacity hover
   - Links: underline animation

4. **Responsive Design**
   - Mobile-first approach
   - Grid breakpoints: sm, md, lg
   - Navbar collapse pada mobile

### Localization
- **Language**: Indonesian (Bahasa Indonesia)
- **Button Labels**: 
  - "Lihat Detail" (View Details)
  - "Tambah ke Keranjang" (Add to Cart)
  - "Lanjut ke Checkout" (Proceed to Checkout)
  - "Buat Pesanan" (Place Order)
- **Status Labels**:
  - "Dikemas" (Processing)
  - "Sedang Diantar" (Shipped)
  - "Sampai Tujuan" (Delivered)
- **Messages**: Semua notifikasi dalam Bahasa Indonesia

## 🚀 Performance & Best Practices

### Database Optimization
- Eager loading: `with(['product', 'user'])` di queries
- Pagination: 20 items per page untuk orders & products
- Indexes: Primary keys + foreign keys diindex otomatis

### Security
- **CSRF Protection**: `@csrf` di semua form
- **SQL Injection**: Eloquent query builder & parameter binding
- **Authentication**: Session-based dengan database driver
- **Authorization**: Middleware checks (`auth`, `admin`)
- **Input Validation**: Server-side validation di semua controllers
- **Password Hashing**: bcrypt via `Hash::make()`

### Code Organization
- **Controllers**: Separation of concerns (User vs Admin)
- **Models**: Scopes & mutators untuk business logic
- **Views**: Master layout inheritance, partials untuk reusability
- **Routes**: Grouped by middleware & prefix untuk clarity
- **Migrations**: One migration per table, timestamp friendly

## 📖 Fitur Advanced

### Seeding & Testing Data
Run `php artisan db:seed` untuk auto-populate:
- 1 admin user: `admin@example.com`
- 1 regular user: `user@example.com`
- 1 "Umum" category
- ~7 sample products dengan images dari `public/img/product/`

### Product Features
- Multiple images per product (primary + thumbnails)
- Product reviews dengan rating (1-5 stars)
- Featured products filtering
- Search by name + category filter
- Discount percentage auto-calculated
- Stock tracking dengan quantity decrement

### Order Features
- Unique order number generation: `ORD{DATE}{RANDOM}`
- Payment methods: Credit Card, Bank Transfer, E-Wallet, COD
- Address storage in JSON format (billing + shipping)
- Order status workflow: pending → confirmed → processing → shipped → delivered
- Payment status tracking: pending → paid/failed → refunded

### Shipment Tracking
- Auto-generated tracking number
- Multiple tracking updates per shipment
- Location + notes per update
- Customer can view tracking history

## 🔧 Troubleshooting & FAQ

### Q: Checkout tidak membuka dan redirect ke login?
**A**: Jika belum login, sistem akan redirect ke login page dengan pesan "Silakan login terlebih dahulu untuk melanjutkan."

### Q: Gambar produk tidak muncul?
**A**: Pastikan gambar ada di `public/img/product/` dan seeder sudah dijalankan. Views menggunakan `asset()` untuk URL lokal.

### Q: Port 8000 sudah terpakai?
**A**: Gunakan port lain:
```bash
php artisan serve --host=127.0.0.1 --port=8080
```

### Q: Database belum terupdate?
**A**: Jalankan migrations:
```bash
php artisan migrate
```

### Q: Lupa password admin?
**A**: Reset via Tinker:
```bash
php artisan tinker
$user = User::where('email', 'admin@example.com')->first();
$user->password = Hash::make('newpassword');
$user->save();
```

## 📚 Dokumentasi Tambahan

- [INSTALLATION.md](INSTALLATION.md) - Step-by-step instalasi lengkap
- [ARCHITECTURE.md](ARCHITECTURE.md) - Deep dive arsitektur sistem
- [API.md](API.md) - API endpoints reference
- [DEPLOYMENT.md](DEPLOYMENT.md) - Production deployment guide

## 🤝 Kontribusi

Kami menerima kontribusi dari siapa saja! Silakan:

1. Fork repository
2. Buat branch feature (`git checkout -b feature/NamaFitur`)
3. Commit changes (`git commit -m 'Add NamaFitur'`)
4. Push ke branch (`git push origin feature/NamaFitur`)
5. Buat Pull Request

## 📝 Lisensi

Proyek ini dilisensikan di bawah **MIT License** - lihat [LICENSE](LICENSE) untuk detail lengkap.

## 👤 Author & Support

**Beliin ID Development Team**
- 📧 Email: support@beliin.id
- 🐛 Issues: GitHub Issues
- 💬 Discussions: GitHub Discussions

---

## Changelog

### Version 1.0.0 - November 2025
- ✅ Initial release dengan fitur lengkap
- ✅ Admin dashboard & product CRUD
- ✅ User auth & shopping cart
- ✅ Order management & tracking
- ✅ Wishlist & product reviews
- ✅ Localization (Indonesian)
- ✅ Hero slider & animations
- ✅ Responsive design

---

**Last Updated**: November 30, 2025  
**Status**: Production Ready  
**Version**: 1.0.0

Terima kasih telah menggunakan **Beliin ID**! 🎉
