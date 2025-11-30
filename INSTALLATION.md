# Installation & Setup Guide - Beliin ID

## 📖 Panduan Instalasi Lengkap

Dokumentasi step-by-step untuk instalasi Beliin ID di berbagai environment.

---

## 1️⃣ Development Setup (Local)

### Untuk Windows (XAMPP)

#### A. Persiapan
1. Download & install XAMPP: https://www.apachefriends.org/
2. Download & install Composer: https://getcomposer.org/
3. Download & install Git: https://git-scm.com/
4. Download & install Node.js: https://nodejs.org/ (opsional)

#### B. Clone Repository
```bash
# Buka PowerShell sebagai Admin
cd C:\xampp\htdocs
git clone https://github.com/yourusername/beliin-id.git
cd beliin-id
```

#### C. Install Dependencies
```bash
composer install
npm install  # Opsional jika pakai CDN Tailwind
```

#### D. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

#### E. Konfigurasi Database (`.env`)
```env
APP_NAME="Beliin ID"
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beliin_id
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log
SESSION_DRIVER=database
```

#### F. Create Database
```bash
# Login ke MySQL
mysql -u root

# Atau via phpMyAdmin: http://localhost/phpmyadmin/
CREATE DATABASE beliin_id;
EXIT;
```

#### G. Run Migrations
```bash
php artisan migrate
```

Expected output:
```
Migration table created successfully.
Running migrations...
✓ 2024_11_01_000000_create_users_table
✓ 2024_11_01_000001_create_cache_table
✓ ... (semua migrations)
```

#### H. Seed Database
```bash
php artisan db:seed
```

Expected output:
```
Seeding: Database\Seeders\DatabaseSeeder
✓ Created admin user
✓ Created user
✓ Created categories & products
Database seeding completed successfully.
```

#### I. Start Development Server

**Option 1: Using Artisan**
```bash
php artisan serve
```
Akses: http://127.0.0.1:8000

**Option 2: Using XAMPP**
```bash
# Ubah nama folder menjadi tanpa subdirectory dalam htdocs
cd C:\xampp\htdocs
mv beliin-id web
# atau symbolic link jika ada
mklink /D web beliin-id
```
Akses: http://localhost/web/public

---

### Untuk macOS / Linux

```bash
# 1. Clone repository
git clone https://github.com/yourusername/beliin-id.git
cd beliin-id

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Database (pastikan MySQL/MariaDB berjalan)
mysql -u root -p
> CREATE DATABASE beliin_id;
> EXIT;

# 5. Configure .env dengan DB credentials
nano .env  # Edit sesuai setup

# 6. Migrations
php artisan migrate
php artisan db:seed

# 7. Serve
php artisan serve

# 8. Di terminal lain (opsional, jika pakai Vite)
npm run dev
```

---

## 2️⃣ Verification Checklist

Setelah instalasi, verify dengan:

```bash
# ✅ Check PHP version
php -v  # Should be 8.2+

# ✅ Check Composer
composer --version

# ✅ Check Laravel
php artisan --version  # Should be 11.x

# ✅ Check database connection
php artisan tinker
> DB::connection()->getPdo()
# Should return PDOConnection, tidak error

# ✅ Check migrations
php artisan migrate:status
# Semua migrations should show "YES"

# ✅ Check routes
php artisan route:list | head -20
# Should show ~50 routes registered
```

---

## 3️⃣ Login & Test

**Access aplikasi:**

```
URL: http://127.0.0.1:8000
```

### Admin Account
- Email: `admin@example.com`
- Password: `password`
- Dashboard: http://127.0.0.1:8000/admin/dashboard

### User Account
- Email: `user@example.com`
- Password: `password`
- Order page: http://127.0.0.1:8000/orders

### Test Features
1. ✅ Browse products (home page)
2. ✅ View product detail
3. ✅ Add to cart (as guest)
4. ✅ Go to checkout → redirect to login
5. ✅ Login as user
6. ✅ Checkout → place order
7. ✅ View order
8. ✅ Login as admin
9. ✅ View dashboard stats
10. ✅ Manage products
11. ✅ View orders & update status

---

## 4️⃣ Troubleshooting

### ❌ "PDOException: SQLSTATE[HY000] [1045]"
**Penyebab**: Database credentials salah
**Solusi**:
```bash
# 1. Verify MySQL is running
# 2. Update .env with correct DB_USERNAME & DB_PASSWORD
# 3. Create database if not exists
# 4. Re-run migration
php artisan migrate:fresh --seed
```

### ❌ "Class 'PDO' not found"
**Penyebab**: PHP extension tidak enabled
**Solusi**:
```
Buka C:\xampp\php\php.ini
Uncomment (hapus ;):
; extension=pdo_mysql
Menjadi:
extension=pdo_mysql

Restart Apache via XAMPP Control Panel
```

### ❌ "Port 8000 already in use"
**Solusi**:
```bash
php artisan serve --port=8080
# Or kill the process using port 8000
# Windows: netstat -ano | findstr :8000
# Then: taskkill /PID <PID> /F
```

### ❌ "Migration table not found"
**Solusi**:
```bash
php artisan migrate:install
php artisan migrate
```

### ❌ "Images not showing"
**Solusi**:
```bash
# 1. Verify images exist
ls -la public/img/product/

# 2. If using storage, create symlink
php artisan storage:link

# 3. Clear view cache
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

### ❌ "404 Not Found" pada routes
**Solusi**:
```bash
# 1. Clear route cache
php artisan route:clear

# 2. Verify routes/web.php is correct
php artisan route:list

# 3. Restart server
php artisan serve
```

---

## 5️⃣ Environment Configuration

### `.env` Keys Penting

```env
# App
APP_NAME="Beliin ID"
APP_ENV=local|production
APP_DEBUG=true|false
APP_URL=http://127.0.0.1:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beliin_id
DB_USERNAME=root
DB_PASSWORD=

# Session
SESSION_DRIVER=database  # IMPORTANT untuk checkout auth

# Mail (untuk notifikasi opsional)
MAIL_MAILER=log|smtp
MAIL_FROM_ADDRESS=noreply@beliin.id

# Cache (opsional, default file)
CACHE_DRIVER=file|redis
```

---

## 6️⃣ File & Directory Permissions

### Windows XAMPP
Biasanya permissions sudah OK. Jika ada issue:
```bash
# Ensure Laravel dapat write ke:
- storage/
- bootstrap/cache/
- public/storage/ (if using storage disk)
```

### macOS / Linux
```bash
# Set proper permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chmod -R 775 public
```

---

## 7️⃣ Asset Building (Optional)

Jika tidak pakai CDN dan ingin compile assets:

```bash
# Development (hot reload)
npm run dev

# Production (minified)
npm run build
```

Dalam `vite.config.js`:
```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
```

---

## 8️⃣ Production Deployment

### Host Requirements
- PHP 8.2+
- MySQL 5.7+
- Composer access
- SSH access
- SSL certificate

### Deployment Steps

```bash
# 1. SSH to server
ssh user@yourserver.com
cd /var/www/html

# 2. Clone & setup
git clone https://github.com/yourusername/beliin-id.git
cd beliin-id
composer install --optimize-autoloader --no-dev

# 3. Environment
cp .env.example .env
php artisan key:generate
# Edit .env dengan production values

# 4. Database
php artisan migrate --force
php artisan db:seed --force

# 5. Optimize
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Storage
php artisan storage:link
chmod -R 775 storage bootstrap/cache

# 7. Web server config
# Update DocumentRoot to /var/www/html/beliin-id/public
# Ensure mod_rewrite enabled in Apache
```

### Apache Config (.htaccess)
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Handle Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### Nginx Config
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/html/beliin-id/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 9️⃣ Maintenance & Backup

### Regular Backups
```bash
# Database backup
mysqldump -u root -p beliin_id > backup-$(date +%Y%m%d).sql

# Full backup
tar -czf beliin-id-backup-$(date +%Y%m%d).tar.gz /var/www/html/beliin-id
```

### Logs
```bash
# Check logs
tail -f storage/logs/laravel.log

# Clear old logs
php artisan logs:clear
```

### Cache Clearing
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
```

---

## 🔟 Security Hardening

```env
# .env production settings
APP_DEBUG=false
SESSION_SECURE_COOKIES=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

**Additional:**
- Enable HTTPS with SSL certificate
- Set proper database user permissions
- Disable directory listing
- Keep Laravel & dependencies updated
- Use strong admin passwords
- Regular security audits

---

## ✅ Installation Complete!

Jika semua langkah berhasil:
- ✅ Database sudah setup dengan migrations
- ✅ Sample data sudah terseed
- ✅ Admin & user accounts tersedia
- ✅ Server running di http://127.0.0.1:8000
- ✅ Ready untuk development atau production

**Next:** Baca [README_COMPLETE.md](README_COMPLETE.md) untuk fitur lengkap.

---

**Questions? Issues?**
- 📧 support@beliin.id
- 🐛 GitHub Issues
- 💬 GitHub Discussions
