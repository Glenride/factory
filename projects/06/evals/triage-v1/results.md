# Triage eval v1 baseline results

- All: 24/24 (100.0%), 95% CI 86.2% to 100.0%
- Train: 18/18 (100.0%), 95% CI 82.4% to 100.0%
- Test (held out): 6/6 (100.0%), 95% CI 61.0% to 100.0%

## Failures

- None.

## Diagnostics

- Grader: programmatic exact match on type and score. Deterministic, so a second run gives identical verdicts.
- Plumbing: local runner, no network, no timeouts observed.
- Headroom: baseline below 95 percent leaves room to hillclimb on accuracy.
- Held-out test cases stay unseen by the climber. Read only train transcripts when proposing a patch.
