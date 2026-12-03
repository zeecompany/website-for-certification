# Wazifiq — Installation & Deployment Guide

**Stack:** PHP 8.3+ · Laravel 13 · MySQL 8 · composer · (optional) Node not required — the front-end is build-free.
**Brand:** Wazifiq.com — Developed by Zain Shami.

> **Important honesty note:** this codebase was authored in a sandbox without PHP/MySQL, so it is **lint-verified but not executed**. The steps below are the exact path to a running instance; `docs/QA-CHECKLIST.md` is the script to prove it end-to-end on first boot.

---

## 1. Prerequisites

| Tool | Version | Check |
|---|---|---|
| PHP | ≥ 8.3 with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `gd` (or `imagick`) | `php -v` |
| Composer | 2.x | `composer -V` |
| MySQL | ≥ 8.0 (or MariaDB ≥ 10.11) | `mysql --version` |
| Web server | nginx / Apache / `php artisan serve` | — |

## 2. Install steps

```bash
# 1. Get the code
git clone https://github.com/zeecompany/website-for-certification.git
cd website-for-certification
git checkout arena/81bc785e-website-for-certification   # or the merged main

# 2. PHP dependencies
composer install --no-dev --optimize-autoloader

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Database — create an empty schema first:
#    CREATE DATABASE wazifiq CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
#    then set in .env:
#    DB_CONNECTION=mysql  DB_HOST=127.0.0.1  DB_PORT=3306
#    DB_DATABASE=wazifiq  DB_USERNAME=...  DB_PASSWORD=...

# 5. Migrate + seed base data (settings, roles/permissions)
php artisan migrate --seed

# 6. OPTIONAL demo content (real records: courses, exams, jobs, applicants, payments, certificates)
php artisan db:seed --class=DemoDataSeeder

# 7. Storage symlink (avatars, thumbnails, lesson media)
php artisan storage:link

# 8. Serve (development)
php artisan serve --host=0.0.0.0 --port=8000
```

Open `http://localhost:8000`.

## 3. Demo credentials (only if `DemoDataSeeder` was run)

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@wazifiq.com` | `ChangeMe-2026!` (or `SEED_ADMIN_*` from `.env`) |
| Instructor | `sarah.instructor@wazifiq.test` | `password` |
| Instructor | `ahmed.instructor@wazifiq.test` | `password` |
| Employer | `recruiter@novatech.test` | `password` |
| Employer | `hiring@brightpath.test` | `password` |
| Student | `ali.k@student.wazifiq.test` (also maria.g / john.s / fatima.a) | `password` |

> Change all seeded passwords before any public deployment. The seeder is optional and clearly separated from base seeders.

## 4. Configuration (`.env`)

| Key | Notes |
|---|---|
| `APP_URL` | Public base URL — used in certificate verification links & QR codes. Must be correct in production. |
| `APP_ENV=production`, `APP_DEBUG=false` | Required for production. |
| `DB_*` | MySQL connection. |
| `MAIL_MAILER=smtp` + `MAIL_HOST/PORT/USERNAME/PASSWORD/FROM_*` | All 8 transactional emails go through this. `log` mailer is fine for staging. |
| `STRIPE_KEY` / `STRIPE_SECRET` / `STRIPE_WEBHOOK_SECRET` | Card payments. Without them the platform still works with manual bank transfer only (checkout auto-selects the manual path). |
| `FILESYSTEM_DISK=public` | Avatars/thumbnails/videos/PDFs on `storage/app/public` (symlinked); **CVs are stored on the `local` (private) disk** and streamed only via the authorised employer route. |
| `PLATFORM_SUPPORT_EMAIL`, `PLATFORM_CURRENCY` | Defaults for contact mail + pricing/checkout currency. |
| `SESSION_DRIVER=database`, `QUEUE_CONNECTION=database`, `CACHE_STORE=database` | Default; any production-grade driver works. |

Admin-editable settings (site name, tagline, banner, bank details, payment instructions, footer credit, etc.) live in the **settings table** — edit them in Admin → Settings, not in `.env` (env values are only defaults/seed values).

## 5. Stripe webhook (for card payments)

```bash
stripe listen --forward-to "$APP_URL/stripe/webhook"
# or in the Stripe dashboard add endpoint: POST {APP_URL}/stripe/webhook
# events: checkout.session.completed
# copy the signing secret into STRIPE_WEBHOOK_SECRET
```

The webhook route is CSRF-exempt **by design** and verifies the `Stripe-Signature` header; handler is idempotent (repeated deliveries don't double-grant).

## 6. Production server checklist

```bash
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan event:cache            # (Laravel 11+/13)
composer install --no-dev --optimize-autoloader
# web server root  → /public
# PHP-FPM or Octane/Swoole optional
# cron:  * * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1
# queue (if QUEUE_CONNECTION=database):
#   * * * * * cd /path && php artisan queue:work --stop-when-empty >> /dev/null 2>&1
```

nginx sketch:

```nginx
server {
    listen 443 ssl http2;
    server_name wazifiq.com;
    root /var/www/wazifiq/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }

    location ~ /\.(?!well-known).* { deny all; }
}
```

- `storage:link` must exist (`public/storage → storage/app/public`).
- Directory permissions: `storage/` and `bootstrap/cache/` writable by the web user.
- HTTPS mandatory (sessions, Stripe webhooks, QR verification links).
- `APP_DEBUG=false`, seeded passwords changed, `.env` outside web root (it is, by Laravel layout).

## 7. Upgrades & maintenance

- `php artisan migrate` after pulling new code; `composer install` again if `composer.lock` changed.
- Audit log is immutable from the UI — export/rotate at the DB level if retention policy requires.
- Permission matrix changes flush the permission cache immediately (Admin → Roles & Permissions).

## 8. Troubleshooting

| Symptom | Fix |
|---|---|
| Blank page / 500 after deploy | `php artisan config:clear`, check `storage/` writable, `APP_DEBUG=true` temporarily |
| Images 404 | `php artisan storage:link` missing |
| Emails not sending | Set a real `MAIL_MAILER`; check `storage/logs/laravel.log` |
| QR/verify links point to localhost | `APP_URL` wrong in `.env`, re-run `php artisan config:cache` |
| Stripe payments stuck pending | Webhook not reaching `/stripe/webhook` or wrong `STRIPE_WEBHOOK_SECRET` |