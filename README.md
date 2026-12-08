<div align="center">

# ⏱️ Timer

**Focus blocks, countdowns, and stopwatches, beautifully together.**

A polished, open-source time-tracking app built with **Laravel 13**, **Tailwind CSS v4**, and **Alpine.js**.
Run any timer as a guest, or sign in to keep a per-user history of every session with summary stats.

[![Tests](https://img.shields.io/badge/tests-43%20passing-brightgreen)](#testing)
[![PHP](https://img.shields.io/badge/PHP-8.3-777bb4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13-ff2d20?logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-38bdf8?logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

</div>

---

## ✨ Features

- **Three timer modes**: Focus (Pomodoro-style presets), Countdown (any duration up to 24h), and Stopwatch (with millisecond precision).
- **Live digital clock**: a browser-local, 12-hour clock with AM/PM on the landing page.
- **Session history**: sign in to save completed sessions and review a paginated history with aggregate stats.
- **Guests welcome**: anyone can run a timer; only saving history requires an account.
- **Modern UI**: Tailwind CSS v4 design tokens, light/dark mode, subtle entrance animations, and gradient accents.
- **Accessible**: semantic roles, visible focus rings, and full `prefers-reduced-motion` support.

## 🧱 Tech Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 13 (PHP 8.3) |
| Frontend | Tailwind CSS 4 (CSS-first `@theme`), Alpine.js, Vite 8 |
| Database | SQLite (swap for MySQL/Postgres in production) |
| Testing | Pest 4 |
| Auth | Laravel Breeze (session-based) |

## 🚀 Quick Start

```bash
# 1. Clone
git clone https://github.com/shibbirtm1/timer.git
cd timer

# 2. Install dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Create the database
touch database/database.sqlite
php artisan migrate

# 5. Run everything (server + Vite + queue + logs)
composer run dev
```

Then open <http://localhost:8000>.

> Prefer separate processes? Run `php artisan serve` and `npm run dev` in two terminals.

### Build for production

```bash
npm run build
php artisan migrate --force
```

## 🗺️ Routes

| Method | URI | Middleware | Description |
| --- | --- | --- | --- |
| `GET` | `/` | public | Landing page with live clock |
| `GET` | `/timer` | public | Timer workspace (`?mode=focus\|countdown\|stopwatch`) |
| `GET` | `/history` | `auth` | Paginated session history + stats |
| `POST` | `/sessions` | `auth` | Store a completed session |
| `DELETE` | `/sessions/{session}` | `auth` | Delete one of your sessions |
| `GET` | `/settings` | `auth` | Timer preferences (default mode, lengths, clock, sound) |
| `PATCH` | `/settings` | `auth` | Update timer preferences |
| - | `/login`, `/register`, `/profile` | Breeze | Authentication and account |

## 🏗️ Architecture

The backend follows a **Controller → Service → Repository** layering:

- **Controllers** handle HTTP only: authorization, validation, and the response.
- **Services** (`app/Services`) hold business logic and orchestrate the repositories.
- **Repositories** (`app/Repositories`) implement contracts in `app/Contracts/Repositories` and own all persistence and query details.
- Contracts are bound to their Eloquent implementations in `AppServiceProvider`; controllers depend on services, services depend on contracts.

```
app/
├── Enums/TimerMode.php                 # focus | countdown | stopwatch
├── Models/TimerSession.php             # per-user completed runs
├── Policies/TimerSessionPolicy.php     # owner-only deletion
├── Data/TimerHistorySummary.php        # readonly history DTO
├── Contracts/Repositories/             # TimerSessionRepository, UserSettingsRepository
├── Repositories/                       # Eloquent implementations of the contracts
├── Services/                           # TimerSessionService, TimerHistoryService, UserSettingsService
├── Http/Controllers/                   # thin HTTP layer (Timer, History, TimerSession, Settings, auth)
└── Http/Requests/                      # StoreTimerSessionRequest, UpdateSettingsRequest validation
resources/
├── js/
│   ├── timers/workspace.js             # concurrent Alpine timers + localStorage persistence
│   ├── lib/session.js                  # CSRF-aware fetch
│   └── clock.js                        # landing clock
├── views/components/                   # ui/*, clock/*, timer/*, layout/*
└── css/app.css                         # @theme tokens
```

**Timer math** is timestamp-based, so elapsed time never drifts from interval ticks. Completed sessions are stored one row per finished run, indexed by `(user_id, started_at)`.

## 🧪 Testing

```bash
php artisan test --compact   # 54 tests
vendor/bin/pint --format agent
npm run build
```

Coverage includes guest access, per-field validation, ownership isolation, history scoping, the service and repository layers, and the `TimerMode` enum.

## 🤝 Contributing

Contributions are welcome. Please read [CONTRIBUTING.md](CONTRIBUTING.md) before opening a pull request. Run the test suite and `vendor/bin/pint` before submitting.

## 🔒 Security

Found a vulnerability? Please follow [SECURITY.md](SECURITY.md) instead of opening a public issue.

## 📄 License

Released under the [MIT License](LICENSE).
