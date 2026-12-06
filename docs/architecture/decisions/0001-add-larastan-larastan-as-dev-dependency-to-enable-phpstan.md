# 0001. Add larastan/larastan as dev dependency to enable PHPStan analyse gate

- Status: Proposed
- Date: 2026-12-06
- Deciders: mr-vara
- Source: Mission Control decision `695099dc-f862-4e17-90a9-dcd45a40c88f`, answered 2026-12-01

## Context

The publish gate requires every configured check to pass, but the repo lacks phpstan binary; adding larastan is needed but limited by policy against new Composer packages without approval.

## Decision

Approve adding larastan/larastan as require-dev plus phpstan.neon, making the gate real so the PR can be published. Dev-only; endpoint and production deps untouched.

## Consequences

larastan/larastan will be listed in composer.json and composer.lock as a dev dependency; phpstan.neon will be committed; CI's PHPStan gate becomes active and must pass for future PRs.

## Links

- Question: The publish gate requires every configured check to pass, but `vendor/bin/phpstan analyse --no-progress` exits 127: phpstan/larastan is not in this repo's require-dev or composer.lock, so no phpstan binary exists. The repo's own factory CI is designed to skip PHPStan with a warning when the tool is absent, but the build harness refuses to open the PR unless the analyse stage exits 0. The ticket's Limitations explicitly forbid adding new Composer packages, and adding a dependency is an irreversible decision I am not allowed to make on my own. How should I proceed?
- Answer: Approve adding larastan/larastan as require-dev plus phpstan.neon, making the gate real so the PR can be published. Dev-only; endpoint and production deps untouched.
- Ticket: PRESS11-492
