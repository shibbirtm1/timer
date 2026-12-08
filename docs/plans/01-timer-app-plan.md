# Timer App — Implementation Plan

> Status: implemented. Steps 1–7 below are built and verified (`php artisan test`: 43 passing, `npm run build` green, Pint clean).

## Goal

A polished Laravel 13 + Tailwind v4 app with three timer modes (Focus / Countdown / Stopwatch), a public landing page with a live digital clock, session-based authentication, and per-user timer history with summary stats.

## Confirmed decisions

| Decision | Choice |
| --- | --- |
| History recording | Completed/stopped sessions only (one row per finished run) |
| Timer access | Guests can run timers; saving history requires login |
| Interactivity | Alpine.js components (ships with Breeze) |
| History page | Paginated list + summary stat cards |

## Environment facts (verified)

- Laravel **13.46**, PHP **8.3**, Pest **4.7**, DB **sqlite** (`database/database.sqlite` already migrated, `:memory:` in tests).
- Tailwind **4.3.5**, CSS-first (`@import 'tailwindcss'` + `@theme`), **no** `tailwind.config.js`, **no** `postcss.config.js`; Vite uses `@tailwindcss/vite` + `bunny('Instrument Sans')` fonts.
- Zero auth packages installed. Only `welcome.blade.php` exists; no components, no layouts.
- `User` model uses Laravel 13 attributes (`#[Fillable]`, `#[Hidden]`) — match this style.

## Critical risk: Breeze downgrades Tailwind to v3

`php artisan breeze:install blade` (v2.4.2) copies `tailwind.config.js`, `postcss.config.js`, overwrites `vite.config.js` and `resources/css/app.css` with v3 `@tailwind` directives, and adds `tailwindcss@^3`, `autoprefixer`, `postcss`, `@tailwindcss/forms`, `alpinejs`.

**Mitigation:** install Breeze, then immediately restore the v4 toolchain (delete the v3 config files, restore `vite.config.js` + `app.css`, prune v3 packages, keep `alpinejs`). Breeze's stubs are v3-era, so the auth views are rebuilt on our own design system rather than restyled.

## Step 1 — Authentication

Breeze provides `routes/auth.php`, the `Auth\*` controllers and form requests, `AppLayout`/`GuestLayout` class components, and the Pest auth test suite with login rate limiting already wired.

## Step 2 — Database

`timer_sessions` table:

| Column | Type | Notes |
| --- | --- | --- |
| `id` | bigint PK | |
| `user_id` | FK → users | `cascadeOnDelete` |
| `mode` | enum | `focus`, `countdown`, `stopwatch` |
| `label` | string(100) nullable | optional user note |
| `duration_seconds` | unsigned int | actual elapsed time |
| `target_seconds` | unsigned int nullable | the countdown/focus goal |
| `started_at` | timestamp | client-reported start |
| `ended_at` | timestamp | client-reported end |
| `created_at` / `updated_at` | timestamps | |

Index `(user_id, started_at)` covers both the reverse-chronological history list and the date-range aggregates.

`app/Enums/TimerMode.php` is a backed string enum with TitleCase cases (`Focus`, `Countdown`, `Stopwatch`) and `label()` / `isCountdown()` helpers.

## Step 3 — Backend endpoints

| Method | URI | Middleware | Name |
| --- | --- | --- | --- |
| GET | `/` | public | `home` |
| GET | `/timer` | public (guests allowed) | `timer` |
| GET | `/history` | auth | `history.index` |
| POST | `/sessions` | auth | `sessions.store` |
| DELETE | `/sessions/{timerSession}` | auth | `sessions.destroy` |

Validation lives in `StoreTimerSessionRequest`:

- `mode` — `required`, `Rule::enum(TimerMode::class)`
- `label` — `nullable`, `string`, `max:100`
- `duration_seconds` — `required`, `integer`, `min:1`, `max:86400`
- `target_seconds` — `nullable`, `integer`, `min:1`, `max:86400`
- `started_at` — `required`, `date`, `before_or_equal:now`
- `ended_at` — `required`, `date`, `after_or_equal:started_at`, `before_or_equal:now`

`destroy()` resolves the record through the authenticated user's relationship, so another user's session 404s instead of confirming it exists. `TimerSessionPolicy::delete` documents the authorization boundary explicitly.

`index()` returns a paginated list (latest first with `id` as a stable tie-breaker) plus four aggregates: focus time today, focus time this week, sessions this week, longest session.

## Step 4 — Design system

Tailwind v4 tokens live in `@theme` in `resources/css/app.css`: `--color-surface`, `--color-surface-raised`, `--color-ink`, `--color-ink-muted`, `--color-accent`, `--color-accent-soft`, `--color-line`, `--radius-card`, plus the Instrument Sans font stack.

Dark mode uses the system `prefers-color-scheme` via `dark:` variants — no toggle.

Blade components, all merging caller attributes with `$attributes->merge(['class' => ...])`:

- `ui/button` — `primary` / `secondary` / `ghost` / `danger`, sizes `sm` / `md` / `lg`
- `ui/card`, `ui/input`, `ui/badge`, `ui/stat`
- `clock/digital-clock` — landing hero clock
- `timer/mode-tabs`, `timer/focus-timer`, `timer/countdown-timer`, `timer/stopwatch`
- `timer/session-list`

Views: `home`, `timer`, `history`, plus Breeze's auth views rebuilt on the `guest` layout.

## Step 5 — Alpine timers

- `resources/js/timers/useTimer.js` — shared engine driven by `requestAnimationFrame` and `performance.now()`, so elapsed time never accumulates interval drift. Exposes `start` / `pause` / `reset` and emits `{ startedAt, endedAt, durationSeconds }`.
- `resources/js/timers/focus.js` — 15 / 25 / 50 minute presets.
- `resources/js/timers/countdown.js` — H/M/S input clamped to 24 hours.
- `resources/js/timers/stopwatch.js` — counts up, saves on stop when elapsed > 0.
- `resources/js/lib/session.js` — `fetch('/sessions')` with the CSRF header and `credentials: 'same-origin'`; a `401` redirects to login with `intended`.
- `resources/js/clock.js` — browser-local time via `Intl.DateTimeFormat`, 250 ms tick, `--:--:--` placeholder to avoid a timezone flash.

Guest runs are in-memory only and the timer page says so.

Accessibility: `role="tablist"` / `aria-selected` on mode tabs, `role="timer"` on readouts, visible focus rings, `prefers-reduced-motion` respected on glow and transitions.

## Step 6 — Tests

`LazilyRefreshDatabase` in `tests/Pest.php` for DB coverage.

- `tests/Feature/TimerSessionTest.php` — guest POST redirects to login; each invalid field is rejected; a valid store persists an owned row; history renders only the acting user's sessions; deleting another user's session 404s; deleting your own works.
- `tests/Feature/PagesTest.php` — `/` and `/timer` return 200 for guests.
- Breeze's `tests/Feature/Auth/*` remain the auth contract.
- `tests/Unit/TimerModeTest.php` — enum labels and helpers.

## Step 7 — Verification

```bash
php artisan migrate
vendor/bin/pint --dirty --format agent
php artisan test --compact
npm run build
```

Manual pass: landing clock ticks in local time; all three timers start/pause/reset accurately; authed save appears in history; guest save prompts sign-in; history shows only own rows; light and dark both render.
