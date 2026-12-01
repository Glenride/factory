# Triage eval v1 baseline results

- All: 17/20 (85.0%), 95% CI 64.0% to 94.8%
- Train: 12/14 (85.7%), 95% CI 60.1% to 96.0%
- Test (held out): 5/6 (83.3%), 95% CI 43.6% to 97.0%

## Failures

- syn-02 (train): expected unclassified/0, got experiment/0
- syn-03 (train): expected unclassified/0, got improvement/0
- syn-05 (test): expected improvement/4, got bug/4

## Diagnostics

- Grader: programmatic exact match on type and score. Deterministic, so a second run gives identical verdicts.
- Plumbing: local runner, no network, no timeouts observed.
- Headroom: baseline below 95 percent leaves room to hillclimb on accuracy.
- Held-out test cases stay unseen by the climber. Read only train transcripts when proposing a patch.
