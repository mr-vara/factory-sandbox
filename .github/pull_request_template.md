<!--
Title: start with the Jira key, e.g. "HIVE-123: Keep only error entries in Telescope".
factory/jira-link fails if the PR does not reference an existing Jira ticket.
-->

## Jira

HIVE-

## Intent

<!-- One or two sentences: why this change exists. Copy or paraphrase the ticket's statement of intent. -->

## What changed

<!-- The meaningful changes, not a file list. Call out anything a reviewer could miss. -->

-

## Proof

<!-- Every PR carries evidence that it does what the intent says. Delete the rows that do not apply. -->

- [ ] **Tests:** new/updated tests map to the ticket's Given/When/Then acceptance criteria
  <!-- paste the relevant test output or link the CI run -->
- [ ] **Screenshots:** before / after for any UI change
- [ ] **Numbers:** before / after for performance, cost, size or query-count changes
- [ ] Coverage did not drop (`factory/coverage` is green)

## Risk and reversibility

- **Reversible?** yes / no <!-- can this be undone by reverting the PR alone? -->
- **Touches:** <!-- none, or: migration on a large table / auth / billing / public API / infrastructure / new dependency -->
- **Rollback plan:** <!-- how to undo it if it goes wrong after deploy -->
- **Decisions taken:** <!-- reversible choices you (or the AI) made without asking, so reviewers can challenge them -->
