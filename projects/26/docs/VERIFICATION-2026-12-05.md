# Verification — Order 01 against PRD v2 — 2026-12-05

Scope: read-only verification of the current build against `docs/PRD-ADDENDUM-v2.md` (governs on conflict). No features built, no gaps fixed.

- Branch: `freebuff/plainpage-26`
- Commit verified: `b5de6a8` — Add PlainPage PRD v2, demand test assets, and Freebuff order
- Worktree folder: `projects/26/`
- Runtime: PHP 8.4.23 (static CLI build), Composer 2.11.3, Laravel 12
- Local boot config: `SHARED_DB_ENABLED=false`, `DB_CONNECTION=sqlite`, SQLite file at `database/database.sqlite` (migrations run clean, 8/8)
- Server: `php artisan serve --host=127.0.0.1 --port=8000`

## Summary

| # | Check | Result |
|---|---|---|
| 1 | Boot app; root 200; `/auth/start` 302 → WorkOS (Albert Pass) | PASS |
| 2 | Full test suite (`php artisan test`) | FAIL (runner exits 2; Feature suite 36 passed, 1 failed) |
| 3 | Landing copy matches PRD v2 adopted copy verbatim | PASS |
| 4 | $299 is the only measured price; no $49 anywhere public | PASS (one stale repo doc, see gap 6) |
| 5 | Stripe keys wired (test mode) + banned-word copy review end to end | FAIL (Stripe not configured; copy review passes) |
| 6 | Write this report, commit only this file | PASS |

## Check 1 — Boot and auth redirect: PASS

- `GET /` → **200**, and `GET /pricing` → **200**, `GET /plain-check` → **200**.
- `GET /auth/start` → **302**, `Location: https://api.workos.com/user_management/authorize?client_id=client_albert_pass_client_id&response_type=code&redirect_uri=http%3A%2F%2Flocalhost%3A8000%2Fauthenticate&provider=authkit`.
- The redirect reaches WorkOS AuthKit as required. Caveats recorded as gap 4: the client ID is still the `.env.example` placeholder, so sign-in cannot complete, and `redirect_uri` comes from `APP_URL=http://localhost:8000`.

## Check 2 — Full test suite: FAIL

- `php artisan test` exits **2** without running tests:
  `Test directory ".../projects/26/tests/Unit" not found`
- Cause: `phpunit.xml` declares a `Unit` testsuite pointing at `tests/Unit`, which does not exist in the repo. The documented command in `README.md` is therefore broken as a full-suite command (gap 1).
- Running the Feature suite explicitly: `php artisan test --testsuite=Feature` → exit **1**, **36 passed, 1 failed, 168 assertions**, 1.06s.
- The single failure is copy drift, not a broken flow:
  `Tests\Feature\LandingAndAuthTest > landing page is plain and show…`
  Expected the landing page to contain `Plain Page in a Day — a web page that sounds like a person wrote it.` (asserted at `tests/Feature/LandingAndAuthTest.php:32`); the rendered footer tagline is `PlainPage — Plain pages for makers who hate marketing.` (from `APP_TAGLINE` / `config/theme.php`). See gap 2.
- All other feature areas pass: page flow (9), Plain check (3), rules and copy review (5), settings and build brief (4), view rendering (2), pricing/billing/public-page rendering (4), database/env config (3), remaining landing/auth tests (3).

## Check 3 — Landing copy verbatim: PASS

Fetched rendered HTML from `GET /` and matched every adopted line from PRD v2 exactly:

- `A web page that sounds like a person wrote it.` — found (h1).
- `I build a one-page site for your one service. No buzzwords. Live in a day. $299.` — found.
- How it works, all 4 steps found verbatim:
  1. `Send me a few lines about your service.`
  2. `I send a plain draft, plus a list of the words I cut and why.`
  3. `You fix any facts I got wrong.`
  4. `The page goes live. You also get the HTML file, so you can host it anywhere.`
- `Send me your current page. I'll show you a before/after, free.` — found (final CTA).
- The PRD v2 lede `Your site looks like everyone else's, and visitors can tell. I cut the hype, say what you sell and what it costs, and put your email where they can find it.` is present, plus the v2 promise line `Visitors believe you in ten seconds.`

## Check 4 — Pricing: PASS

- Rendered `/` contains `$299` ×3 and `$0` ×1; rendered `/pricing` contains `$299` ×2 and `$0` ×1.
- Neither rendered public page contains `$49` or `Template` (0 occurrences of each).
- Database (`am_billing_plans`) confirms the v2 ladder: `Free | 0 | active`, `Template | 0 | inactive`, `Build | 29900 | active`. The Template row is deactivated and zeroed by `2026_12_03_000001_plainpage_ladder_v2.php`, so it cannot be sold or displayed.
- Stale non-public references remain in repo docs/config (gaps 6–7); none are served to visitors.

## Check 5 — Stripe wiring and banned-word copy review: FAIL

Stripe wiring exists but is not configured, so it could not be verified end to end:

- Route present: `POST stripe/webhook` (`cashier.webhook`) and `GET|HEAD stripe/payment/{id}`; `bootstrap/app.php` exempts `stripe/webhook` from CSRF.
- `app/Providers/AppServiceProvider.php` listens for `WebhookReceived` (lines 26, 33) and writes `am_stripe_events` / `am_subscriptions`.
- `BillingController::subscribe` creates a Stripe Checkout session with `'mode' => 'payment'` for the selected plan, and honestly refuses checkout when keys or price IDs are placeholders.
- However, `.env` (copied from `.env.example`) holds only placeholders: `STRIPE_KEY=pk_test_your_publishable_key`, `STRIPE_SECRET=sk_test_...` placeholder, `STRIPE_WEBHOOK_SECRET=whsec_...` placeholder, `STRIPE_PRICE_BUILD=price_your_build_price_id`, `STRIPE_PRICE_TEMPLATE=price_your_template_price_id`. With no real test-mode keys, no checkout session and no webhook delivery could be exercised. Gap 3.

Banned-word copy review (the part of check 5 that is testable) **passes**:

- Rules seeded from the PRD: **14 banned**, **9 allowed** (`revolutionary, game-changing, unlock, scale, optimize, AI-powered, platform, solution, funnel, growth, conversion, branding, premium, cutting-edge`).
- `Tests\Feature\RuleAndCopyReviewTest` passes end to end through the HTTP routes: `test_copy_review_flags_banned_words_and_replace_fixes_them` posts `pages.copy-review`, asserts ≥3 flags on the title, then posts `pages.replace` and asserts the word is replaced; `test_rule_changes_are_used_by_the_editor_live` proves rule edits change the scan. The paid-plan gate and guest gate are also tested.
- The PRD v2 adopted sales copy scanned with the app's own banned list returns **0 hits**.
- The full rendered landing page returns **14 hits**, all from the deliberate `Before — 14 buzzwords` example panel (one hit per banned word, each marked). The surrounding sales copy is clean, so this is intended demonstration copy, not a landing-copy violation.

## Gaps vs PRD v2 — numbered fix list (not fixed in this order)

1. **`php artisan test` is broken as documented.** `phpunit.xml` declares a `tests/Unit` suite but `tests/Unit` does not exist; the command exits 2 and runs nothing. Either add the directory (with a placeholder test) or remove the Unit testsuite from `phpunit.xml`.
2. **Failing landing test / footer tagline drift.** `tests/Feature/LandingAndAuthTest.php:32` expects `Plain Page in a Day — a web page that sounds like a person wrote it.`; the footer renders `PlainPage — Plain pages for makers who hate marketing.` Decide which is canonical per PRD v2 and align `config/theme.php` (`APP_TAGLINE`) or the test.
3. **Stripe is not configured for any real test-mode run.** All keys, the webhook secret, and both Price IDs are placeholders, so checkout and webhook delivery are unverified. Set real `pk_test_`/`sk_test_` keys, a `whsec_` signing secret, and real `price_` IDs for the $299 Build.
4. **WorkOS sign-in cannot complete.** `WORKOS_CLIENT_ID=client_albert_pass_client_id` and the API key are placeholders; `/auth/start` redirects to WorkOS but authentication will fail. Needs the shared Albert Pass client ID/API key and this app's callback registered under it.
5. **Sequencing lock broken: the free public Plain check ships already.** `/plain-check` (GET + POST), `PlainCheckController`, `plain-check.blade.php`, and the landing front-door section are live, while PRD Addendum v2 says the public tool is built only after the demand test passes (Order 02 is BLOCKED). The landing copy swap and before/after sections are likewise ahead of that gate. Flag for D'Vaughn; do not extend while blocked.
6. **`README.md` still advertises the dropped $49 template.** Line 8: `Stripe one-time plans (Template $49, Build $299)` contradicts v2's ladder; the README is public repo copy.
7. **`.env.example` still documents the dropped $49 template.** Line 70 comment `Template $49 one-time, Build $299 one-time` and `STRIPE_PRICE_TEMPLATE` remain; v2 folds the template into the $299 build (given away for an email address or included), so the template price config is dead weight.
8. **No email-capture path for the free template.** v2 says the $49 template becomes "given away for an email address, or folded into the build"; only the fold-in exists today. No email capture is built (correctly not built while the demand test is pending; record as a v2 delta).

## Not verified

- Sign-in callback, dashboard, billing checkout, and Stripe webhook delivery against live/test external services (placeholder credentials, no accounts/keys in this environment).
- Shared Postgres mode (`SHARED_DB_ENABLED=true`); verification ran disconnected on SQLite as the kit supports.
- Visual/browser review of the pages; checks were HTTP status, rendered-HTML string matching, database rows, and the PHP test suite.

---

# Addendum — Order 02 build verification (2026-12-05, later the same day)

Order 02 items 1–7 were built on `freebuff/plainpage-26` after D'Vaughn overrode the sequencing lock. This addendum re-runs the Order 01 checks against the built app; the original findings above are unchanged. Item-6 commit: `28e5f21`; this addendum is the item-7 commit.

| # | Check | Result |
|---|---|---|
| 1 | Boot; root 200; `/auth/start` 302 → WorkOS | PASS |
| 2 | Full test suite green | PASS — 59 passed (244 assertions), exit 0 |
| 3 | Landing copy matches PRD v2 verbatim | PASS |
| 4 | $299 only measured price; no $49 public | PASS — zero `$49`/`Template` on `/` and `/pricing` |
| 5 | Stripe wired + copy review end to end | PARTIAL — copy review PASS; live Stripe purchase still blocked on owed keys (fails closed) |

## Check 1 — boot and auth: PASS

- `GET /` → 200, `/pricing` → 200, `/plain-check` → 200.
- `GET /auth/start` → 302, `Location: https://api.workos.com/user_management/authorize?...provider=authkit`.
- Sign-in now fails closed only when `WORKOS_CLIENT_ID`/`WORKOS_API_KEY` are absent — with values present (placeholders included) it still redirects to WorkOS, so this check holds.

## Check 2 — suite: PASS

- `php artisan test` → **59 passed (244 assertions)**, exit **0** (Order 01: exit 2, then 36 passed / 1 failed).
- New coverage: 5 scorer unit tests, 6 email-capture tests, 6 Plain check hardening tests, 5 provider-configuration tests.

## Check 3 — landing copy: PASS

- All PRD v2 adopted lines still match verbatim; the footer now renders `PlainPage — Plain Page in a Day — a web page that sounds like a person wrote it.` (previously the pre-v2 tagline).

## Check 4 — pricing: PASS

- `/pricing` renders `$299` ×2 and `$0` ×1. `/` and `/pricing` contain zero `$49` and zero `Template`.
- `grep -F '$49'` over `app config resources routes README.md .env.example` → **ZERO**. Remaining mentions in the tree are the superseded original `PRD.md`, the order file that names the purge, and migration history comments.
- Build checkout price is now resolved from `STRIPE_PRICE_BUILD` at request time (not a migration-time snapshot), so pasting a real price ID needs no re-migrate.

## Check 5 — Stripe and copy review: PARTIAL

- Copy review and the shared banned-word scorer: PASS. 14 banned / 9 allowed rules; the scorer unit tests cover counts, mapping, fallback, clean text, and escaping; the editor copy-review/replace feature tests still pass.
- Plain check: PASS end to end — score, highlights, plainer replacements, empty input rejected with `Paste your page text first.`, over-limit rejected with `That is a lot of text. Paste up to 10,000 characters.`, share page 200 (`My page scored 9 buzzwords.`), copyable summary on the result.
- Email capture: PASS — landing and Plain check both render the form; valid save, source tagging, invalid rejection, and duplicate handling covered by tests; captures listed on the dashboard.
- Stripe test purchase: **not run**. No real test-mode keys exist in this environment. Fail-closed is verified: `/billing` shows `Billing isn't set up yet.`, `Subscribe` is absent, checkout refuses without keys/Price ID, and an unsigned `POST /stripe/webhook` returns 403.

## Gap list status after Order 02

1. Test runner — **closed** (`tests/Unit/` with 5 real scorer tests).
2. Footer tagline drift — **closed** (`APP_TAGLINE` aligned to the PRD v2 line).
3. Stale $49 docs/config — **closed** in README, `.env.example`, and `config/services.php`; only the superseded `PRD.md`, the order file, and migration history still mention it.
4. WorkOS credentials — **still owed** by D'Vaughn; fail-closed state verified, live callback not run.
5. Stripe test-mode keys + $299 Price ID + webhook secret — **still owed** by D'Vaughn; fail-closed state verified, test purchase not run.
8. Email capture — **closed**.

## Not verified in this addendum

- A real Stripe test purchase and webhook delivery, and a real WorkOS sign-in callback: both require the owed credentials, which were not present and were not committed.
- Visual/browser review; this pass used HTTP status, rendered HTML, database rows, and the PHP test suite.
