# Orbi Factory Triage — Final Ranked Report (Dec 3, 2026)

Pipeline: Stage 0 mechanical audit → Stage 1 economic one-pagers → Stage 2 cited evidence → Stage 3 scoring → Stage 4 cluster + forced rank → red-team pass on top 10 → Stage 5 drafts (held for approval). Spec: factory-triage-pipeline.md. Naomi's PRDs treated as claims throughout; every market claim tagged fact/inference/guess in the one-pager files.

## Stage 0 outcome

**28 pass, 13 fail** (detail: stage0-audit.md; raw data: stage0-http.tsv, prd-claims.txt).

- **Fail (fix-or-park, not scored):** 01–04 static prototypes (serves dead, 502; PRDs name no buyer/price), 05 (superseded, no preview), 07/09/10/30/33/34 (no live preview), 31 AdLoop (HTTP 500 — live Nov 30, since broken), 37 UndoLedger (Stripe NOT WIRED — one-line fix).
- **Pass with disclosed UNVERIFIED flags:** all 28 passers have Stripe keys wired and boot + Albert Pass auth verified live (root 200, /auth/start 302 → WorkOS). Stripe checkout completion and core-feature end-to-end were NOT exercised (behind auth; no test account used) — marked UNVERIFIED, never faked.

## Ranked survivors (Stage 4, ~8)

| Rank | App | Composite | Kill flags | Confidence | Next cheapest test | Verdict |
|---|---|---|---|---|---|---|
| 1 | #26 PlainPage | 3.50 | none | med | Offer $299 build to 10 named indie makers w/ before-after mockups + Stripe link; pass ≥3 paid in 7d | Only app selling into a market that already pays ($300–$1,500 freelance one-pagers). Sell the build; template is a lead magnet. |
| 2 | #35 Third Place Commons | 2.80 | none formal | med | Attend 5 Cincinnati club nights, pitch hosts $25/mo in person; pass ≥2 pay/sign pilot | Buyer demonstrably pays ~$25/mo for similar — but for an audience this app doesn't have yet. |
| 3 | #28 OwnPack | 2.80 | none formal; BLOCKING: no software specified | med | Name the 3 tools first; then $49 pilot fake-door to r/selfhosted/Indie Hackers; pass ≥5 paid / 500 visits | Real wedge, currently a cash register with nothing on the shelf. |
| 4 | #23 CareLoop | 2.70 | none | med | Free setup for 10 families in caregiver FB groups; pass ≥5 pay after 14d trial | Best of a weak cluster; free Lotsa/CaringBridge is the wall. |
| 5 | #32 SignalTeardown | 2.50 | borderline K3 | med | 20 hand-made teardowns to Shopify stores; pass ≥3 replies + 1 paid $49 batch | Best thesis, weakest product — manual service only, not $49 SaaS vs Apollo/Clay. |
| 6 | #19 Hookline Review | 2.50 | conditional K2 + legal risk | med | Secure credentialed reviewer, then $150 offer to 20 SMB operators; pass ≥3 paid or 5 calls in 7d | Only real WTP in agent-ops, but a licensed-services business Glenride can't staff today. |
| 7 | #18 Quiet Den | 2.35 | WTP-weak | med | Ask 10 hosts: pay $9/mo vs free group? pass ≥3 yes with payment method | $9/mo room competing with free rooms everyone already has. |
| 8 | #06 Day-2 Ops | 2.35 | borderline K1 | med | Demo post in Indie Hackers/r/SaaS + $49 Stripe link; pass ≥3 paid in 7d | Free Linear/GitHub already do this with integrations. |

## Hard kills (scored apps eliminated regardless of composite)

- **K1 — no buyer pays for anything similar today:** #11 Stake Ledger (Manifold/Metaculus free), #13 Rampwork (no paid substitute), #14 One Confident Pick, #24 Stumble Deck (StumbleUpon died free at 40M users), #36 Second Act Engine (automated plan), #38 Hangover Ledger (logging), #41 OwnPath.
- **K2 — price below cost to serve:** #14 ($5 human pick), #16 Dock Decision ($49/season + manual review), #20 SprintLoop ($29/mo weekly review), #27 HoldKeeper ($5 human call), #40 Tether (human review ≥ $15), #19 conditional (attorney cost).
- **K3 — no channel to first 10:** #08, #12, #13, #15, #16, #17 (named buyer "Clarity Assistant" unverified), #20, #21, #36, #38, #39, #40, #41.
- **No audience to sell (K1 variant):** #22 Handmade Cincinnati, #29 OnlyHere Cincinnati. **Wrong job / unverified buyer:** #25 Hearthline.

## Positioning angles (not standalone bets)

- **#08 Bruise to Brief** → content angle for #13 Rampwork / First Build (career-transition hook).
- **#21 Handmark** → trust-badge angle (Etsy already collects the anti-AI premium).
- **#41 OwnPath** → narrative wrapper for #28 OwnPack ("own something again").
- **#17 WarmSignal** (2.30, K3) → killed as app, retained as a First Build consulting asset (generic AI audits get paid $500–$3k).

## Red-team summary (top 10 — full cases: red-team.md)

- **#26 PlainPage:** $299 founder-hours service vs Carrd $19/yr; no moat; funnel must refill forever.
- **#35 Third Place Commons:** $25/mo for a badge with 0 audience while Heylo/Meetup/Eventbrite give chat+dues+discovery free.
- **#28 OwnPack:** $99 licenses to unspecified software vs free Obsidian local-first; support cost, zero recurring revenue.
- **#23 CareLoop:** $12/mo above CircleCare $6.99 while Lotsa/CaringBridge free; payer must onboard siblings who won't join.
- **#19 Hookline Review:** WTP is for licensed attorneys ($300–$608); non-lawyer sign-off at $150 loses money if a real attorney does it.
- **#32 SignalTeardown:** Apollo's price for 3 URL rules, no contacts/enrichment/sending — loses side-by-side.
- **#06 Day-2 Ops:** $49 manual CSV vs free Linear/GitHub; ~$2k ceiling, no day-2 revenue.
- **#18 Quiet Den:** $9/mo to non-monetizing hosts who already have free rooms; no revenue line to pay from.
- **#17 WarmSignal:** $374.50 audit addressed to a buyer that could not be verified to exist.
- **#20 SprintLoop:** $29/mo weekly-review loses money vs free ChatGPT plans and $11.99 Udemy with credentials.

## Stage 5

Drafts for the top 8 (prospect sources, outreach scripts, fake-door checks, pre-set pass bars) are in **stage5-drafts.md — AWAITING HIS APPROVAL. Nothing has been sent or published.** Recommended first test if only one runs: #26 PlainPage, then #32 SignalTeardown (cheapest, no preconditions).

## File index (all in ~/workspace/your_files/factory-triage/)

- factory-triage-pipeline.md — the spec
- stage0-audit.md + stage0-http.tsv + prd-claims.txt — Stage 0
- onepagers-irl.md / onepagers-trust.md / onepagers-agentops.md / onepagers-personal.md / onepagers-career.md — Stages 1–3 (evidence tables with sources)
- scores-*.csv (per cluster) + **scoring.csv** (all 41, ranked)
- stage4-ranking.md — clusters, pairwise, survivors
- red-team.md — kill cases for top 10
- stage5-drafts.md — demand-test drafts, held for approval
- onepager-brief.md — worker brief (method record)

## Bottom line

The plans claimed 41 viable businesses. The evidence supports **one clear survivor (#26 PlainPage, 3.50)**, two conditional ones (#35, #28), and a ranked tail of five more worth a cheap market test each. The dominant failure mode is not build quality — it's distribution: personas treated as channels, human labor priced as free, and paid unlocks with no paid substitute. The scores are claims tested against evidence; Stage 5 market tests make the final call. Re-run monthly with test data.
