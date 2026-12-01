# Triage eval v1 baseline results

- All: 19/20 (95.0%), 95% CI 76.4% to 99.1%
- Train: 14/14 (100.0%), 95% CI 78.5% to 100.0%
- Test (held out): 5/6 (83.3%), 95% CI 43.6% to 97.0%

## Failures

- syn-05 (test): expected improvement/4, got bug/4

## Diagnostics

- Grader: programmatic exact match on type and score. Deterministic, so a second run gives identical verdicts.
- Plumbing: local runner, no network, no timeouts observed.
- Headroom: baseline below 95 percent leaves room to hillclimb on accuracy.
- Held-out test cases stay unseen by the climber. Read only train transcripts when proposing a patch.
