#!/usr/bin/env python3
"""Programmatic grader and baseline runner for the triage eval.

Usage: python3 grader.py

Reads cases.jsonl, runs each case through runner.py, grades exact match
on type and score, writes one JSON line per case to results.jsonl, one
transcript per case to transcripts/, and a summary to results.md.

Split: frozen Dec 1, 2026 for round 2. The original seed-42 shuffle picked
six test cases (TEST_IDS below). They stay held out forever so new cases
can join train without reshuffling test. Every case outside TEST_IDS is
train.
"""

import json
import math
from pathlib import Path

from runner import run_case

HERE = Path(__file__).parent
TEST_IDS = {"hand-05", "syn-01", "syn-05", "syn-09", "syn-10", "syn-15"}


def wilson_interval(passes, total, z=1.96):
    if total == 0:
        return (0.0, 0.0)
    p = passes / total
    denom = 1 + z * z / total
    center = (p + z * z / (2 * total)) / denom
    margin = z * math.sqrt(p * (1 - p) / total + z * z / (4 * total * total)) / denom
    return (max(0.0, center - margin), min(1.0, center + margin))


def main():
    cases = [
        json.loads(line)
        for line in (HERE / "cases.jsonl").read_text().splitlines()
        if line.strip()
    ]
    test_ids = TEST_IDS

    results = []
    for case in cases:
        got = run_case(case)
        passed = (
            got["type"] == case["expected_type"]
            and got["score"] == case["expected_score"]
        )
        results.append(
            {
                "id": case["id"],
                "split": "test" if case["id"] in test_ids else "train",
                "pass": passed,
                "expected_type": case["expected_type"],
                "got_type": got["type"],
                "expected_score": case["expected_score"],
                "got_score": got["score"],
            }
        )
        (HERE / "transcripts" / f"{case['id']}.json").write_text(
            json.dumps({"case": case, "got": got, "pass": passed}, indent=2) + "\n"
        )

    (HERE / "results.jsonl").write_text(
        "".join(json.dumps(r) + "\n" for r in results)
    )

    def stats(rows):
        passes = sum(1 for r in rows if r["pass"])
        low, high = wilson_interval(passes, len(rows))
        return passes, len(rows), low, high

    all_p, all_n, all_lo, all_hi = stats(results)
    train = [r for r in results if r["split"] == "train"]
    test = [r for r in results if r["split"] == "test"]
    tr_p, tr_n, tr_lo, tr_hi = stats(train)
    te_p, te_n, te_lo, te_hi = stats(test)
    failures = [r for r in results if not r["pass"]]

    lines = [
        "# Triage eval v1 baseline results",
        "",
        f"- All: {all_p}/{all_n} ({all_p / all_n:.1%}), 95% CI {all_lo:.1%} to {all_hi:.1%}",
        f"- Train: {tr_p}/{tr_n} ({tr_p / tr_n:.1%}), 95% CI {tr_lo:.1%} to {tr_hi:.1%}",
        f"- Test (held out): {te_p}/{te_n} ({te_p / te_n:.1%}), 95% CI {te_lo:.1%} to {te_hi:.1%}",
        "",
        "## Failures",
        "",
    ]
    if failures:
        for r in failures:
            lines.append(
                f"- {r['id']} ({r['split']}): expected {r['expected_type']}/{r['expected_score']}, got {r['got_type']}/{r['got_score']}"
            )
    else:
        lines.append("- None.")
    lines += [
        "",
        "## Diagnostics",
        "",
        "- Grader: programmatic exact match on type and score. Deterministic, so a second run gives identical verdicts.",
        "- Plumbing: local runner, no network, no timeouts observed.",
        "- Headroom: baseline below 95 percent leaves room to hillclimb on accuracy.",
        "- Held-out test cases stay unseen by the climber. Read only train transcripts when proposing a patch.",
        "",
    ]
    (HERE / "results.md").write_text("\n".join(lines))
    print("\n".join(lines))


if __name__ == "__main__":
    main()
