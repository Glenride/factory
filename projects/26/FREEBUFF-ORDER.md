# Freebuff Order — #26 PlainPage ("Plain Page in a Day")

Worktree: `factory-plainpage-freebuff` · Branch: `freebuff/plainpage-26` · Base: `b96893d`
Run Freebuff from inside this worktree folder only. Verify `pwd` and `git branch --show-current` before any edit — Freebuff's default cwd can be the live folder.

## Read first (in this tree)

1. `projects/26/PRD.md` — original Naomi PRD (Nov 21, 2026)
2. `projects/26/docs/PRD-ADDENDUM-v2.md` — **governs on conflict** (Dec 3, 2026, D'Vaughn's redesign)
3. `projects/26/docs/DEMAND-TEST-ASSETS.md` — held outreach templates + teardown script
4. `projects/26/docs/TRIAGE-RANKED-REPORT.md` — Dec 3 triage: #26 ranked #1 of 41, composite 3.50, only clear survivor
5. `AGENTS.md` at repo root — factory delivery rules (work only inside `projects/26/`)

## The offer (locked, PRD v2)

- **Who:** solo consultants/freelancers selling one service whose site looks AI-built.
- **Promise:** "Visitors believe you in ten seconds." Trust/replies lead; plain voice is the delivery.
- **Offer:** Plain Page in a Day — one page, one service, banned-word method, live at a real URL + HTML file. **$299 once**, one round of fact corrections.
- **Ladder:** Free Plain check + before/after mockup → $299 build (only measured price) → First Build $2,500+ at delivery. $49 template dropped as a price.
- **Delivery standard:** <90 minutes founder/agent time per build. Builds routinely >3 hours = kill signal.
- **Live preview:** https://homelab.tail22a20c.ts.net:8926 (port 8926)

## Sequencing lock (do not break)

No new public build work until the demand test clears. The free public "Plain check" is tested by hand first (before/after mockups). Demand test: 10 named solo consultants/freelancers, free mockup + $299 Stripe offer, 7-day window. Pass bar: 3 paid builds in 14 days, ≥1 from a stranger, each delivered <90 min. Kill: 20 offers → 0 paid, or first 3 builds each >3 hours.

## Order 01 — Verify current build against PRD v2 (RUNNABLE NOW)

Read-only + tests. No new features.

1. Boot the app locally in this worktree; confirm root 200 and `/auth/start` 302 → WorkOS (Albert Pass).
2. Run the full test suite (`php artisan test` in `projects/26/`); record pass/fail counts exactly.
3. Verify landing copy matches PRD v2 adopted copy verbatim: "A web page that sounds like a person wrote it." + "I build a one-page site for your one service. No buzzwords. Live in a day. $299." + How it works (4 steps) + "Send me your current page. I'll show you a before/after, free."
4. Verify pricing shows $299 build as the only measured price; no $49 template price anywhere public.
5. Verify Stripe keys wired (test mode ok) and copy-review banned-word scan works end to end on a seed page.
6. Write `projects/26/docs/VERIFICATION-2026-12-05.md`: each check above with PASS/FAIL + evidence (status code, test count, exact copy found). List every gap vs PRD v2 as a numbered fix list. Do not fix gaps in this order — list them only.
7. Commit only that verification file. Short imperative message. Stop.

## Order 02 — Public Plain check tool (BLOCKED — demand test must pass first)

Do not start until D'Vaughn confirms the demand test passed (3 paid / 14 days).

When unblocked: free, no-sign-in page — paste page text → buzzword score + highlighted buzzwords with plainer replacements + shareable result. Reuse the existing copy-review banned-word list; do not invent a second list. Thin page (hero = headline + one line + CTA). Tests for score, highlight, and empty-input edge case.

## Order 03 — Proof byproduct (BLOCKED — needs first paid builds)

Do not start until ≥1 paid build delivered. Wire views + contact-click counts per published page into a simple before/after case-study view (page, clicks over 14 days, owner quote field). No new tracking vendors.

## Rules

- Work only inside `projects/26/`. Never edit another project's folder.
- Preserve formatting; diff contains only the requested change.
- Verify by reading files back before committing. Never report success when a tool failed.
- No push to main, no deploy, no Stripe live keys. Branch `freebuff/plainpage-26` only.
