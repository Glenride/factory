# PRD — #40 Keeping marriages alive

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The thesis is viable as a non-clinical couple check-in app, not therapy. Scope narrowed to check-ins, rule-based suggestions, summaries, and a Stripe pilot.

Source thesis: "build for keeping marriages alive. Couples are stretched thin with work, kids, and money, and traditional therapy is $250 an hour with a waitlist. Anything that actually saves relationships is priceless."

Problem: Marriages are under pressure from time, money, parenting, work, and unresolved conflict. Couples need low-cost early detection before issues become fights.

User: Maya, 34, nurse, married, two kids, 12-hour shifts. Jordan, 36, logistics manager, married, two kids, evening work. They need a low-cost way to notice tension before it becomes a fight.

Core loop: Each partner submits a daily check-in; the app applies stored rules; the couple completes a suggested action; the app generates a weekly summary and a paid monthly reviewed summary.

## App pages

- Landing: explains the product, shows pricing, and has a "Sign in with Albert Pass" button that redirects to WorkOS and returns to the dashboard.
- Sign-in: WorkOS callback page authenticates the user, creates or updates the app user record, and redirects to the dashboard.
- Dashboard/home: shows couple profile, today's check-in status, relationship score, latest suggested action, and buttons to open check-in, conflict, weekly summary, settings, and billing.
- Couple profile: fields for Partner A name, Partner B name, timezone, and weekly check-in reminder time; Save writes to `tether_couples`.
- Daily check-in: fields for partner, mood 1-5, stress 1-5, concern, need, and optional conflict text; Submit stores the check-in, runs rules, and shows the suggested action.
- Conflict mode: fields for issue text, what Partner A needs, what Partner B needs, and one next step; Submit stores the conflict, applies keyword rules, and fills a conflict template.
- Suggested action: shows rule-based action type, action text, due date, and buttons "Complete action" and "Add reflection"; Complete action updates status and stores reflection.
- Weekly summary: shows relationship score, stress score, mood score, conflict score, rule hits, and a plain-text summary; Copy summary copies the generated text to clipboard.
- Monthly summary: shows the last paid monthly summary, review status, and reviewer notes; Copy summary copies the reviewed text.
- Settings/account: shows WorkOS email, subscription status, plan, and buttons to manage billing, export data, and sign out.
- Billing: displays free plan, $15/mo pilot plan, Stripe checkout button, current subscription state, and cancel button; Stripe redirect returns to billing page.
- Admin review: Den staff sees pending monthly summaries, edits the plain-text summary, marks it reviewed, and saves; only staff users can access.
- Export: generates a plain-text CSV of check-ins, actions, and summaries; Download writes the file from the shared database.

## Page behavior

| Page | Button/field | Real behavior |
|---|---|---|
| Landing | Sign in with Albert Pass | Opens WorkOS sign-in and returns to dashboard after callback. |
| Dashboard | Open check-in | Loads the daily check-in form for the current couple. |
| Dashboard | Open conflict | Loads the conflict-mode form for the current couple. |
| Couple profile | Save | Updates `tether_couples` and redirects to dashboard. |
| Daily check-in | Submit | Inserts a check-in, evaluates rules, and creates an action. |
| Conflict mode | Submit | Inserts a conflict, scores keywords, and fills the conflict template. |
| Suggested action | Complete action | Sets action status to completed and stores completion time. |
| Suggested action | Add reflection | Saves reflection text to `tether_actions.reflection`. |
| Weekly summary | Copy summary | Copies the generated summary text to the clipboard. |
| Monthly summary | Copy summary | Copies the reviewed monthly summary text to the clipboard. |
| Settings | Export data | Downloads CSV generated from stored app data. |
| Settings | Sign out | Ends the WorkOS session and returns to landing. |
| Billing | Subscribe | Opens Stripe checkout for the $15/mo pilot plan. |
| Billing | Cancel | Cancels the Stripe subscription and updates app plan state. |
| Admin review | Review summary | Saves edited summary text and sets review status to reviewed. |

## Data model

All tables are namespaced with `tether_` and live in the shared iMac-hosted Postgres database. The app connects via env config; disconnecting the env stops the app from using the shared database but does not delete the app code or app tables.

- `tether_users`: `id`, `workos_user_id`, `email`, `name`, `role`, `plan`, `stripe_customer_id`, `subscription_status`, `subscription_expires_at`, `created_at`, `updated_at`. Stores WorkOS identity and billing state.
- `tether_couples`: `id`, `user_id`, `partner_a_name`, `partner_b_name`, `timezone`, `reminder_time`, `created_at`, `updated_at`. Stores the couple profile.
- `tether_check_ins`: `id`, `couple_id`, `partner`, `day`, `mood`, `stress`, `concern`, `need`, `created_at`. Stores each partner's daily check-in.
- `tether_conflicts`: `id`, `couple_id`, `issue_text`, `partner_a_need`, `partner_b_need`, `next_step`, `created_at`. Stores conflict-mode entries.
- `tether_actions`: `id`, `couple_id`, `rule_id`, `action_type`, `action_text`, `status`, `completed_at`, `reflection`, `created_at`. Stores suggested actions and completion.
- `tether_summaries`: `id`, `couple_id`, `type`, `week_start`, `week_end`, `relationship_score`, `stress_score`, `mood_score`, `conflict_score`, `summary_text`, `review_status`, `reviewed_by`, `reviewed_at`, `created_at`. Stores weekly and monthly summaries.
- `tether_rules`: `id`, `condition_json`, `action_type`, `action_text`, `priority`, `created_at`. Stores rule tables used by the app.
- `tether_keywords`: `id`, `keyword`, `risk_type`, `created_at`. Stores keyword map used by conflict scoring.
- `tether_seed_check_ins`: `id`, `couple_id`, `day`, `partner_a_mood`, `partner_a_stress`, `partner_a_concern`, `partner_a_need`, `partner_b_mood`, `partner_b_stress`, `partner_b_concern`, `partner_b_need`, `conflict_text`, `created_at`. Stores day-one sample data for the pilot couple.

Shared database stores users, couples, check-ins, conflicts, actions, summaries, rules, keywords, and seed data. Browser stores only the session cookie and transient form state; no app data is persisted only in localStorage.

Day-one seed data: the rule table, keyword table, and the three sample check-ins from the pilot couple are inserted by Laravel seeders.

Constraints: `tether_users.workos_user_id` is unique; `tether_couples.user_id` is unique; `tether_check_ins` has a unique `couple_id, partner, day`; `tether_actions.status` is `pending` or `completed`; `tether_summaries.type` is `weekly` or `monthly`.

## Auth

Sign-in uses the shared Albert Pass WorkOS application (Albert Pass by Glenride). This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.

Visitor: can view landing, pricing, and sign-in page.

Signed-in free user: can create a couple profile, submit daily check-ins, use conflict mode, view relationship score, view weekly summary, copy summary, and complete suggested actions.

Paying user: gets guided weekly check-ins, monthly summary generation, admin-reviewed monthly summary, and export-ready plain-text summary.

Staff user: can access admin review page, edit monthly summaries, and mark them reviewed.

WorkOS callback URL is stored in env config and registered under Albert Pass.

The app checks `tether_users.role` and `tether_users.plan` to gate pages and features.

## Billing

Billing is Stripe, built into the factory Laravel starter kit. Stripe products and prices are per-app; WorkOS auth is shared.

Plans: Free (limited check-ins and weekly summary), Pilot $15/mo (guided weekly check-ins, monthly summary, admin review, export).

On subscribe: Stripe checkout creates a subscription, Stripe webhook updates `tether_users.plan` and `subscription_status`, and the app unlocks paid features.

On cancel: Stripe webhook sets `subscription_status` to canceled, paid features revert to free, and existing data remains available.

On failed payment: Stripe retries, the app shows a billing notice, and after the grace period the plan reverts to free.

Stripe webhook secret is per-app and stored in env config.

| Stripe event | App action |
|---|---|
| checkout.completed | Creates or updates Stripe customer and subscription state. |
| subscription.created | Sets plan to Pilot and unlocks paid features. |
| subscription.updated | Syncs current plan, status, and expiry date. |
| subscription.canceled | Sets plan to Free and disables paid features. |
| payment_failed | Shows billing notice and schedules retry handling. |

## Hosting

The app is served live from the iMac at a live URL per app, such as `https://tether.local` or a configured iMac-hosted URL.

The shared Postgres database is on the same iMac. The app reads `APP_URL`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` from env config.

No hard-coded URLs are used. The WorkOS callback URL is configured in env and registered under Albert Pass.

The app runs as a Laravel application on the iMac; the shared database is accessed through the starter kit's env-driven connection.

| Env var | Purpose |
|---|---|
| APP_URL | Live app URL used for links and Stripe redirects. |
| DB_HOST | Shared iMac Postgres host. |
| DB_DATABASE | Shared database name. |
| DB_USERNAME | Shared database user. |
| DB_PASSWORD | Shared database password. |
| WORKOS_CALLBACK_URL | Albert Pass callback URL for this app. |
| STRIPE_WEBHOOK_SECRET | Per-app Stripe webhook secret. |
| STAFF_EMAILS | Allowlist for admin review access. |

## What the real build adds

- Real accounts through WorkOS instead of two hardcoded profiles.
- Shared Postgres persistence instead of browser localStorage.
- Stripe billing and subscription state instead of a proposal-only pilot.
- Rule engine and keyword scoring stored in database tables instead of hardcoded page logic.
- Weekly and monthly summary generation instead of a copy-only template.
- Admin review workflow for paid monthly summaries.
- Live dashboard, settings, billing, and sign-out flows.
- Exportable plain-text and CSV outputs from stored data.
- Role-based access for staff review.
- Guided weekly check-ins that prompt each partner on scheduled days.
- Score calculation stored per summary instead of computed only on the page.
- Conflict keyword scoring using stored keyword rows.

## Monetization

- Buyer: Maya and Jordan, a named Den pilot couple, both working parents, unable to wait for or afford $250/hr therapy.
- Price: $15/mo, proposal, unverified.
- What paying adds beyond the free app: guided weekly check-ins and a monthly human-reviewed plain-text summary, handled through the app's admin review queue.
- First paid test: Maya and Jordan pay $15/mo by Dec 1, 2026 for a 4-week pilot using the live app plus reviewed monthly summaries.

Pilot workflow: Maya and Jordan sign in through Albert Pass, subscribe through Stripe, submit check-ins, complete actions, receive weekly summaries, and receive a reviewed monthly summary.

## Distribution

First channel: his X/Threads via the bot only. First named customer or community: Den pilot couple Maya and Jordan.

## Success check

One named couple, Maya and Jordan, signs a $15/mo pilot and completes one suggested action that reduces tension. Secondary usage counts: they use the app for 3 days and copy the weekly summary.

Measurable checks: Stripe records a paid subscription; the app stores at least 3 check-ins; at least 1 action is completed; the weekly summary is copied.

## Rules and seed data

Pattern rules:

| Condition | Rule | Suggested action |
|---|---|---|
| Partner A stress is 4 or 5 for 3 consecutive days | Suggest conversation prompt: “What would make this week easier?” | Conversation prompt |
| Partner B stress is 4 or 5 for 3 consecutive days | Suggest boundary: “Protect 15 minutes before bedtime for the couple.” | Boundary |
| Both partners’ mood is 1 or 2 for 2 consecutive days | Suggest gratitude practice: each writes one thing they appreciated about the other. | Gratitude practice |
| Conflict text contains any keyword: never, always, blame, ignored, unfair, shut out, resent | Fill conflict template: “What happened,” “What each one needs,” “One next step.” | Conflict template |
| Both partners’ “need” field contains “help” or “time” | Suggest 10-minute check-in: one partner speaks, the other listens without solving. | Check-in |

Relationship score rule:

| Score component | Calculation |
|---|---|
| Stress score | 100 minus average stress × 8 |
| Mood score | 100 minus mood deficit × 4, where mood deficit is 5 minus average mood |
| Conflict keyword score | 100 minus conflict keyword hits × 5 |
| Final relationship score | Average of stress score, mood score, and conflict keyword score |

Keyword map:

| Keyword | Meaning for the app |
|---|---|
| never | High conflict risk |
| always | High conflict risk |
| blame | High conflict risk |
| ignored | Connection risk |
| unfair | Boundary risk |
| shut out | Communication risk |
| resent | Escalation risk |

Seed dataset:

| Day | Partner A mood | Partner A stress | Partner A concern | Partner A need | Partner B mood | Partner B stress | Partner B concern | Partner B need | Conflict text |
|---|---:|---:|---|---|---:|---:|---|---|---|
| 1 | 2 | 4 | work | help with bedtime | 3 | 3 | money | more time together | You never help with the kids. |
| 2 | 2 | 4 | work | help with bedtime | 3 | 3 | money | more time together | I feel ignored when you work late. |
| 3 | 2 | 4 | work | help with bedtime | 3 | 3 | money | more time together | It is unfair that I handle everything. |

Rule execution: the app reads rules from `tether_rules`, reads keywords from `tether_keywords`, creates actions in `tether_actions`, and stores generated summaries in `tether_summaries`.

## Guardrails

- No therapy, diagnosis, clinical claims, therapist matching, video calls, chatbot personality, gamification, peer benchmarks, or long-term analytics.
- The app is a check-in tool, not a therapist.
- The app does not diagnose mental health issues.
- The app does not replace professional care.

## Preproduction branding: Tether

App name: Tether.

Logo/mark direction: a simple two-ring bridge mark: two rounded rings interlocking like a knot, with a small horizontal line connecting them to suggest a daily check-in.

Color palette: Warm Amber #F4A261, Deep Slate #22313A, Sage #7A9E8E, Cream #F7F4EF.

Typography pairing: Fraunces for headings, Inter for body and UI.

Voice/tone: calm, practical, and non-clinical; it speaks like a trusted household tool, not a therapy brand.

Brand application: the starter kit theme config uses the named colors, fonts, and mark direction; buttons use Warm Amber on Deep Slate, summaries use Cream backgrounds with Sage accents, and headings use Fraunces.
