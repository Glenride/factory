# Ledger eval v1 baseline results

- All: 17/20 (85.0%), 95% CI 64.0% to 94.8%
- Train: 12/14 (85.7%), 95% CI 60.1% to 96.0%
- Test (held out): 5/6 (83.3%), 95% CI 43.6% to 97.0%
- Test IDs: hand-05, hand-06, syn-03, syn-07, syn-08, syn-13

## Failures

- syn-01 (train, standings): got {"order": ["undated", "dated"], "resolved": {"undated": 0, "dated": 0}}
- syn-02 (train, points): got {"points": 0, "status": "false"}
- syn-03 (test, standings): got {"order": ["b", "a"], "resolved": {"b": 1, "a": 1}}

## Diagnostics

- Grader: programmatic exact match. Deterministic, so a second run gives identical verdicts.
- Plumbing: local runner, no network, no timeouts observed.
- Headroom: baseline below 95 percent leaves room to hillclimb on accuracy.
- Held-out test cases stay unseen by the climber. Read only train transcripts when proposing a patch.
