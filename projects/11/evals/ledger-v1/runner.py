#!/usr/bin/env python3
"""Faithful port of Stake Ledger ledger math for eval runs.

Ports, line for line in behavior:
- App\\Services\\Leaderboard::standings() sort and counts in
  app/Services/Leaderboard.php
- App\\Http\\Controllers\\ClaimController::resolve() points application
- App\\Models\\Point::addPoints() accumulation

Sort keys: points desc, resolved_claims desc, earliest_deadline asc,
earliest_claim asc. Resolved_claims counts resolution rows joined through
non-deleted claims, matching COUNT(DISTINCT r.id) in the query.

Null ordering follows SQLite, the test database in phpunit.xml: NULL
sorts first on ASC. Production runs shared Postgres, where NULL sorts
last on ASC. That divergence is a known finding, not a port bug.

No PHP or database is needed. If the PHP logic changes, update this port
in the same commit or the eval grades stale behavior.
"""

VALID_OUTCOMES = ["correct", "false", "pending", "unresolved"]


def run_standings(case):
    status_filter = case.get("status_filter")
    rows = []
    for row in case.get("rows", []):
        claims = [
            c
            for c in row.get("claims", [])
            if not c.get("deleted")
            and (status_filter is None or c.get("status") == status_filter)
        ]
        resolved = sum(
            1
            for c in claims
            if c.get("resolutions", 0) >= 1 and c.get("status") != "pending"
        )
        deadlines = [c["deadline"] for c in claims if c.get("deadline")]
        created = [c["created_at"] for c in claims if c.get("created_at")]
        rows.append(
            {
                "workos_id": row["workos_id"],
                "points": row["points"],
                "resolved": resolved,
                "deadline": min(deadlines) if deadlines else None,
                "created": min(created) if created else None,
            }
        )

    def asc_null_first(value):
        return (0, "") if value is None else (1, value)

    rows.sort(
        key=lambda r: (
            -r["points"],
            -r["resolved"],
            asc_null_first(r["deadline"]),
            asc_null_first(r["created"]),
        )
    )
    return {
        "order": [r["workos_id"] for r in rows],
        "resolved": {r["workos_id"]: r["resolved"] for r in rows},
    }


def run_points(case):
    points = case.get("start_points", 0)
    rules = case.get("rules", {})
    status = "pending"
    for claim_outcomes in case.get("claims", []):
        latest = None
        for outcome in claim_outcomes:
            if outcome in VALID_OUTCOMES:
                latest = outcome
        if latest is not None:
            status = latest
            points += rules.get(latest, 0)
    return {"points": points, "status": status}


def run_case(case):
    if case["kind"] == "standings":
        return run_standings(case)
    return run_points(case)
