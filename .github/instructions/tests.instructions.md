---
applyTo: "tests/**"
---
- Use PHPUnit 12, class-based, with attributes (`#[Test]`, `#[DataProvider]`), not docblock annotations.
- Feature tests extend `Tests\TestCase` and use `RefreshDatabase`. Use factories.
- Every endpoint test covers: success, 401/403, 422 and at least one boundary value.
- Test rule logic (thresholds, cooldown, offline detection) with unit tests and data providers.
- Fake mail, queues and events. Never call external services.
- Never weaken, skip or delete a test to make CI pass.
