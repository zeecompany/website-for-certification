# Wazifiq.com — Software Requirements Specification (SRS)

**Version:** 1.0 · **Date:** 2026-12-03 · **Status:** Approved scope, Phases 1–4 delivered in this repository
**Developed by Zain Shami.**

---

## 1. Introduction

### 1.1 Purpose
Wazifiq is a premium, enterprise-grade web platform that unifies four product surfaces in one codebase:

1. **International job marketplace** — employers publish vetted roles; candidates apply with verified profiles.
2. **LMS (Learning Management System)** — structured courses with video/PDF/text lessons, progress tracking and free preview lessons.
3. **Certification & assessment** — timed, server-graded exams that unlock **QR-verified digital certificates** with a public, no-login verification page.
4. **Recruitment & employer management** — organisation workspaces, applicant tracking with status transitions, CV handling and verified-certificate-aware hiring.

Supporting surfaces: granular role-permission administration, platform settings, audit logging, payments (Stripe + manual bank transfer with admin confirmation), notifications (in-app + email), and profile building.

### 1.2 Intended audience & roles
| Role | Description |
|---|---|
| **Student / Learner** | Enrols in courses, takes exams, earns certificates, applies to jobs. |
| **Instructor** | Creates courses, builds lessons & exams, tracks earnings, submits courses for review. |
| **Employer** | Manages a company profile, posts jobs, reviews applicants, tracks hiring status. |
| **Super Admin** | Full platform control: moderation, users, payments, certificates, roles/permissions, settings, audit logs. |

### 1.3 Technology constraints (binding decisions)
- **PHP 8.3+ / Laravel 13** framework layout (restructured in place from the legacy 2019 flat-file codebase).
- **MySQL 8** (utf8mb4). SQLite acceptable for local evaluation.
- Front-end: server-rendered Blade + one dependency-free vanilla JS file (`public/js/wazifiq.js`) + one design-system stylesheet (`public/css/wazifiq.css`). No SPA framework, no build step required.
- Packages: `bacon/bacon-qr-code` (QR SVG rendering), `stripe/stripe-php` (card payments).
- **No placeholder or fake functionality is ever shipped.** Every implemented feature must work end-to-end against real data.

### 1.4 Branding
- Product name: **Wazifiq** (wazifiq.com).
- Credit line (verbatim, appears in footer, emails and docs): **"Developed by Zain Shami."**

---

## 2. Overall description

### 2.1 Product highlights
- Server-authoritative everything: prices, grading, pass/fail, certificate eligibility, permissions.
- QR digital verification: every certificate carries a UUID verification URL + SVG QR code; public page shows holder, course, issue date, exam score, and revoked state with reason.
- Audit trail: all sensitive actions logged (actor, action, subject, old/new values, IP) and readable only by admins.
- Granular permissions: role-permission matrix editable at runtime; admins implicitly hold all permissions; cache flushed on change.
- Multi-tenant readiness: employers are scoped to an `organization`; all employer queries are organisation-scoped (strict isolation). SaaS expansion path documented in §6.

### 2.2 User classes & characteristics
- Non-technical learners (mobile-first), professional instructors, HR teams, platform administrators.
- Accessibility: semantic HTML, labelled forms, keyboard-navigable dialogs, `prefers-reduced-motion` support, WCAG-conscious contrast tokens.

### 2.3 Assumptions & dependencies
- Hosting with PHP 8.3+, MySQL 8, and a web server (nginx/Apache/Laravel Herd/Vapor).
- Outbound HTTPS for Stripe webhooks and SMTP mail.
- Cron/scheduler for queue & scheduled tasks in production (`php artisan schedule:run`).

---

## 3. Functional requirements (by module)

Status legend: ✅ delivered & lint-verified in this repo · 🔜 planned follow-up phase.

### M1 — Public website ✅
- **FR-1.1** Home page with live platform stats (courses, learners, jobs, certificates), featured courses, latest open jobs, category rail, how-it-works, QR trust section.
- **FR-1.2** Course catalog: search, category/level/price filters, sorting, pagination; course detail with curriculum, outcomes, requirements, instructor, reviews, related courses, enrol/checkout panel.
- **FR-1.3** Job board: search + type/workplace/level/location/deadline filters, pagination; job detail with organisation panel, requirements, similar jobs, apply flow (CV upload + cover letter, one application per user per posting).
- **FR-1.4** Pricing page (learner/instructor/employer tiers), About page (mission + Zain Shami credit), Contact page (validated form → support email).
- **FR-1.5** Certificate verification: code lookup page + result page (seal, holder, course, issue date, exam score, QR image, copy-link) and `GET /verify/{certificate}/qr.svg`.

### M2 — Authentication & accounts ✅
- **FR-2.1** Register with role selection (Learn / Teach / Hire); employer sign-up captures organisation name; deactivated accounts cannot log in or pass the `active` middleware.
- **FR-2.2** Login (throttled), logout (POST + CSRF), password reset via email token.
- **FR-2.3** Profile: name, username, email, phone, headline, bio, avatar upload; password change requires current password.
- **FR-2.4** Role-based landing: each role lands on its own dashboard after login (`User::homeRoute()`).

### M3 — LMS ✅
- **FR-3.1** Instructor course builder: title, summary, description, category, level, language, price (server-side), requirements, outcomes, thumbnail upload. Draft → submit for review → admin approve/publish lifecycle.
- **FR-3.2** Lesson manager: reorder (up/down swap), free-preview flag, duration, text content, video URL (YouTube/Vimeo embed) or direct video upload (MP4/WebM/MOV ≤ 100 MB), PDF resource ≤ 20 MB.
- **FR-3.3** Student learning interface: lesson player (iframe for embeds, `<video>` for files, text fallback), mark-complete, progress bar, next-lesson navigation, lesson sidebar with completion ticks.
- **FR-3.4** Enrollment lifecycle: enroll (free or paid), progress recomputation, completion at 100%.
- **FR-3.5** Course reviews: only enrolled students may review (one per course), ratings aggregate to course average.

### M4 — Assessment & certification ✅
- **FR-4.1** Exam builder: settings (title, description, duration, pass mark, max attempts) + atomic question-set editor (1–30 questions, 2–6 options each, exactly one correct, per-question points & explanation).
- **FR-4.2** Question sets are **frozen once any attempt exists** (fairness guarantee).
- **FR-4.3** Student exam runner: server-created attempt with expiry timestamp; client countdown is cosmetic only; auto-submit at expiry (unanswered = incorrect); options served **without** correctness flags.
- **FR-4.4** Server-side grading in a transaction: points, percentage, pass/fail vs pass mark; enrollment grade refresh; certificate eligibility re-evaluation.
- **FR-4.5** Result review: score ring, pass/fail, per-question review (your answer vs correct answer, explanations).
- **FR-4.6** Certificate issuance: requires 100% lessons **and** passed exam; unique certificate number + UUID; printable A4-landscape certificate with embedded QR; issuance email.
- **FR-4.7** Certificate registry (admin): search/filter, revoke (mandatory public reason), restore; holder notified both ways; public page reflects state instantly.

### M5 — Job marketplace & recruitment ✅
- **FR-5.1** Employer company profile (name, website, contact, location, about, logo) shown on postings.
- **FR-5.2** Job postings: title, type, workplace, experience level, location, salary range + currency, vacancies, description, requirements, deadline; draft → submit → admin approve/reject → open → close/archive lifecycle; withdrawal from review; delete only while zero applications.
- **FR-5.3** Applications: CV upload to **private** disk (streamed only via authorised employer route), cover letter, one-per-posting enforcement.
- **FR-5.4** Applicant tracking: statuses `pending → reviewing → shortlisted|rejected → hired`; candidate notified in-app + email on every change; reviewer & timestamp recorded.
- **FR-5.5** Employer sees the applicant's **verified certificates** alongside the application.

### M6 — Payments & subscriptions ✅ (core) / 🔜 (subscriptions billing)
- **FR-6.1** Checkout: price is always taken server-side from the course record; free courses enroll instantly.
- **FR-6.2** Stripe card payments: Checkout Session creation, signature-verified webhook (`POST /stripe/webhook`, CSRF-exempt, idempotent), payment confirmation grants enrollment.
- **FR-6.3** Manual bank transfer: instructions from platform settings, invoice number as reference, "I have sent the payment" → `pending` until admin confirms (audited, payer notified, access granted).
- **FR-6.4** Admin payments ledger: filters (status/method/search), totals, confirm, refund (mandatory reason; enrollment marked refunded; payer notified + emailed), CSV export.
- **FR-6.5** 🔜 Recurring subscription billing (instructor/employer tiers) — schema-ready, out of this phase.

### M7 — Notifications ✅
- **FR-7.1** In-app notification stream (database driver) with bell dropdown (auto-loaded, unread badge, mark-read, mark-all-read) and full history page.
- **FR-7.2** Transactional emails (8): welcome, enrollment confirmed, payment confirmed, payment refunded, certificate issued, application received, application status updated, contact message.

### M8 — Administration, roles & audit ✅
- **FR-8.1** Admin dashboard: live KPIs, 14-day enrollment & revenue bar charts (real data, zero-filled), role-composition donut, moderation queues, latest audit activity.
- **FR-8.2** User management: search/filter, role change (never self), activate/deactivate (never self), per-user audit history.
- **FR-8.3** Moderation: course & job queues with approve / reject (mandatory note) / unpublish / restore / close actions; instructors & employers notified.
- **FR-8.4** Role-permission matrix: 20 permissions × 3 roles (+ read-only admin column), runtime-editable, cache-flushed, audit-logged.
- **FR-8.5** Platform settings: site name, tagline, support email, currency, banner, bank details, payment instructions, about mission, footer credit — audited old→new diffs.
- **FR-8.6** Audit log: read-only, filterable (action/actor/date range), immutable from the UI.

### M9 — Profile builder & verified identity ✅ (core)
- **FR-9.1** Learner profile fields (headline, bio, avatar) surface on applications.
- **FR-9.2** Certificates act as verified credentials employers can check publicly.
- **FR-9.3** 🔜 Extended profile: skills, experience timeline, portfolio links, public profile page.

### M10 — Multi-tenant SaaS readiness 🔜 (architecture delivered)
- **FR-10.1** Organisation-scoped employer data model (strict isolation enforced in controllers).
- **FR-10.2** Permission-driven feature gates (`PermissionService`).
- **FR-10.3** 🔜 Tenant branding, per-tenant billing, domain mapping.

---

## 4. Non-functional requirements

| ID | Requirement |
|---|---|
| NFR-1 | **Security**: CSRF on all state-changing routes; server-side validation everywhere; prices/grades/permissions never client-supplied; CVs on private disk; deactivated accounts blocked at login + middleware; role middleware on every dashboard; exam answers never leak to clients; Stripe webhook signature verification; open-redirect-safe notification links; throttled auth. |
| NFR-2 | **Auditability**: every sensitive mutation writes an audit log entry (actor, action, subject, old/new values, IP, user agent). |
| NFR-3 | **Performance**: pagination on every list (10–25/page); eager loading to avoid N+1; index-friendly queries; zero build-step front-end. |
| NFR-4 | **Usability**: consistent design system (see `docs/DESIGN-SYSTEM.md`); toasts for feedback; confirmation dialogs on destructive actions; empty states with next actions; dark mode. |
| NFR-5 | **Maintainability**: PSR-4 autoloading, service layer (Permission, Audit, QR, Certificate, Enrollment, Payment), form-request validation, factory + seeder coverage, lint-verified code (php-parser). |
| NFR-6 | **Compatibility**: evergreen browsers; print stylesheet for certificates (A4 landscape); `prefers-reduced-motion`. |
| NFR-7 | **Data integrity**: foreign keys, transactions around grading/issuance/refunds, unique constraints (invoice numbers, certificate numbers, one application per posting). |

---

## 5. Verification status (honest statement)

This repository was built in an environment **without PHP/MySQL runtimes**. Every PHP file (120), every Blade `@php` block (23), all route references (113 names across views/controllers/seeders), component/include targets, Blade directive balance, and CSS class coverage were **statically verified** (php-parser + custom cross-checkers). The platform has **not been executed** here. Deployment steps and the QA checklist to run on a real server are in `docs/INSTALLATION.md` and `docs/QA-CHECKLIST.md`.

## 6. Legacy-code disposition

The 2019 flat-file codebase (Laravel 5.x era) was audited and its defects catalogued (client-supplied prices, wrong success checks, hardcoded strings, `env()` in controllers, raw session usage, no throttling, CSRF-able GET logout, duplicate routes, truncated SQL dump). **None of those defects were reproduced**; the platform was rebuilt on the Laravel 13 skeleton within the same repository and branch, per the owner's instruction to restructure in place.

---

*Document owner: Zain Shami. Wazifiq.com — Developed by Zain Shami.*