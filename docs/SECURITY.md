# Wazifiq — Security & Deployment Posture

Developed by Zain Shami.

## 1. Authentication & sessions
- Laravel-bcrypt/password-hashed credentials (`'password' => 'hashed'` cast); registration throttled; login throttled by Laravel's auth rate limiter.
- Deactivated accounts are blocked **twice**: at login and by the `active` middleware on every authenticated route group.
- Session driver: database (revocable, encryptable payload). Remember-me tokens supported by default Laravel mechanism.
- Password reset uses signed, single-use tokens with email confirmation.

## 2. Authorization
- Route middleware: `role:student|instructor|employer|admin` on every dashboard group.
- Controller-level ownership checks: instructors only mutate their own courses/lessons/exams; employers only their organisation's postings/applications (`authorizeOrg`), CVs stream only to the owning org or admin.
- Granular permission layer: `PermissionService` (20 permissions, runtime-editable matrix, 5-minute cache flushed on change). Admins implicitly hold all permissions.
- Self-protection rules: admins cannot change their own role or deactivate their own account.

## 3. Input & output safety
- Every write path uses `$request->validate(...)` form rules (including `Rule::in` whitelists for enums, `gte` cross-field salary checks, unique-ignore-self on profile fields).
- Blade output escaping everywhere; no `{!! !!}` of user data; URLs in notifications restricted to same-origin (open-redirect safe).
- File uploads: MIME + extension + size whitelists (thumbnails 4 MB, videos 100 MB, PDFs 20 MB, CVs 8 MB on private disk); stored outside web root; public disk only for display assets.
- CSRF token on all state-changing requests; GET logout does not exist (logout is POST).

## 4. Money & grading integrity (the classic Laravel LMS holes — all closed)
- **Price is never client-supplied.** Checkout reads `Course->price` server-side; the legacy code's client-price bug was not reproduced.
- **Exam answers never reach the browser**: options are served with `is_correct` hidden (`makeHidden`); grading, percentage, pass/fail and certificate eligibility are computed server-side inside a transaction.
- **Exam timer is server-authoritative**: attempts carry `expires_at`; the client countdown is cosmetic; expiry auto-submits with recorded answers (unanswered = incorrect).
- **Question sets freeze** once any attempt exists (fairness).
- **Stripe webhook**: signature verified (`Stripe-Signature`), CSRF-exempt by design, idempotent confirmation.
- Manual payments stay `pending` until an admin confirms (audited, with note); refunds require a mandatory reason and mark enrollment refunded.
- Certificates issue only at 100% lessons + passed exam; revoke/restore are audited, notified, and reflected instantly on the public verification page.

## 5. Audit & observability
- `AuditService` logs actor, action, subject (polymorphic), old/new values, IP and user agent for: course/job moderation, payments (confirm/refund), certificate revoke/restore, role changes, activations, permission-matrix changes, settings diffs, company updates, exam/question changes, applications status.
- Admin-only read UI with filters; entries are immutable from the application.

## 6. Data isolation (SaaS readiness)
- Employers are bound to one `organization`; every employer query is scoped through it (dashboard, jobs, applications, CVs). One tenant can never read another's data through the UI.
- Per-user data (enrollments, attempts, certificates, applications) is ownership-checked on every access.

## 7. Deployment hardening checklist
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` correct (QR + verify links depend on it)
- [ ] HTTPS only; HSTS at the web-server level
- [ ] `.env` permissions 600, outside web root (Laravel layout guarantees this)
- [ ] `storage:link` present; `storage/` + `bootstrap/cache/` writable only by the app user
- [ ] Seeded/demo accounts removed or passwords changed (`DemoDataSeeder` is optional)
- [ ] `composer install --no-dev --optimize-autoloader`; `config/route/view/event` cached
- [ ] Scheduler cron + queue worker configured
- [ ] Stripe webhook secret set; endpoint on `/stripe/webhook`
- [ ] Mail credentials real (all 8 transactional emails)
- [ ] Database backups + audit-log retention policy
- [ ] Rate limiting on auth routes verified (Laravel defaults + `throttle` where applied)

## 8. Known limits (disclosed, not placeholders)
- No PHP runtime was available in the build sandbox: the code is statically verified (lint, route graph, view/controller contracts, CSS coverage) but **not executed**. Run `docs/QA-CHECKLIST.md` on first deployment.
- Subscriptions/recurring billing are schema-planned but not in this phase (SRS §M6.5).
- 2FA, OAuth providers and team invitations are follow-up phases (SRS M9/M10).