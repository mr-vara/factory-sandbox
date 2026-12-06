# 0001. Add unauthenticated GET /api/ping health endpoint

- Status: Proposed
- Date: 2026-12-06
- Deciders: mr-vara
- Source: Mission Control decision `09bec0ba-ea38-45d9-bb37-fe75317cd304`, answered 2026-12-01

## Context

Ticket PRESS11-492 approved adding a new public, unauthenticated API contract for health checking; repository currently lacks routes/api.php.

## Decision

proceed

## Consequences

A new routes/api.php file with a GET /api/ping route returning JSON {'pong': true} will be added and registered; tests for the endpoint will be added; the endpoint becomes part of the public API.

## Links

- Question: PRESS11-492: the build plan includes hard-to-undo changes (public-api: routes/api.php; other: Adds a new public, unauthenticated endpoint GET /api/ping (a new public API contract) — this is exactly the change the ticket approves, so no escalation is needed.). Plan: Add an unauthenticated JSON health endpoint GET /api/ping to the Laravel app. There is no routes/api.php yet (routing is configured in bootstrap/app.php via withRouting), so: create routes/api.php with a closure route `Route::get('/ping', fn () => response()->json(['pong' => true]))`, register it with the framework's standard `api:` key in bootstrap/app.php, and add tests/Feature/PingTest.php (PHP Proceed with these changes?
- Answer: proceed
- Ticket: PRESS11-492
