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

## Sequencing lock — OVERRIDDEN Dec 5, 2026

Original lock: no new public build work until the demand test clears (10 prospects, 3 paid / 14 days). **D'Vaughn overrode it Dec 5, 2026: "I want freebuff to build the app."** Build work below is authorized now. The demand test still runs in parallel as the market gate for launch spend — it no longer gates building.

## Order 01 — Verify current build against PRD v2 (DONE Dec 5, 2026 — commit 4741387)

Read-only + tests. No new features.

1. Boot the app locally in this worktree; confirm root 200 and `/auth/start` 302 → WorkOS (Albert Pass).
2. Run the full test suite (`php artisan test` in `projects/26/`); record pass/fail counts exactly.
3. Verify landing copy matches PRD v2 adopted copy verbatim: "A web page that sounds like a person wrote it." + "I build a one-page site for your one service. No buzzwords. Live in a day. $299." + How it works (4 steps) + "Send me your current page. I'll show you a before/after, free."
4. Verify pricing shows $299 build as the only measured price; no $49 template price anywhere public.
5. Verify Stripe keys wired (test mode ok) and copy-review banned-word scan works end to end on a seed page.
6. Write `projects/26/docs/VERIFICATION-2026-12-05.md`: each check above with PASS/FAIL + evidence (status code, test count, exact copy found). List every gap vs PRD v2 as a numbered fix list. Do not fix gaps in this order — list them only.
7. Commit only that verification file. Short imperative message. Stop.

## Order 02 — BUILD the app (RUNNABLE NOW — authorized Dec 5, 2026)

Build in this order. One commit per numbered item. Run the full suite after each; suite must be green before moving on.

1. **Fix the test runner.** `phpunit.xml` declares `tests/Unit` which does not exist, so `php artisan test` exits 2. Create `tests/Unit/` with at least one real unit test for the banned-word scorer (score counts, replacement mapping), or remove the Unit suite if no unit tests are warranted — prefer creating the test. `php artisan test` must exit 0.
2. **Fix footer tagline drift.** `LandingAndAuthTest:32` expects `Plain Page in a Day — a web page that sounds like a person wrote it.`; the view renders `PlainPage — Plain pages for makers who hate marketing.` from `APP_TAGLINE` / `config/theme.php`. Align the rendered tagline to the PRD v2 line (the test is right, the config is stale). Full suite green after this.
3. **Purge stale $49 references.** README and `.env.example` still advertise the dropped $49 template. Remove/replace every $49/template-price mention in repo docs and config comments so the $299 build is the only price anywhere in the tree. Grep proof: zero `$49` hits in `projects/26/` outside `docs/` history files.
4. **Email capture for the free offer.** PRD v2 ladder gives the template away for an email address, and the free before/after mockup needs a contact path — neither exists. Build: a simple email-capture form on the landing + Plain check result (email field, validate, store in DB with source tag, success state). No external ESP — DB table + admin-visible list is enough. Feature tests for valid save, invalid email rejected, duplicate handled.
5. **Harden the public Plain check** (already live at `/plain-check`): confirm paste → score → highlighted buzzwords with plainer replacements works end to end; add a shareable result (score in URL or copyable summary); handle empty input and very long input gracefully. Reuse the existing banned-word list — never a second list. Tests for score, highlight, empty input.
6. **Wire Stripe + WorkOS from env, no placeholders in code paths.** Read keys only from `.env` (never commit real keys). With test-mode keys present, checkout (`mode: payment`, $299 Build plan) and the Cashier webhook must complete a test purchase end to end. If keys are absent, the app must fail closed with a clear "billing not configured" state — never fake success. Same for WorkOS: real `WORKOS_CLIENT_ID` from env, sign-in callback completes; absent → clear not-configured state. Document every required env var in `.env.example` with where to get it. **Credential inputs owed by D'Vaughn (exact scopes):** Stripe test-mode secret key + publishable key + webhook signing secret (Stripe Dashboard → Developers → API keys / Webhooks; test mode) and a $299 one-time Price ID; WorkOS client ID + API key + redirect URI registered for the preview host (WorkOS Dashboard → Applications → Albert Pass client). Build everything so pasting those values is the only remaining step.
7. **Final verification.** Re-run Order 01 checks 1–5 against the built app; append results to `docs/VERIFICATION-2026-12-05.md` as a dated addendum (do not rewrite Freebuff's original findings). Suite green, root 200, `/auth/start` 302, no $49 anywhere.

Push each commit to `freebuff/plainpage-26` on both remotes (Glenride + deevee3). No merge to main, no deploy.

## Order 03 — Proof byproduct (BLOCKED — needs first paid builds)

Do not start until ≥1 paid build delivered. Wire views + contact-click counts per published page into a simple before/after case-study view (page, clicks over 14 days, owner quote field). No new tracking vendors.

## Rules

- Work only inside `projects/26/`. Never edit another project's folder.
- Preserve formatting; diff contains only the requested change.
- Verify by reading files back before committing. Never report success when a tool failed.
- No push to main, no deploy, no Stripe live keys. Branch `freebuff/plainpage-26` only.
