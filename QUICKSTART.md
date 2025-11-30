# Quick Start Guide - Beliin ID

> Panduan singkat untuk development setup dan running aplikasi

## ⚡ Setup dalam 5 Menit

### Prerequisites
- PHP 8.2+
- MySQL/MariaDB running
- Composer installed
- Terminal/PowerShell

### Steps

**1. Clone & Navigate**
```bash
git clone https://github.com/yourusername/beliin-id.git
cd beliin-id
```

**2. Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

**3. Update Database Config (`.env`)**
```env
DB_DATABASE=beliin_id
DB_USERNAME=root
DB_PASSWORD=
```

**4. Run Migrations & Seed**
```bash
php artisan migrate
php artisan db:seed
```

**5. Start Server**
```bash
php artisan serve
```

**Visit**: http://127.0.0.1:8000

---

## 🔑 Default Credentials

| Type | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| User | user@example.com | password |

---

## 📖 Full Documentation

- **[README_COMPLETE.md](README_COMPLETE.md)** - Lengkap dengan fitur, routes, dan schema
- **[SYSTEM_ANALYSIS.md](SYSTEM_ANALYSIS.md)** - Analisis arsitektur mendalam

---

## 🎯 Common Tasks

### Add New Product (Admin)
1. Login → http://127.0.0.1:8000/login
2. Dashboard → Products → Add Product
3. Fill form & upload images
4. Submit

### Browse Products (User)
1. Visit → http://127.0.0.1:8000/
2. Hero slider & product grid
3. Click product → detail view
4. "Tambah ke Keranjang" → add to cart

### Checkout (User)
1. Cart → http://127.0.0.1:8000/cart
2. "Lanjut ke Checkout" → checkout form
3. Fill address & payment method
4. "Buat Pesanan" → order confirmation

### Manage Orders (Admin)
1. Dashboard → Orders
2. Click order to see details
3. Update status dropdown
4. Add shipment & tracking

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| Port 8000 taken | `php artisan serve --port=8080` |
| Images not showing | Check `public/img/product/` exists |
| DB connection error | Verify `.env` database config |
| Migration error | `php artisan migrate:fresh --seed` |
| Forgot password | Use `php artisan tinker` to reset |

---

## 🚀 Next Steps

1. Read full documentation
2. Explore admin dashboard
3. Test user checkout flow
4. Customize branding (logo, colors)
5. Deploy to production

---

**Happy coding! 🎉**
