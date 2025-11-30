# System Architecture Analysis - Beliin ID

## 📋 Ringkasan Eksekutif

**Beliin ID** adalah platform e-commerce Indonesia berbasis Laravel 11 yang menyediakan solusi end-to-end untuk menjalankan toko online. Sistem ini dirancang dengan arsitektur yang clean, scalable, dan mudah dimaintain dengan pemisahan concerns antara user-facing features dan admin management.

---

## 🏗️ Arsitektur Sistem

### 1. **Layering Architecture**

```
┌─────────────────────────────────────────────┐
│          Presentation Layer                 │
│  (Blade Templates, HTML, CSS, JavaScript)   │
├─────────────────────────────────────────────┤
│          Application Layer                  │
│  (Controllers, Routes, Middleware)          │
├─────────────────────────────────────────────┤
│          Business Logic Layer                │
│  (Models, Scopes, Mutators, Validations)    │
├─────────────────────────────────────────────┤
│          Data Access Layer                  │
│  (Eloquent ORM, Database Queries)           │
├─────────────────────────────────────────────┤
│          Database Layer                     │
│  (MySQL Tables, Migrations)                 │
└─────────────────────────────────────────────┘
```

### 2. **MVC Pattern**

Sistem mengikuti **Model-View-Controller** pattern:

#### **Models** (`app/Models/`)
- Represent business entities
- Contain relationships & scopes
- Handle data validation & casting
- Examples: User, Product, Order, Shipment

#### **Views** (`resources/views/`)
- Blade template rendering
- User-facing interface
- Admin dashboard interface
- Responsive design dengan Tailwind CSS

#### **Controllers** (`app/Http/Controllers/`)
- Handle HTTP requests
- Orchestrate business logic
- Return views or redirects
- Two main groups: User & Admin

---

## 🔄 Data Flow & Request Lifecycle

### Flow Diagram: User Browsing Product

```
1. User Request
   ↓
2. Route Matching (routes/web.php)
   GET /products/{slug} → ProductController@show
   ↓
3. Controller Logic
   ProductController@show()
   ├── Load Product with relations
   ├── Load Related Products
   ├── Load Reviews
   └── Pass to view
   ↓
4. Model Queries (Eloquent)
   Product::with(['images', 'reviews', 'category'])
   ├── Eager load ProductImages
   ├── Eager load ProductReviews
   └── Eager load Category
   ↓
5. Database
   SELECT * FROM products WHERE slug = 'product-name'
   SELECT * FROM product_images WHERE product_id = 1
   SELECT * FROM product_reviews WHERE product_id = 1
   ↓
6. View Rendering
   products/show.blade.php
   ├── Display product details
   ├── Show images slider
   ├── Display reviews
   ├── Show related products
   └── Add to cart form
   ↓
7. Response
   HTML sent to client
```

### Flow Diagram: Order Checkout

```
1. User clicks "Lanjut ke Checkout"
   ↓
2. Middleware Check
   Route /checkout requires 'auth'
   ├── If authenticated → proceed
   └── If guest → redirect /login with message
   ↓
3. CheckoutController@show
   ├── Get cart from database
   ├── Get cart items with products
   ├── Validate cart not empty
   └── Render checkout form
   ↓
4. User fills checkout form
   ├── Billing info
   ├── Shipping info
   ├── Payment method selection
   └── Optional notes
   ↓
5. User clicks "Buat Pesanan"
   POST /checkout/process
   ↓
6. CheckoutController@process
   ├── Validate all form inputs
   └── Start database transaction
      ├── Calculate totals
      │  ├── Subtotal = sum(qty × price)
      │  ├── Tax = subtotal × 10%
      │  ├── Shipping = 10000 + (2000 × qty)
      │  └── Final = subtotal + tax + shipping
      ├── Create Order record
      ├── Create OrderItems (duplicate CartItems)
      ├── Decrement product quantities
      ├── Create Shipment with auto tracking number
      ├── Delete CartItems
      └── Commit transaction
   ↓
7. Return Response
   ├── Flash success message
   ├── Stay on checkout page (back())
   └── Display notification: "Pesanan berhasil dibuat!"
```

---

## 📊 Database Relationships

### Entity Relationship Diagram

```
┌──────────┐
│  Users   │ (users table)
│  (id)    │
└────┬─────┘
     │ (1:N)
     ├─→ Products (user_id = seller/admin)
     ├─→ Orders (user_id = buyer)
     ├─→ Carts (user_id)
     ├─→ Wishlists (user_id)
     └─→ ProductReviews (user_id)

┌────────────┐
│ Categories │ (categories table)
│   (id)     │
└─────┬──────┘
      │ (1:N)
      └─→ Products (category_id)

┌──────────────┐
│  Products    │ (products table)
│   (id)       │
└────┬─────┬──┴────┬──────────────┐
     │     │       │              │
  (1:N) (1:N) (1:N)              │
     │     │       │              │
     ├─→ ProductImages     ├─→ OrderItems
     ├─→ ProductReviews    ├─→ CartItems
     └─→ Wishlists         └─→ (referenced)

┌──────────┐
│  Orders  │ (orders table)
│  (id)    │
└────┬──┬──┴────────┬─────────────┐
     │  │          │             │
  (1:N)(1:1)     (1:N)         (1:N)
     │  │          │             │
     ├─ OrderItems OrderCoupons Shipment
     │             │             │
     └─ Coupons ───┘          (1:N)
                                │
                        ShipmentTracks

┌──────────────┐
│    Carts     │ (carts table)
│    (id)      │
└────┬─────────┘
     │ (1:N)
     └─→ CartItems (with Product relation)
```

### Relasi Detail

| Model | Relasi | Ke Model | Type |
|-------|--------|----------|------|
| User | hasMany | Product | 1:N |
| User | hasMany | Order | 1:N |
| User | hasMany | Cart | 1:N |
| User | hasMany | ProductReview | 1:N |
| Product | belongsTo | Category | N:1 |
| Product | belongsTo | User | N:1 |
| Product | hasMany | ProductImage | 1:N |
| Product | hasMany | ProductReview | 1:N |
| Product | hasMany | CartItem | 1:N |
| Product | hasMany | OrderItem | 1:N |
| Product | hasMany | Wishlist | 1:N |
| Order | belongsTo | User | N:1 |
| Order | hasMany | OrderItem | 1:N |
| Order | hasOne | Shipment | 1:1 |
| Order | hasMany | OrderCoupon | 1:N |
| Shipment | hasMany | ShipmentTrack | 1:N |
| Cart | hasMany | CartItem | 1:N |
| Category | hasMany | Product | 1:N |

---

## 🎯 Key Features Implementation

### 1. **Product Catalog**

**Components:**
- Product model dengan scopes (`visible`, `featured`, `search`)
- ProductImage model untuk multiple images
- ProductReview model untuk user ratings
- Category model untuk organisasi

**Flow:**
```
Admin creates product
   ↓
Admin uploads multiple images
   ↓
System marks one as primary image
   ↓
Product available in catalog
   ↓
Users browse & filter by category/search
   ↓
Users view product details & reviews
```

### 2. **Shopping Cart**

**Storage Strategy:**
```
If user is authenticated:
├── Save to carts table
├── Persist across sessions
├── User_id identifies the cart
└── Survives logout & login

If user is guest:
├── Save to carts + sessions table
├── Session_id identifies the cart
├── Lost when session expires (or cleared)
└── Note: In production, use cookies or localStorage
```

**Model Relations:**
```
Cart (1) ─── (N) CartItems
        ↓
    Product data loaded via CartItem relation
```

### 3. **Checkout & Order Processing**

**Validation Chain:**
```
1. Middleware: Check if authenticated
2. Form validation: Name, email, address fields
3. Business logic: Verify cart not empty
4. Database transaction: All or nothing
5. Calculation: Auto-computed tax & shipping
6. Stock management: Decrement product quantity
```

**Transaction Handling:**
```php
DB::beginTransaction();
try {
    // 1. Create order
    // 2. Create order items
    // 3. Update product stock
    // 4. Create shipment
    // 5. Clear cart
    DB::commit();
    return success;
} catch (\Exception $e) {
    DB::rollBack();
    return error;
}
```

### 4. **Order Management (Admin)**

**Status Workflow:**
```
┌─────────┐
│ Pending │ (Initial state when order placed)
└────┬────┘
     │
     ▼
┌──────────┐
│ Confirmed│ (Admin verifies order)
└────┬─────┘
     │
     ▼
┌──────────────┐
│ Processing/  │ (Admin prepares shipment)
│ Dikemas      │
└────┬─────────┘
     │
     ▼
┌──────────────┐
│ Shipped/     │ (In transit)
│ Sedang Diantar│
└────┬─────────┘
     │
     ▼
┌──────────────┐
│ Delivered/   │ (Successfully delivered)
│ Sampai Tujuan│
└──────────────┘

Alternative paths:
├─ Cancelled (if cancelled)
└─ Refunded (if returned)
```

**Admin Actions:**
```
1. View all orders with filters
2. Update order status (dropdown)
3. Create shipment & tracking number
4. Add tracking updates (location, notes)
5. Update payment status
6. View customer & item details
```

### 5. **Authentication & Authorization**

**Login Flow:**
```
User enters email & password
     ↓
LoginController@login validates credentials
     ↓
Check if user exists & password matches
     ├── Success: Create session & set auth guard
     ├── Redirect based on role:
     │   ├── If admin → redirect /admin/dashboard
     │   └── If user → redirect /home (or intended URL)
     └── Failed: Return with error message

Guest accessing protected route
     ↓
Middleware redirects to /login
     ↓
Flash message: "Silakan login terlebih dahulu..."
```

**Role-based Access Control:**
```
User.role = 'user'
├── Can browse products
├── Can add to cart & wishlist
├── Can checkout & place orders
├── Can view own orders
└── Can write reviews

User.role = 'admin'
├── All user access
├── Can access admin dashboard
├── Can manage products/categories
├── Can manage all orders
├── Can manage shipments
└── Navbar shows admin-only links
```

---

## 🔧 Controller Architecture

### Public Controllers

```
ProductController
├── index()        // Products list dengan filter
├── show()         // Product detail
└── addReview()    // Submit review

CartController
├── index()        // Cart view
├── add()          // Add to cart
├── update()       // Update quantity
├── destroy()      // Remove item
└── clear()        // Clear all

CheckoutController
├── show()         // Checkout form
└── process()      // Process order

OrderController
├── index()        // User orders list
├── show()         // Order detail
└── track()        // Shipment tracking

WishlistController
├── index()        // Wishlist view
├── add()          // Add to wishlist
└── remove()       // Remove from wishlist
```

### Admin Controllers

```
Admin\DashboardController
└── index()        // Dashboard with stats

Admin\ProductController
├── index()        // Products list
├── create()       // Create form
├── store()        // Save product
├── edit()         // Edit form
├── update()       // Update product
├── destroy()      // Delete product
├── setPrimaryImage()  // Mark image as primary
└── deleteImage()  // Delete product image

Admin\CategoryController
├── index()        // Categories list
├── store()        // Create category
├── update()       // Update category
└── destroy()      // Delete category

Admin\OrderController
├── index()        // Orders list with filters
├── show()         // Order detail
├── updateStatus() // Update order status
├── updatePaymentStatus() // Update payment status
├── createShipment()  // Create/update shipment
└── addTracking()  // Add tracking update
```

---

## 🗄️ Database Transactions & Integrity

### Critical Transaction: Order Placement

```sql
START TRANSACTION;

-- 1. Insert order
INSERT INTO orders (...) VALUES (...)
SET @order_id = LAST_INSERT_ID();

-- 2. Insert order items (duplicated from cart)
INSERT INTO order_items (order_id, product_id, quantity, ...)
SELECT @order_id, product_id, quantity, ... FROM cart_items

-- 3. Decrement product quantities
UPDATE products SET quantity = quantity - ? WHERE id IN (...)

-- 4. Create shipment
INSERT INTO shipments (order_id, tracking_number, ...) VALUES (...)

-- 5. Delete cart items
DELETE FROM cart_items WHERE cart_id = ?

COMMIT;  -- OR ROLLBACK if any error
```

**Why Transactions Matter:**
- All-or-nothing guarantee
- Prevent partial data corruption
- Rollback on error (e.g., inventory mismatch)
- Maintain data consistency

---

## 🔐 Security Measures

### Input Validation
```php
// Server-side validation in all controllers
$validated = $request->validate([
    'email' => 'required|email|max:255',
    'name' => 'required|string|max:255',
    'address' => 'required|string',
    // ... more rules
]);
```

### CSRF Protection
```blade
<!-- Every form includes CSRF token -->
<form method="POST">
    @csrf
    <!-- form fields -->
</form>
```

### Password Security
```php
// Passwords never stored as plain text
Hash::make($password)  // One-way hashing
Hash::check($input, $hashed)  // Verification
```

### SQL Injection Prevention
```php
// Eloquent uses parameter binding automatically
Product::where('slug', $slug)->first();  // Safe
// NOT: SELECT * FROM products WHERE slug = '{$slug}'
```

---

## 🚀 Performance Optimizations

### 1. **Eager Loading**
```php
// Good: N+1 solved
$orders = Order::with(['user', 'items.product', 'shipment'])->get();

// Bad: N+1 query problem
foreach ($orders as $order) {
    echo $order->user->name;  // Extra query per order
}
```

### 2. **Pagination**
```php
// Limit results per page
$products = Product::paginate(20);  // 20 per page
$orders = Order::paginate(20);
```

### 3. **Database Indexes**
```sql
-- Foreign keys auto-indexed
ALTER TABLE products ADD FOREIGN KEY (category_id) REFERENCES categories(id);
-- Composite indexes for filters
CREATE INDEX idx_status_payment ON orders(status, payment_status);
```

### 4. **Caching Scopes**
```php
// Scopes for reusable queries
public function scopeVisible($query) {
    return $query->where('is_visible', true)
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now());
}

// Usage
$products = Product::visible()->get();
```

---

## 💰 Pricing & Tax Calculation

### Amount Breakdown in Order

```
Item 1: 50.000 × 2 = 100.000
Item 2: 75.000 × 1 = 75.000
────────────────────────────
Subtotal             = 175.000
Tax (10%)            = 17.500
Shipping (base)      = 10.000
Shipping (per item)  = 6.000 (3 items × 2.000)
Discount             = 0
────────────────────────────
TOTAL               = 208.500
```

### Implementation
```php
$subtotal = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);
$tax = (int) round($subtotal * 0.10);
$shipping = 10000 + ($cartItems->sum('quantity') * 2000);
$final = $subtotal + $tax + $shipping - $discount;
```

---

## 🎨 Frontend Architecture

### Template Hierarchy
```
layouts/app.blade.php (Master layout)
├── Navigation (responsive navbar)
├── Hero slider (animated)
├── Flash messages (success/error)
├── @yield('content') ← Child views inject here
└── Footer

User Views
├── products/index.blade.php
├── products/show.blade.php
├── cart/index.blade.php
├── checkout/show.blade.php
├── orders/index.blade.php
├── orders/show.blade.php
├── orders/track.blade.php
└── wishlist/index.blade.php

Admin Views
├── admin/dashboard/index.blade.php
├── admin/products/ (CRUD)
├── admin/categories/ (CRUD)
└── admin/orders/ (show & update)
```

### Styling Strategy
```
Base: Tailwind CSS (via CDN)
├── Utility classes for layout
├── Grid system (sm, md, lg breakpoints)
├── Color palette (indigo, green, red)
└── Responsive design built-in

Custom: resources/css/app.css
├── Any custom colors
├── Animation keyframes
└── Overrides if needed

JavaScript: resources/js/app.js
├── Button loading animation
├── Hero slider auto-advance
└── Form handling
```

---

## 📈 Scalability Considerations

### Current Implementation
- SQLite/MySQL with single database
- Session storage in DB
- File uploads to public/
- No caching layer

### For Production Scaling
1. **Database**
   - Add read replicas for high traffic
   - Use connection pooling
   - Archive old orders

2. **Caching**
   - Redis for session storage
   - Cache product catalog queries
   - Cache dashboard statistics

3. **File Storage**
   - Use S3 for product images
   - CDN for static assets
   - Image optimization/resizing

4. **Load Balancing**
   - Multiple app servers
   - Shared sessions in Redis
   - Static assets on CDN

---

## 🧪 Testing Strategy

### Unit Tests (Models)
```php
// Test model relationships
public function test_product_has_images() {
    $product = Product::factory()->create();
    $product->images()->saveMany(ProductImage::factory(3)->make());
    $this->assertCount(3, $product->images);
}
```

### Feature Tests (Controllers)
```php
// Test checkout flow
public function test_checkout_creates_order() {
    $user = User::factory()->create();
    $cart = Cart::create(['user_id' => $user->id]);
    // Add items to cart...
    $response = $this->actingAs($user)
        ->post('/checkout/process', [...]);
    $this->assertDatabaseHas('orders', ['user_id' => $user->id]);
}
```

---

## 📊 API Endpoints Summary

**Total Routes**: ~50 endpoints across public, auth, and admin groups

**Public**: 7 routes (browse products)
**Authenticated**: 12 routes (cart, checkout, orders, wishlist)
**Admin**: ~31 routes (dashboard, CRUD operations)

---

## 🔍 System Validation Points

1. **Registration**: Email uniqueness, password strength
2. **Login**: Credential verification, session creation
3. **Checkout**: Cart not empty, address completion
4. **Product CRUD**: Name/price/category required
5. **Order Status**: Valid status enum values
6. **Shipment**: Tracking number uniqueness

---

## 📝 Conclusion

**Beliin ID** adalah sistem e-commerce yang well-structured dengan:
- ✅ Clear separation of concerns (MVC)
- ✅ Secure authentication & authorization
- ✅ Transactional integrity for orders
- ✅ Scalable database design
- ✅ Responsive & localized UI
- ✅ Admin panel for full control
- ✅ Customer-friendly shopping flow

Arsitektur ini memudahkan maintenance, penambahan fitur, dan scaling untuk pertumbuhan bisnis ke depan.
