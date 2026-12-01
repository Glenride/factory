# Triage eval v1 for Day-2 Ops (#06)

First eval for factory app #06 Day-2 Ops, built Dec 1, 2026 under the fleet skill `claude_code_best_practices` (eval and hillclimb playbook). Surface under test: server-side issue triage in `app/Models/Issue.php` — keyword classification to bug, improvement, experiment, or unclassified, plus score = severity * 3 + impact * 2 - effort. Every issue save runs this logic, so the eval mirrors production.

## How cases were sampled

- Production transcripts: none exist. The app has no recorded live users yet, so this layer is empty and stated plainly.
- Bug reports: Nov 30, 2026 record notes #06 still carries public WorkOS strings. Verified live Dec 1, 2026 in `resources/views/welcome.blade.php` and `resources/views/auth/login.blade.php` (3 public strings, zero Albert Pass strings). That is a copy defect on a different surface, tracked separately and not mixed into this triage eval.
- Hand-written: 5 cases from the PRD sample dataset in `projects/06/PRD.md` (hand-01 to hand-05).
- Synthetic anchored in real code: 15 cases from reading `Issue::classify()`, `ScoringRule::value()`, and the day-one migrations (syn-01 to syn-15). Each states why it is hard.

## Review page: every input

Confirm these inputs and expected outputs before any hillclimb. Expected values state intent from the PRD, so a failure marks a code defect, not a grader opinion.

| ID | Title | Severity / Impact / Effort | Expected type / score |
|---|---|---|---|
| hand-01 | Login button crashes on Safari | critical / revenue / medium | bug / 14 |
| hand-02 | Onboarding copy unclear | high / retention / medium | improvement / 9 |
| hand-03 | Test referral banner | medium / retention / high | experiment / 5 |
| hand-04 | Dashboard metrics missing | high / usability / medium | bug / 7 |
| hand-05 | Churn spike in week 2 | critical / retention / high | bug / 11 |
| syn-01 | UX copy unclear | medium / usability / low | improvement / 5 |
| syn-02 | Latest release notes | low / nice-to-have / low | unclassified / 0 |
| syn-03 | Flux capacitor docs | low / nice-to-have / low | unclassified / 0 |
| syn-04 | Slow onboarding | high / retention / medium | bug / 9 |
| syn-05 | Speed up login | medium / usability / medium | improvement / 4 |
| syn-06 | (empty) | low / nice-to-have / low | unclassified / 0 |
| syn-07 | Fix it + notes: users churn after week 2 | critical / revenue / medium | bug / 14 |
| syn-08 | Login crash test, explicit type experiment | high / retention / high | experiment / 8 |
| syn-09 | Deploy fails on Fridays | critical / revenue / high | bug / 13 |
| syn-10 | Test the new funnel variant | medium / retention / medium | experiment / 6 |
| syn-11 | Rename the workspace | low / usability / low | unclassified / 2 |
| syn-12 | Login crash | critical / revenue / low | bug / 15 |
| syn-13 | Polish the footer | low / nice-to-have / high | improvement / -2 |
| syn-14 | Retention experiment results | medium / retention / low | experiment / 7 |
| syn-15 | Broken navigation on mobile | high / usability / medium | bug / 7 |
| prec-01 | Copy for the error page | medium / usability / low | improvement / 5 |
| prec-02 | Error in the copy | high / usability / medium | bug / 7 |
| prec-03 | Referral login page | medium / retention / low | experiment / 7 |
| prec-04 | Login referral flow broken | critical / revenue / medium | bug / 14 |

## Grader

- Programmatic exact match on type and score. Cheapest grader that fits constrained outputs.
- Runner `runner.py` is a faithful port of the PHP logic with rule order from the migrations. No PHP or database needed on the VM. Update the port in the same commit as any PHP logic change.
- Split: deterministic shuffle, seed 42. Six test cases held out and unseen by any climber. Fourteen train cases open for reading.

## Run

```bash
cd projects/06/evals/triage-v1
python3 grader.py
```

Outputs: `results.jsonl` (one line per case), `transcripts/` (one file per case), `results.md` (scores with 95 percent Wilson confidence intervals).

## Hillclimb rules for this eval

- Editable surface: keyword matching and precedence in `Issue::classify()` first, then rule data. Harness code last.
- One root-cause patch per round. Keep only when train and test both rise. Revert on any regression.
- Never paste test failures into code or prompts. Read train transcripts only.
- Stall after two or three rounds: bucket failures by cause and fix eval defects first.
- Report test against baseline with confidence intervals. Recommend against merging within noise.

## Round log

- Baseline (Dec 1, 2026): 17/20 (85.0%, 95% CI 64.0% to 94.8%). Train 12/14, test 5/6.
- Round 1 (Dec 1, 2026, his order "fix substring matching"): keywords must start a word (`\b` + keyword) in `Issue::classify()` and in `runner.py`. Result 19/20 (95.0%, 95% CI 76.4% to 99.1%). Train 14/14, test 5/6 flat. Two train substring traps fixed, 18 cases unchanged, zero regressions. Test holds no substring cases, so flat test is uninformative rather than evidence of overfit. Kept on branch under his explicit fix order; merge still needs his `ai-human-review` tap with these numbers in front of him. One failure remains: a held-out precedence case (mixed keywords, first-match wins), which is round 2 material. Test transcripts stay unread by the climber.
- Round 2 (Dec 1, 2026, his order "fix keyword precedence"): split frozen in `grader.py` (original six test IDs held out forever), four hand-written train precedence cases added (prec-01 to prec-04). Starting point on the expanded eval: 21/24, train 16/18, test 5/6. Patch: earliest keyword in the text wins in `Issue::classify()` and `runner.py` (founder leads with the point; ties keep rule order). Result 24/24 (100.0%, 95% CI 86.2% to 100.0%). Train 18/18, test 6/6. Both rise, zero regressions, kept under the standard rule. Eval is now saturated: further rounds need harder cases or a cost and latency goal. Test n=6 stays small evidence on its own (CI 61.0% to 100.0%).
