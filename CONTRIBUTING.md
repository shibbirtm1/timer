# Contributing to Timer

Thanks for your interest in improving Timer! This document explains how to get set up and submit a change.

## Getting started

1. Fork the repository and clone your fork.
2. Follow the **Quick Start** in the [README](README.md) to get a local environment running.
3. Create a topic branch from `main`:

   ```bash
   git checkout -b feature/short-description
   ```

## Branch and commit conventions

- Branch names: `feature/...`, `fix/...`, `docs/...`.
- Keep commits focused and write imperative messages (`Add stopwatch milliseconds`, not `added...`).
- Do **not** add co-author trailers or unrelated metadata to commits.

## Before you open a pull request

```bash
vendor/bin/pint --format agent   # formatting
php artisan test --compact       # test suite
npm run build                    # ensure assets build
```

- All tests must pass and Pint must report no changes.
- Add or update tests for behavior you change. See the tests under `tests/Feature` and `tests/Unit`.
- Keep PRs small and describe **what** changed and **why**.

## Code style

- Follow existing conventions in sibling files; prefer Blade components from `resources/views/components`.
- Keep timer math in `resources/js/timers/` and derive elapsed time from timestamps, not interval accumulation.
- Never commit secrets or a populated `.env`.

## Reporting issues

Use GitHub Issues with a clear title, steps to reproduce, expected vs. actual behavior, and your environment (PHP/Node versions, OS).

## Security

Please do **not** open public issues for security problems. See [SECURITY.md](SECURITY.md).
