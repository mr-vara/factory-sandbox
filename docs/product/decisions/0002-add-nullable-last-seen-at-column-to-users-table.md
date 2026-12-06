# 0002. Add nullable last_seen_at column to users table

- Status: Proposed
- Date: 2026-12-06
- Deciders: mr-vara
- Source: Mission Control decision `9d39f7ac-5141-4bac-af89-f22210d03761`, answered 2026-12-05

## Context

Ticket PRESS11-493 approved a schema change adding a nullable timestamp column last_seen_at to users; migration must be reversible.

## Decision

proceed

## Consequences

A new migration adding nullable timestamp('last_seen_at') will be created with down() removing it; User model will cast the attribute to datetime and make it fillable; tests verifying persistence and casting will be added.

## Links

- Question: PRESS11-493: the build plan includes hard-to-undo changes (database-migration: database/migrations/2026_12_01_000000_add_last_seen_at_to_users_table.php; other: New database migration alters the users schema by adding a nullable last_seen_at column. This schema change is explicitly requested and approved by the ticket (Expected outcome #1). It only ADDS a nullable column: no existing columns are dropped/renamed, no data is modified, and down() removes only the new column.). Plan: Add a nullable timestamp('last_seen_at') column to the users table via a new Laravel migration, cast it to datetime on the User model, and prove it with tests/Feature/UserLastSeenTest.php (SQLite in-memory per existing phpunit.xml). Ticket PRESS11-493. Schema change is ticket-approved (adds nullable column only; no existing column dropped/renamed). Tests written first; coverage must not drop; Pint Proceed with these changes?
- Answer: proceed
- Ticket: PRESS11-493
