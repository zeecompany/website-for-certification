# Wazifiq.com — Verified Learning & Hiring Platform

**Wazifiq** unifies an international job marketplace, an LMS, certification exams with **QR-verified digital certificates**, and employer-side applicant tracking in one Laravel platform — built so that every credential, price, grade and permission is server-authoritative.

> **Developed by Zain Shami.**

---

## Highlights

- 🎓 **LMS** — courses with video/PDF/text lessons, progress tracking, free previews, instructor review workflow
- 📜 **Certification** — timed server-graded exams, frozen question sets after first attempt, certificates issued only at 100% lessons + passed exam
- 🔳 **QR verification** — every certificate has a UUID verification URL + SVG QR code; public page, no login required; instant revoke/restore with public reason
- 💼 **Job marketplace** — vetted postings, private CV storage, applicant tracking (`pending → reviewing → shortlisted|rejected → hired`) with candidate notifications
- 💳 **Payments** — Stripe Checkout with signature-verified, idempotent webhooks **and** manual bank-transfer flow with admin confirmation; refunds require a reason
- 🛡️ **Enterprise control** — granular role-permission matrix (runtime-editable, cache-flushed), immutable audit logs, platform settings with audited diffs, organisation-scoped employer isolation (SaaS-ready)
- 🎨 **Premium design system** — one CSS file + one dependency-free JS file; dark mode; print-ready A4 certificates; 12-screen preview gallery included

## Documentation

| Doc | Contents |
|---|---|
| [`docs/SRS.md`](docs/SRS.md) | Software Requirements Specification — all 10 modules, functional + non-functional requirements |
| [`docs/DESIGN-SYSTEM.md`](docs/DESIGN-SYSTEM.md) | Design tokens, components, JS data-attribute API, icon sprite, accessibility |
| [`docs/preview/index.html`](docs/preview/index.html) | **Phase 2: 12-screen UI/UX preview gallery** (open in any browser) |
| [`docs/INSTALLATION.md`](docs/INSTALLATION.md) | Installation, demo credentials, Stripe webhook, production checklist |
| [`docs/SECURITY.md`](docs/SECURITY.md) | Security posture, money/grading integrity guarantees, hardening checklist |
| [`docs/QA-CHECKLIST.md`](docs/QA-CHECKLIST.md) | Phase 4 QA script — every module, end-to-end |

## Quick start

```bash
composer install
cp .env.example .env && php artisan key:generate
# create the MySQL database, then:
php artisan migrate --seed
php artisan db:seed --class=DemoDataSeeder   # optional demo content
php artisan storage:link
php artisan serve
```

Requires **PHP 8.3+**, **MySQL 8**, **Composer 2**. Full steps: [`docs/INSTALLATION.md`](docs/INSTALLATION.md).

Demo logins (after `DemoDataSeeder`): admin `admin@wazifiq.com` / `ChangeMe-2026!` · students `ali.k@student.wazifiq.test` / `password` · see INSTALLATION.md for all accounts.

## Stack

Laravel 13 · PHP 8.3 · MySQL 8 · Blade · vanilla JS (no build step) · BaconQrCode · Stripe PHP SDK.

## Repository layout

```
app/            Models, services (Permission/Audit/QR/Certificate/Enrollment/Payment),
                middleware, mail, controllers (public/auth/student/instructor/employer/admin)
config/         wazifiq.php platform config, services.php
database/       19 migrations, factories, seeders (incl. DemoDataSeeder)
public/         css/wazifiq.css (design system), js/wazifiq.js, img/, index.php
resources/views Blade UI: layouts, components, public site, dashboards, emails
routes/web.php  Full route map (113 named routes)
docs/           SRS, design system, installation, security, QA, preview gallery
dist/           Deployable release ZIP
```

## Verification status

Built and statically verified in a PHP-free sandbox: **120/120 PHP files lint-clean** (php-parser), all route references resolve (113 names), view↔controller contracts cross-checked, CSS class coverage complete, Blade directive balance checked. The app has **not been executed** here — run `docs/QA-CHECKLIST.md` against a real server on first deploy.

## License & credit

Proprietary — Wazifiq.com. **Developed by Zain Shami.**