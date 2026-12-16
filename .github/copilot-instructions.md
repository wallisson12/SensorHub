# SensorHub: instructions for GitHub Copilot

Full project rules are in `AGENTS.md` at the repository root. The essentials are repeated here for Copilot features that do not read `AGENTS.md`.

## Project

IoT monitoring platform. ESP32 devices POST temperature/humidity readings to a Laravel API; the app stores history, evaluates alert rules, sends email alerts through a queue and shows a dashboard.
Stack: PHP 8.4, Laravel 13, MySQL 8, Redis, Nginx + PHP-FPM, Docker Compose, PHPUnit 12, Larastan, Pint.

## Environment

Everything runs in Docker. Never install or run PHP, Composer or Artisan on the host. Use the `app` container:

- Artisan: `docker compose exec app php artisan <command>`
- Composer: `docker compose exec app composer <command>`
- Pint: `docker compose exec app vendor/bin/pint`
- Larastan: `docker compose exec app vendor/bin/phpstan analyse --memory-limit=1G`
- Tests: `docker compose exec app php artisan test`

Ignore generic bootstrap text that asks to install PHP or Laravel Boost on the host.

## Definition of done

Pint, Larastan and the tests must all pass. CI runs the same checks on every pull request.

## Architecture

- Thin controllers: FormRequest validates, one Action in `app/Actions` runs the logic, an API Resource responds.
- DTOs for incoming telemetry, backed enums for metric/operator/status.
- Side effects through events and listeners, not inside rule evaluation.
- Authorization through Policies. Never return models directly from the API.
- API routes versioned under `/api/v1`.

## Conventions

- `declare(strict_types=1);` in every PHP file; type everything.
- Code, comments, docs and commits in English. Conventional Commits.
- One branch per task and a pull request into `main`.
- Never edit a merged migration; add a new one.

## Security

- Device tokens are stored as SHA-256 hashes and shown once.
- Never read, print or commit `.env` or secrets.

## Do not

- Do not add dependencies without asking.
- Do not run `docker compose down -v` or `migrate:fresh` without asking.
- Do not weaken or skip tests to make CI pass.
