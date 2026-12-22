---
name: new-endpoint
description: Use when adding or changing an API endpoint in SensorHub. Creates the route, FormRequest, Action, API Resource and PHPUnit feature test following the project conventions.
---
Follow these steps in order. Read AGENTS.md if you have not in this session.

1. Plan: list the route, the request fields, the response shape and the test cases. Wait for approval.
2. Write the feature tests first: success, 401/403, 422, boundary values.
3. Add the route in `routes/api.php` under the `/api/v1` prefix with the right middleware (user token or device token) and rate limit when public.
4. Create a FormRequest with validation rules (and normalize inputs such as email in `prepareForValidation`).
5. Create an Action in `app/Actions` with a single public `handle()` method. Use a DTO for structured input or output.
6. Return an API Resource; never return a model directly.
7. Run through the `app` container: `vendor/bin/pint`, `vendor/bin/phpstan analyse --memory-limit=1G`, `php artisan test`. Fix everything.
8. Suggest a Conventional Commit message.

All artisan and composer commands run as `docker compose exec app ...`.
