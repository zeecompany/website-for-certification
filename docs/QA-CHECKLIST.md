# Wazifiq — Phase 4 QA Checklist

Execute on a deployed instance (see `docs/INSTALLATION.md`). Every item maps to an SRS requirement.
Demo credentials (if `DemoDataSeeder` ran): admin `admin@wazifiq.com` / `ChangeMe-2026!`; students `ali.k@student.wazifiq.test` / `password`; instructors `sarah.instructor@wazifiq.test` / `password`; employers `recruiter@novatech.test` / `password`.

Legend: ☐ = run me. Record pass/fail + build SHA at the bottom.

## A. Public site (SRS M1)
- [ ] `/` renders; hero stats equal real DB counts (courses published, learners, open jobs, active certificates)
- [ ] Featured courses + latest jobs match catalog/board ordering rules (featured by enrollments; jobs by `posted_at`)
- [ ] `/courses` — search `q`, category/level/price filters, sort select, pagination all change results correctly
- [ ] `/courses/{slug}` — curriculum rows, outcomes, requirements render; unpublished course 404s for guests
- [ ] `/jobs` — all six filters + pagination; closed/expired postings hidden from guests
- [ ] `/jobs/{slug}` — org panel, similar jobs; apply card only for signed-in users
- [ ] `/pricing`, `/about`, `/contact` render; contact form validates and sends mail to `support_email` (check mail log/SMTP)
- [ ] `/verify` — entering a valid certificate UUID redirects to the result page; invalid code shows "not found" state
- [ ] `/verify/{code}` — seal (active/revoked), holder, course, issue date, exam score row, QR image loads (`/verify/{certificate}/qr.svg` returns SVG), copy-link works
- [ ] Footer shows "Developed by Zain Shami."; dark-mode toggle persists across reloads

## B. Auth & accounts (M2)
- [ ] Register as learner/teacher/hirer; employer registration captures organisation; validation errors re-display with `is-invalid`
- [ ] Duplicate email blocked; throttling engages after repeated failed logins
- [ ] Deactivate a user (admin) → that user is logged out and cannot log back in; reactivate restores access
- [ ] Password reset: request email → token link → set new password → login with new password
- [ ] Each role lands on its own dashboard after login
- [ ] Profile: update headline/bio/avatar (avatar image appears); change password requires current password

## C. LMS (M3)
- [ ] Instructor creates course → appears as draft; add ≥1 lesson; submit for review → status `pending_review`
- [ ] Lesson: video URL (YouTube) embeds in player; direct MP4 upload plays via `<video>`; PDF link downloads; free-preview lesson visible to guests
- [ ] Lesson reorder (up/down) persists after refresh; positions stay 1..n
- [ ] Admin approves → course published, instructor notified (bell + email)
- [ ] Admin rejects with note → course returns to draft, instructor sees the note on the edit page
- [ ] Student enrols (free course) → instant access; paid course → checkout flow (section E)
- [ ] Learning page: mark lesson complete → progress % and sidebar tick update; 100% + passed exam triggers certificate automatically
- [ ] Review form only for enrolled students; one review per course; average rating updates on course card/detail

## D. Exams & certification (M4)
- [ ] Instructor builds exam: 3 questions, 3 options each, one correct marked, points/explanations saved; reload shows saved state
- [ ] Remove/add option buttons renumber correctly; <2 options or >6 blocked; <1 question blocked
- [ ] Publish requires ≥1 question; publish locks question editing once attempts exist (server 403s the save route)
- [ ] Student exam: timer counts down from server `expires_at`; navigating away and back resumes the same attempt (no second attempt burned)
- [ ] Answer all → submit → result page: score ring %, pass/fail badge, per-question review (your answer vs correct, explanations)
- [ ] Unanswered question = incorrect; expired attempt auto-submits with recorded answers
- [ ] Wrong answers on other questions do not block; retake consumes an attempt; attempts exhausted → "No attempts left" state
- [ ] Passed exam + 100% lessons → certificate issued; certificate email received; `/dashboard/certificates` lists it; printable view shows A4 landscape, QR, serial; browser Print preview renders correctly
- [ ] Admin revokes a certificate with reason → public `/verify/{code}` shows revoked stamp + reason instantly; holder notified; restore returns it to active

## E. Payments (M6)
- [ ] Free course: enrol button enrolls without payment
- [ ] Paid course, Stripe configured: checkout → Stripe test card `4242…` → webhook confirmation → enrollment granted; duplicate webhook delivery does not double-grant (idempotency)
- [ ] Paid course, manual: checkout → bank-transfer page shows invoice number + settings bank details + instructions; "I have sent the payment" → payment `pending`, success page shows pending state
- [ ] Admin payments ledger: filters (status/method/search) + totals correct; confirm pending manual payment (with note) → enrollment granted + payer notified + email; refund paid payment (mandatory reason) → enrollment `refunded`, payer notified + emailed; CSV export downloads with current filters
- [ ] Cancel flow returns to course page with "no payment taken" notice; no partial access granted

## F. Jobs & recruitment (M5)
- [ ] Employer completes company profile (logo upload appears on postings)
- [ ] Create job: save as draft vs submit for review; validation (salary max ≥ min, currency 3 letters, future deadline)
- [ ] Admin approves → posting live on `/jobs`; reject with note → employer sees note, posting draft
- [ ] Student applies (CV + cover letter) → duplicate application blocked with clear message; CV stored on private disk (not web-accessible; try the storage URL → 404)
- [ ] Employer applications: filter by posting/status; review screen shows cover letter, CV download (authorised only), verified certificates list with working verify links
- [ ] Status transitions pending→reviewing→shortlisted/rejected→hired; candidate notified (bell + email) each time; employer dashboard stats update
- [ ] Withdraw pending posting → back to draft; close open posting → no new applications; posting with applications cannot be deleted (archive instead)
- [ ] Org isolation: employer A cannot open employer B's postings/applications/CVs by URL (403)

## G. Admin, roles, audit (M8)
- [ ] Dashboard KPIs match DB counts; 14-day charts render with real (zero-filled) data; donut segments = role counts
- [ ] Users: search/role/status filters; change role (user notified); toggle activation; self-role-change and self-deactivation blocked (buttons disabled + server 403)
- [ ] User detail shows courses taught, certificates, recent payments, audit history
- [ ] Course & job moderation queues: all state transitions from section C/E/F behave + audit entries appear
- [ ] Roles & permissions: toggle e.g. `course.create` off for instructor → instructor "New course" blocked (403/hidden); toggle back on → restored; change is audit-logged
- [ ] Settings: change site name/currency/banner → public site reflects immediately; audited diff visible in audit log; footer credit editable but defaults to "Developed by Zain Shami."
- [ ] Audit log: filters (action text, actor, from/to) work; no edit/delete UI exists (verify by route probe: no PUT/DELETE audit routes)

## H. Notifications & emails (M7)
- [ ] Bell dropdown loads, unread badge count correct, mark-one/mark-all work; full `/notifications` page paginates
- [ ] All 8 emails render with correct data: welcome (role-aware), enrollment, payment confirmed, payment refunded (reason), certificate issued (score + verify link), application received, application status, contact message
- [ ] Notification "Open" button marks read and redirects same-origin only

## I. Non-functional (NFR)
- [ ] CS: GET to any state-changing URL is rejected (logout is POST-only); forms without CSRF token → 419
- [ ] XSS probe: course title/lesson content/review text with `<script>` renders escaped everywhere (public + dashboards)
- [ ] Open-redirect probe: crafted notification `url` to external domain is not followed
- [ ] Mobile: sidebar drawer, navbar menu, tables scroll, exam timer usable at 360px width
- [ ] Dark mode: all new screens (admin, exams, certificates) readable; toggle persists
- [ ] Keyboard: dialogs close on ESC, focus visible, modals trap focus reasonably
- [ ] `prefers-reduced-motion` disables transitions
- [ ] Pagination on every list; no page exceeds reasonable query count (spot-check with debugbar/telescope if available)
- [ ] `php artisan route:list` loads clean; `php artisan config:cache` + `route:cache` succeed

## Sign-off
| Item | Result | Tester | Date |
|---|---|---|---|
| Build SHA | | | |
| A–I sections | | | |
| Blockers found | | | |

*Checklist maintained by the Wazifiq team — Developed by Zain Shami.*