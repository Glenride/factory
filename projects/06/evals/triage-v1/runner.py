#!/usr/bin/env python3
"""Faithful port of Day-2 Ops triage logic for eval runs.

Ports, line for line in behavior:
- App\\Models\\Issue::classify() in app/Models/Issue.php
- App\\Models\\Issue::computeScore() and normalize()
- App\\Models\\ScoringRule::value() in app/Models/ScoringRule.php

Rule order and values come from the day-one migrations:
- database/migrations/2026_11_22_000006_create_day2_keyword_rules_table.php
- database/migrations/2026_11_22_000007_create_day2_scoring_rules_table.php

No PHP or database is needed. If the PHP logic changes, update this port
in the same commit or the eval grades stale behavior.
"""

KEYWORD_RULES = [
    ("bug", "crash"),
    ("bug", "error"),
    ("bug", "broken"),
    ("bug", "fails"),
    ("bug", "slow"),
    ("bug", "deploy"),
    ("bug", "login"),
    ("bug", "missing"),
    ("bug", "churn"),
    ("improvement", "ux"),
    ("improvement", "copy"),
    ("improvement", "onboarding"),
    ("improvement", "navigation"),
    ("improvement", "polish"),
    ("improvement", "speed"),
    ("improvement", "clarity"),
    ("experiment", "test"),
    ("experiment", "variant"),
    ("experiment", "funnel"),
    ("experiment", "conversion"),
    ("experiment", "retention"),
    ("experiment", "referral"),
]

SCORING_RULES = {
    ("severity", "critical"): 3,
    ("severity", "high"): 2,
    ("severity", "medium"): 1,
    ("severity", "low"): 0,
    ("impact", "revenue"): 3,
    ("impact", "retention"): 2,
    ("impact", "usability"): 1,
    ("impact", "nice-to-have"): 0,
    ("effort", "low"): 0,
    ("effort", "medium"): 1,
    ("effort", "high"): 2,
}


import re


def classify(text):
    text = (text or "").strip().lower()
    best_type = "unclassified"
    best_pos = None
    for rule_type, keyword in KEYWORD_RULES:
        if keyword == "":
            continue
        match = re.search(r"\b" + re.escape(keyword), text)
        if match and (best_pos is None or match.start() < best_pos):
            best_pos = match.start()
            best_type = rule_type
    return best_type


def scoring_value(field, label):
    return SCORING_RULES.get((field, (label or "").strip().lower()), 0)


def run_case(case):
    issue_type = case.get("explicit_type") or classify(
        (case.get("title") or "") + " " + (case.get("notes") or "")
    )
    score = (
        scoring_value("severity", case.get("severity")) * 3
        + scoring_value("impact", case.get("impact")) * 2
        - scoring_value("effort", case.get("effort"))
    )
    return {"type": issue_type, "score": score}
