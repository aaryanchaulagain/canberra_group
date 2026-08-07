# Canberra Financial Group — Production Deployment Guide

This document covers deploying the Laravel 12 multi-site platform to a production server.

## Server requirements

| Requirement | Version |
|-------------|---------|
| PHP | 8.2 or higher |
| Extensions | BCMath, Ctype, cURL, DOM, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML |
| Database | MySQL 8.0+ (or MariaDB 10.3+) |
| Web server | Nginx or Apache |
| Node.js | 20+ (build machine only) |
| Composer | 2.x |
| SSL | Required for production (Let's Encrypt recommended) |

Recommended: Redis or database for cache/session/queue at scale.

---

## Local development (subdomains on Windows/Mac)

Add these lines to your hosts file:

- **Windows:** `C:\Windows\System32\drivers\etc\hosts`
- **Mac/Linux:** `/etc/hosts`

```
127.0.0.1 canberragroup.test
127.0.0.1 canberraaccount.canberragroup.test
127.0.0.1 cbrhomeloan.canberragroup.test
127.0.0.1 assetfinance.canberragroup.test
```

Then start the server:

```bash
php artisan config:clear
php artisan serve --host=0.0.0.0 --port=8000
```

Open in browser:

| URL | Site |
|-----|------|
| http://canberragroup.test:8000 | Main site |
| http://canberraaccount.canberragroup.test:8000 | Canberra Account |
| http://cbrhomeloan.canberragroup.test:8000 | CBR Home Loan |
| http://assetfinance.canberragroup.test:8000 | CBR Asset Finance |
| http://canberragroup.test:8000/admin | Admin |

Clicking **Canberra Account** on the main homepage will navigate to `canberraaccount.canberragroup.test` (full subdomain), not `/account`.

---

```bash
git clone <repository-url> canberra
cd canberra

composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

---

## 2. Environment configuration

Copy `.env.example` to `.env` and configure:

```bash
cp .env.example .env
php artisan key:generate
```

### Required production variables

```env
APP_NAME="Canberra Financial Group"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://canberragroup.com.au

LOG_CHANNEL=stack
LOG_STACK=daily
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=canberra_group
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-smtp-user
MAIL_PASSWORD=your-smtp-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=hello@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"

ADMIN_EMAIL=operations@yourdomain.com

SITE_ROUTING_MODE=domain
SITE_BASE_DOMAIN=canberragroup.com.au
SITE_SCHEME=https
SITE_ACCOUNT_SUBDOMAIN=canberraaccount
SITE_HOMELOAN_SUBDOMAIN=cbrhomeloan
SITE_ASSET_FINANCE_SUBDOMAIN=assetfinance
SITE_ADVISORY_SUBDOMAIN=assetfinance
```

### Path mode (alternative)

If you prefer folder URLs instead of subdomains:

```env
SITE_ROUTING_MODE=path
SITE_BASE_DOMAIN=canberragroup.com.au
```

URLs become `canberragroup.com.au/account` instead of `canberraaccount.canberragroup.com.au`.

### Dedicated apex domains (optional)

```env
SITE_ACCOUNT_DOMAIN=canberraaccount.com.au
SITE_HOMELOAN_DOMAIN=cbrhomeloan.com.au
SITE_ASSET_FINANCE_DOMAIN=
SITE_ADVISORY_DOMAIN=
```

---

## 3. Database setup

Create the MySQL database:

```sql
CREATE DATABASE canberra_group CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'canberra_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON canberra_group.* TO 'canberra_user'@'localhost';
FLUSH PRIVILEGES;
```

Run migrations and seed initial data:

```bash
php artisan migrate --force
php artisan db:seed --force
```

> **Note:** Default admin after seeding: `admin@canberra.test` / `password` — change immediately in production.

---

## 4. Storage and permissions

```bash
php artisan storage:link
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

Uploaded logos and article images are stored in `storage/app/public`.

---

## 5. Cache optimization

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

To clear caches during deployment updates:

```bash
php artisan optimize:clear
```

Then re-run the cache commands above.

---

## 6. Queue worker (required for emails)

Contact and lead emails implement `ShouldQueue`. Run a persistent queue worker:

```bash
php artisan queue:work --tries=3 --timeout=90
```

**Supervisor example** (`/etc/supervisor/conf.d/canberra-worker.conf`):

```ini
[program:canberra-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/canberra/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/canberra/storage/logs/worker.log
```

---

## 7. Scheduler (cron)

Add to crontab (`crontab -e`):

```cron
* * * * * cd /var/www/canberra && php artisan schedule:run >> /dev/null 2>&1
```

---

## 8. DNS and SSL

### Subdomain mode (default)

| URL | Site |
|-----|------|
| `https://canberragroup.com.au/` | Main site (Canberra Financial Group) |
| `https://canberraaccount.canberragroup.com.au/` | Canberra Account |
| `https://cbrhomeloan.canberragroup.com.au/` | CBR Home Loan |
| `https://assetfinance.canberragroup.com.au/` | CBR Asset Finance |
| `https://canberragroup.com.au/admin` | Admin dashboard |

Create DNS A or CNAME records:

- `canberragroup.com.au` → server IP
- `canberraaccount.canberragroup.com.au` → server IP (or wildcard `*.canberragroup.com.au`)
- `cbrhomeloan.canberragroup.com.au` → server IP
- `assetfinance.canberragroup.com.au` → server IP

### Path mode (single domain)

| URL | Site |
|-----|------|
| `https://canberragroup.com.au/` | Main site |
| `https://canberragroup.com.au/account` | Canberra Account |
| `https://canberragroup.com.au/homeloan` | CBR Home Loan |
| `https://canberragroup.com.au/asset-finance` | CBR Asset Finance |
| `https://yourdomain.com/admin` | Admin dashboard |

### Subdomain mode

Create A or CNAME records:

- `yourdomain.com` → server IP
- `canberraaccount.yourdomain.com` → server IP
- `cbrhomeloan.yourdomain.com` → server IP
- `assetfinance.yourdomain.com` → server IP

### SSL / HTTPS

- Issue certificates via Let's Encrypt (Certbot) or your host
- Set `APP_URL=https://...` and `SITE_SCHEME=https`
- HSTS is applied automatically when requests are served over HTTPS

---

## 9. Nginx configuration (example)

```nginx
server {
    listen 443 ssl http2;
    server_name yourdomain.com;
    root /var/www/canberra/public;
    index index.php;

    # SSL certificates...

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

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

Ensure `robots.txt` and `sitemap.xml` route through `index.php` (no static override).

---

## 10. Post-deployment verification

```bash
php artisan route:list
php artisan about
curl -I https://yourdomain.com/
curl https://yourdomain.com/sitemap.xml
curl https://yourdomain.com/robots.txt
```

Manual checks:

- [ ] All four public sites load
- [ ] Contact and lead forms submit successfully
- [ ] Admin login at `/admin/login`
- [ ] Emails deliver (check queue worker logs)
- [ ] `storage/logs/form-submissions.log` receives entries
- [ ] Security headers present (X-Frame-Options, etc.)

---

## 11. Rollback procedure

1. Put app in maintenance mode:
   ```bash
   php artisan down
   ```

2. Revert code to previous release (git tag / deployment artifact).

3. Roll back database if needed:
   ```bash
   php artisan migrate:rollback --step=1
   ```
   > Only if the new release introduced migrations. Always backup before migrating.

4. Clear and rebuild caches:
   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. Restart queue workers:
   ```bash
   php artisan queue:restart
   ```

6. Bring app back up:
   ```bash
   php artisan up
   ```

---

## 12. Security checklist

- [ ] `APP_DEBUG=false`
- [ ] Strong `APP_KEY` (never commit `.env`)
- [ ] Admin password changed from seeder default
- [ ] `.env` not web-accessible
- [ ] File permissions: `storage/` and `bootstrap/cache/` writable only by web user
- [ ] `ADMIN_EMAIL` set to monitored inbox
- [ ] SMTP credentials secured
- [ ] Regular database backups configured

---

## 13. Log files

| Log | Purpose |
|-----|---------|
| `storage/logs/laravel.log` | Application errors |
| `storage/logs/form-submissions.log` | Contact/lead IP audit trail |
| `storage/logs/worker.log` | Queue worker output (if using Supervisor) |

---

## Quick reference commands

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:work
php artisan optimize:clear   # when updating
```
