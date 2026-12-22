---
name: new-model
description: Use when adding a new database table and Eloquent model to SensorHub. Creates migration, model, factory, enum when needed, relationships and tests.
---
1. Plan: columns, types, nullability, defaults, unique constraints, foreign keys (and delete behavior), indexes based on the real queries. Wait for approval.
2. Generate the base files: `docker compose exec app php artisan make:model Name -mf`.
3. Write the migration with a correct `down()`. Never edit an already merged migration; create a new one.
4. In the model: `#[Fillable]` with only safe fields (never mass-assignable ownership keys such as `user_id`), `casts()` for dates, booleans and enums, relationships with generic return types for Larastan.
5. Create enums in `app/Enums` for fixed sets of values and cast them in the model.
6. Write the factory with sensible defaults and named states for the cases tests need.
7. Test: factory creates a valid record, relationships work, cascade or restrict behaves as designed, unique constraints hold.
8. Run `php artisan migrate`, `migrate:rollback --step=1` and `migrate` again to prove `down()` works.
9. Run Pint, Larastan and the tests.
