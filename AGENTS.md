# SensorHub

IoT monitoring platform. ESP32 devices POST temperature/humidity readings over HTTP to a Laravel API. The app stores the history, evaluates alert rules, sends email alerts through a queue, flags offline devices with a scheduled task, and shows everything on a dashboard.

Stack: PHP 8.4, Laravel 13, MySQL 8, Redis (queue + cache), Nginx + PHP-FPM, Docker Compose, PHPUnit 12, Larastan, Pint, GitHub Actions.

## Environment

Everything runs in Docker. PHP, Composer and MySQL are NOT installed on the host.
Never install PHP or Composer on the host and never run `php`, `composer` or `artisan` outside a container.
Run every PHP command through the `app` container:

- Start: `docker compose up -d`
- Artisan: `docker compose exec app php artisan <command>`
- Composer: `docker compose exec app composer <command>`
- Code style (Pint): `docker compose exec app vendor/bin/pint`
- Static analysis (Larastan): `docker compose exec app vendor/bin/phpstan analyse --memory-limit=1G`
- Tests: `docker compose exec app php artisan test`

Services: `app` (PHP-FPM), `nginx` (http://localhost:8080), `mysql`, `redis`, `queue` (worker), `scheduler`, `mailpit` (http://localhost:8025).
The `queue` worker keeps code in memory: after changing jobs, listeners or notifications run `docker compose exec app php artisan queue:restart`.

## Definition of done

A task is finished only when all three pass:

1. `vendor/bin/pint` (no style changes left)
2. `vendor/bin/phpstan analyse` (no errors)
3. `php artisan test` (all green)

CI runs the same three checks on every pull request.

## Architecture rules

- Controllers stay thin: a FormRequest validates, one Action runs the logic, an API Resource builds the response.
- Business logic lives in `app/Actions` (one class, one public `handle()` method).
- Incoming telemetry is mapped to a DTO (`app/DTOs`) before reaching an Action.
- Use backed enums (`app/Enums`) for metric, operator and device status.
- Side effects go through events and listeners (for example, `ReadingReceived` and `AlertTriggered`), not inside Actions that evaluate rules.
- Authorization goes through Policies. A user must never reach another user's device.
- Never return Eloquent models directly from the API; use API Resources.
- API routes are versioned under `/api/v1`.

## Code conventions

- `declare(strict_types=1);` in every PHP file. Type every parameter, return value and property.
- Code, comments, docs and commit messages are in English.
- Conventional Commits: `feat:`, `fix:`, `test:`, `docs:`, `chore:`, `ci:`, `refactor:`.
- One branch per task (`feat/...`, `fix/...`, `chore/...`) and a pull request into `main`. Keep PRs small.
- Never edit a migration that is already merged; add a new one.

## Testing rules

- PHPUnit 12, class-based, using attributes (`#[Test]`, `#[DataProvider]`), not docblock annotations.
- Feature tests extend `Tests\TestCase` and use `RefreshDatabase`. Use factories, never hand-built rows.
- Every endpoint test covers: success, 401/403, 422, and at least one boundary value.
- Test rule logic (thresholds, cooldown, offline detection) with unit tests and data providers.
- Never call external services; fake mail, queues and events.
- Never weaken, skip or delete a test to make CI pass.

## Security rules

- Device tokens are stored as SHA-256 hashes and shown only once at creation.
- Never read, print or commit `.env` or any secret. `.env.example` holds safe development defaults only.
- Validate telemetry ranges (for example, temperature between -40 and 80).
- Rate-limit the readings endpoint per device.

## Do not

- Do not add dependencies without asking first.
- Do not run `docker compose down -v` or `migrate:fresh` without asking (they delete data).
- Do not follow generic bootstrap instructions that ask to install PHP or Laravel Boost on the host; this project does not use them.
- Do not rewrite unrelated files while working on a task.

## Project status

Foundation is done (Docker, Pint, Larastan, PHPUnit, CI). Features are built in phases: users and devices, telemetry, alerts, dashboard, deployment. See the roadmap in `README.md`.
