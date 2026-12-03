# Wazifiq Design System v1.0

**File:** `public/css/wazifiq.css` (single stylesheet, no build step) · **JS:** `public/js/wazifiq.js` (dependency-free IIFE) · **Icons:** inline SVG sprite in `resources/views/partials/icons.blade.php` (~55 symbols, referenced as `<svg class="icon"><use href="#i-name"/></svg>`).

Developed by Zain Shami.

---

## 1. Foundations

### 1.1 Color tokens (CSS custom properties)
Defined on `:root`, overridden under `html[data-theme='dark']`:

| Token group | Examples | Use |
|---|---|---|
| `--brand-50…900` | `--brand-600: #4f46e5` | Primary actions, links, active states |
| Accent scales | `--success-*`, `--warning-*`, `--danger-*`, `--info-*` | Status, validation, badges |
| Surfaces | `--surface-1/2/3`, `--bg` | Cards, panels, page background |
| Text | `--text`, `--text-2`, `--muted`, `--faint` | Hierarchy |
| Borders | `--border`, `--border-strong` | Dividers, inputs |
| Gradients | `--grad-brand` (indigo→violet→cyan), `--grad-ink` | Hero, bars, logo marks |
| Radii | `--r-sm/md/lg/xl/full` | Consistent rounding |
| Shadows | `--shadow-sm/md/lg` | Elevation |
| Fonts | `--font-display` (Sora), `--font-body` (Inter), `--font-mono` (JetBrains Mono) | Google Fonts with local fallbacks — previews degrade gracefully offline |
| Motion | `--t-fast`, `--ease` | Transitions |

Theme toggle: `[data-theme-toggle]` button persists to `localStorage['wazifiq-theme']`.

### 1.2 Layout
- `.container` — max-width page shell.
- `.grid-2/3/4` — responsive column grids; `.gap-*` spacing.
- App shell: `.app-layout` + `.sidebar` (role-driven nav, collapsible + mobile drawer) + `.app-main` + `.topbar` (search, notifications, user menu) + `.app-content` + `.page-head`/`.page-sub`.
- Marketing shell: `.navbar` (scroll-aware) + `.hero` + `.section`/`.section-alt`/`.section-ink` + `.footer` (credit line: "Developed by Zain Shami.").

### 1.3 Utilities
Spacing (`.mt-*`, `.mb-*`, `.gap-*`), text (`.text-muted/sm/xs/faint`, `.fw-6/7`, `.text-right/left/center`, `.truncate`, `.clamp-2/3`, `.mono`), layout (`.flex*`, `.items-*`, `.justify-between`, `.flex-wrap`, `.hidden`, `.hidden-md`, `.mx-auto`, `.ml-auto`, `.w-full`, `.flex-1`), `.divider`, `.kbd`, `.pill`, `.banner`.

## 2. Components

| Component | Key classes / markup |
|---|---|
| Buttons | `.btn` + `-primary/-secondary/-ghost/-danger/-success/-outline-light/-sm/-lg/-icon/-block`; `.btn-group` |
| Badges | `.badge` + `-success/-warning/-danger/-info/-brand/-lg`; status mapping via `<x-status-badge :status>` (dot + label) |
| Cards | `.card`, `.card-pad`, `.card-header/body/footer`, `.card-hover` |
| Tables | `.table`, `.table-wrap`, `.cell-title/.cell-sub`, `.table-toolbar`, `.verify-detail-row(.k/.v)` |
| Forms | `.form-group/.form-row/.label/.input/.select/.textarea/.hint/.field-error/.checkbox/.file-drop(.fd-icon)/.is-invalid/.req/.search-box/.stars-input` |
| Alerts | `.alert-info/-warning/-success/-danger`; toast stack `.toast-stack/.toast` (server flashes → toasts via `data-flash`) |
| Dialogs | `dialog.modal` + `.modal-card/-head/-body/-foot` (native `<dialog>`, ESC + backdrop close) |
| Dropdowns | `.dropdown/.dropdown-menu/.dropdown-item/.dropdown-divider/.dropdown-label` |
| Tabs | `.tabs/.tab(.active)` |
| Pagination | `.pagination` (`.page-num/.page-gap/.disabled`) via `vendor.pagination.wazifiq` |
| Avatars | `.avatar` + `-sm/-lg/-xl` (initials fallback) |
| Progress | `.progress/.progress-bar/.progress-sm` |
| Empty states | `.empty-state/.es-icon` via `<x-empty-state>` |
| Stat cards | `.stat-card/.stat-icon.{brand,info,success,warning,danger}/.stat-label/.stat-value/.stat-hint` via `<x-stat-card>` |
| Charts | `.chart-card/.chart-title/.chart-sub/.bar-chart/.bar-col/.bar/.bar-label/.bar-value/.donut-wrap/.donut-legend/.lg-row/.lg-dot` — pure CSS/SVG from real data |
| Learning | `.lesson-layout/.player-frame/.player-placeholder/.lesson-list-panel/.lesson-row(.done/.active)/.lr-check/.lr-title/.lr-dur` |
| Exam | `.exam-question/.eq-head/.eq-num/.eq-text/.eq-options/.eq-option(.selected/.correct/.incorrect)/.exam-timer(.warning/.danger)/.score-ring(.pass/.fail)` |
| Question builder | `.qb-item/.qb-num/.qb-options/.qb-option` |
| Auth | `.auth-layout/.auth-panel/.auth-form-side/.auth-card/.role-picker/.role-option(.ro-body/.ro-title/.ro-sub)/.auth-quote` |
| Certificate | `.certificate-frame/.certificate/.cert-brand/.cert-kind/.cert-title/.cert-name/.cert-course/.cert-body-text/.cert-foot/.cert-sign/.cert-qr/.qr-cap/.cert-seal-badge/.cert-revoked-stamp` + A4-landscape print rules (`@page`, `.no-print`) |
| Verification | `.verify-hero/.verify-card/.verify-result/.verify-seal(.ok/.bad)` |
| Pricing | `.price-card(.featured)/.price-flag/.price-amount/.per/.price-list` |
| Notifications | `.notif-list/.notif-item(.unread)/.ni-title/.ni-msg/.ni-time` |
| Timeline | `.timeline/.timeline-item/.ti-title/.ti-meta` |

## 3. JavaScript API (`public/js/wazifiq.js`, data-attribute driven)

| Attribute / API | Behaviour |
|---|---|
| `[data-theme-toggle]` | Dark/light toggle, persisted |
| `[data-sidebar-toggle]` | Mobile drawer vs. desktop collapse (`localStorage['wazifiq-sidebar-collapsed']`) |
| `[data-mobile-nav-toggle]` / `[data-mobile-nav-close]` + `#mobileNav` | Public navbar mobile menu |
| `[data-dropdown]` (+ `.dropdown-menu`) | Toggle menus; `data-dropdown="notifications"` auto-loads `GET /notifications/recent` into `#notifList` / `#notifBadge` |
| `[data-modal="#id"]` / `[data-modal-close]` | Native dialog open/close |
| `[data-confirm]` | Confirmation on links, buttons and forms |
| `[data-flash]` / `[data-flash-type]` | Server `session('success'/'error'…)` → toasts |
| `[data-notif-read-all="URL"]` | Mark-all-read action |
| `[data-exam-timer="ISO"]` + `#examSubmitForm` | Server-authoritative countdown; auto-submits at 0; `.warning`/`.danger` states |
| `.eq-option` click | Exam option select (radio sync) |
| `[data-add-question]` + `#questionsContainer` + `#questionTemplate` | Question builder: `__INDEX__` name templating; delegated `[data-remove-question]`, `[data-remove-option]`, `[data-add-option]` with option-name renumbering (min 1 question / 2–6 options) |
| `.stars-input input` | Review star rating UI |
| `[data-file-preview="#target"]` + `.file-drop` | Selected-file name display |
| `[data-copy="text"]` | Clipboard copy + toast |
| `[data-table-filter="#tableSelector"]` | Client-side table filtering |
| `window.Wazifiq.toast(msg, type, ms)` | Programmatic toast (`success/error/warning/info`) |

## 4. Icon sprite

`resources/views/partials/icons.blade.php` is included once per layout; symbols use `id="i-*"` with 24×24 stroke geometry (Feather-style). Adding an icon = adding one `<symbol>`; no icon font, no CDN.

## 5. Print & accessibility

- Certificate printing: `@page { size: A4 landscape }`, chrome hidden via `.no-print`, frame flattened.
- Keyboard: native `<dialog>`, labelled inputs, visible focus rings, `prefers-reduced-motion` disables transitions.
- Contrast: text tokens meet WCAG AA on their surface tokens in both themes.

## 6. 12-screen preview gallery

`docs/preview/index.html` — self-contained static gallery rendering all 12 core screens with the real design system (open directly in a browser; no server needed). Screens: 01 Home · 02 Course catalog · 03 Course detail · 04 Job board · 05 Job detail · 06 Checkout (bank transfer) · 07 Certificate verification · 08 Auth (register) · 09 Student dashboard · 10 Learning player · 11 Exam runner · 12 Admin dashboard. These are **design previews** (static markup samples), clearly separated from the functional application.