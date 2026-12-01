# Ledger eval v1 for Stake Ledger (#11)

First eval for factory app #11 Stake Ledger, built Dec 1, 2026 under the fleet skill `claude_code_best_practices`, same pattern as the #06 triage eval. Surface under test: ledger math in `app/Services/Leaderboard.php` (standings sort and resolved counts) plus resolution points in `ClaimController::resolve()` and `Point::addPoints()` (Correct +100, False -100, Pending 0, Unresolved -50, owner-editable rules). Every leaderboard view and every resolution runs this logic, so the eval mirrors production.

## How cases were sampled

- Production transcripts: none exist. The app has no recorded live users yet, so this layer is empty and stated plainly.
- Bug reports: none on record for ledger math. Known defects enter as synthetic cases from code reading instead.
- Hand-written: 7 cases from the PRD rule table, PRD seed claims, and the existing PHPUnit suite (`LeaderboardTest`, `ClaimTest`) in `projects/11/PRD.md` and `tests/` (hand-01 to hand-07).
- Synthetic anchored in real code: 13 cases from reading `Leaderboard::standings()`, `ClaimController::resolve()`, `Point::addPoints()`, and `phpunit.xml` (syn-01 to syn-13). Each states why it is hard.

## Review page: every input

Confirm these inputs and expected outputs before any hillclimb. Expected values state intent from the PRD, so a failure marks a code defect, not a grader opinion. Full inputs live in `cases.jsonl`.

| ID | Kind | Input in brief | Expected |
|---|---|---|---|
| hand-01 | standings | LeaderboardTest sort case, 4 users | bob, dave, alice, carol |
| hand-02 | standings | PRD seed claims, 4 users | naomi, den, prism, dvaughn |
| hand-03 | standings | Full tie, different claim dates | earlier claim first |
| hand-04 | standings | 2 resolved late vs 1 resolved early | more resolved first |
| hand-05 | standings | Points only, no claims | 300, 200, 100 |
| hand-06 | points | Resolve correct | +100, correct |
| hand-07 | points | Resolve unresolved | -50, unresolved |
| syn-01 | standings | Dated vs undated tie at 100 | dated first |
| syn-02 | points | Same claim correct then false | -100, false |
| syn-03 | standings | Pending outcome with resolution row | resolved count 0 |
| syn-04 | points | Custom correct rule +50 | +50, correct |
| syn-05 | standings | Negative totals | 0, -50, -100 |
| syn-06 | points | Correct, correct, false | +100, false |
| syn-07 | points | Correct then unknown outcome | +100, correct |
| syn-08 | points | Missing unresolved rule | 0, unresolved |
| syn-09 | standings | Status filter false | false claimant first |
| syn-10 | standings | Deleted claim with resolution | excluded from counts |
| syn-11 | standings | Empty league | empty order |
| syn-12 | points | Resolve pending | 0, pending |
| syn-13 | standings | 3 pending vs 1 resolved tie | resolved first |

## Grader

- Programmatic exact match: order plus resolved counts for standings, points plus status for points cases. Cheapest grader that fits constrained outputs.
- Runner `runner.py` is a faithful port of the PHP logic. Null ordering follows SQLite (test database): NULL first on ASC. Production Postgres sorts NULL last on ASC, so syn-01 also documents a test-versus-prod divergence. Update the port in the same commit as any PHP logic change.
- Split: deterministic shuffle, seed 42. Six test cases held out and unseen by any climber. Freeze the test IDs in `grader.py` before adding cases in later rounds.

## Run

```bash
cd projects/11/evals/ledger-v1
python3 grader.py
```

Outputs: `results.jsonl` (one line per case), `transcripts/` (one file per case), `results.md` (scores with 95 percent Wilson confidence intervals).

## Hillclimb rules for this eval

- Editable surface: resolution counting and points application first, then sort keys. Harness code last.
- One root-cause patch per round. Keep only when train and test both rise. Revert on any regression.
- Never paste test failures into code or prompts. Read train transcripts only.
- Stall after two or three rounds: bucket failures by cause and fix eval defects first.
- Report test against baseline with confidence intervals. Recommend against merging within noise.

## Round log

- Round 1 (Dec 1, 2026, his tap "latest outcome wins"): test split frozen first (hand-05, hand-06, syn-03, syn-07, syn-08, syn-13). Eval harness fix before patching: points cases now group outcomes per claim (`claims: [[...], ...]`), because a flat list could not tell one claim resolved twice from three claims resolved once. Harness fix verified neutral at 17/20. Patch (one root cause: per-resolution-row accounting to per-claim latest-outcome accounting): `ClaimController::resolve()` reverses the previous resolution's points before applying the new outcome; `Leaderboard::standings()` counts distinct claims whose latest resolution outcome is not pending; runner ported to match. Result: 19/20 (95.0%, CI 76.4–99.1%), train 12/14 to 13/14, test 5/6 to 6/6 (CI 61.0–100.0%, n=6 thin), zero regressions. Both-rise rule met, patch kept. Remaining failure syn-01 (null-deadline ordering) is a separate root cause for a later round. PHP verified by read-back only; no PHP runtime on the VM, so the PHPUnit suite did not run. Known edge: reversal uses the current rule value for the previous outcome, so editing rules between two resolutions of one claim reverses at the new value.
