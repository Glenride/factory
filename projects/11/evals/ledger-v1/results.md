# Ledger eval v1 baseline results

- All: 19/20 (95.0%), 95% CI 76.4% to 99.1%
- Train: 13/14 (92.9%), 95% CI 68.5% to 98.7%
- Test (held out): 6/6 (100.0%), 95% CI 61.0% to 100.0%
- Test IDs: hand-05, hand-06, syn-03, syn-07, syn-08, syn-13

## Failures

- syn-01 (train, standings): got {"order": ["undated", "dated"], "resolved": {"undated": 0, "dated": 0}}

## Diagnostics

- Grader: programmatic exact match. Deterministic, so a second run gives identical verdicts.
- Plumbing: local runner, no network, no timeouts observed.
- Headroom: baseline below 95 percent leaves room to hillclimb on accuracy.
- Held-out test cases stay unseen by the climber. Read only train transcripts when proposing a patch.
