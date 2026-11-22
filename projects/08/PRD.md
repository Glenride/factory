# PRD — #08 What you are good for next after AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for people whose ego just got bruised by AI. Millions of smart people are realizing their job was mostly pattern matching. Help them figure out what they're good for next."

Open question: none; viable as a real app on the factory Laravel starter kit.

## Decided stack
- Factory Laravel starter kit with WorkOS auth and Stripe billing built in.
- Auth: shared Albert Pass WorkOS application (Albert Pass by Glenride); this app registers only its own callback/redirect URL under it.
- Billing: Stripe stays per-app with its own Stripe products, prices, and webhook secret.
- Database: one shared Postgres database hosted on the iMac, namespaced by app as app_08_.
- Hosting: the app runs live on the iMac and is served from an iMac-hosted live URL.

## App pages
| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Explains the ego bruise problem and invites a bruise input. | Bruise input sends POST to Laravel route; server matches rule; result renders; "Sign in to save" opens WorkOS. |
| Sign in | Authenticates users through shared Albert Pass WorkOS application. | WorkOS callback creates app_08_users row if missing; redirects to dashboard. |
| Dashboard/home | Shows saved bruises, latest path, sprint status, review status. | Dashboard queries app_08_bruises, app_08_sprints, app_08_reviews; buttons open intake, billing, settings. |
| Bruise intake | Captures bruise and job context. | "Find my real skill" stores bruise, matches rule, creates paths/experiment, redirects to Path explorer. |
| Path explorer | Shows matched human part and next moves. | Reads matched rule and paths; "Save as sprint" creates draft sprint; "Schedule review" opens booking; "Try another bruise" returns to intake. |
| Sprint worksheet | Paid repositioning worksheet. | Fields save to app_08_sprints; "Submit for review" creates review record; "Download PDF" renders stored fields. |
| Review booking | Schedules a paid review slot. | Slot selection stores app_08_reviews; Stripe checkout captures payment; confirmation page shows slot and payment status. |
| Settings/account | Manages account data and preferences. | Shows WorkOS profile, saved bruises, export button, delete account button, plan status. |
| Billing | Handles Stripe plans and invoices. | Stripe checkout creates payment; plan status updates app_08_users.plan; invoices and refund link are real. |
| All buttons | Every button calls a Laravel route and updates shared database. | No stubs, placeholders, "coming soon" pages, or dead buttons. |

## Core rules and sample data
- Rule: server-side keyword matching checks input in order; first matching rule row is used; default row is used if no keyword matches.
- Sample rule table:

| Keyword match | Pattern-matching part | Human part | 3 next moves | One experiment this week |
|---|---|---|---|---|
| reports, status, summary | Drafting routine summaries and templated updates | Framing decisions, choosing what matters, explaining tradeoffs | Move from report writer to decision-brief owner; build a weekly decision brief; present one recommendation to a manager | Write one 1-page decision brief for a real meeting |
| customer questions, support, tickets | Answering known questions and routing routine issues | Handling exceptions, building trust, escalating judgment calls | Become an escalation specialist; design customer decision trees; review AI answer quality | Handle one complex customer exception and document why AI could not solve it |
| marketing copy, ads, content | Generating standard copy and variations | Positioning, brand voice, audience judgment | Move from copy producer to positioning strategist; run copy tests; build a brand voice guide | Rewrite one campaign brief around a human insight |
| spreadsheets, data, metrics | Sorting, aggregating, spotting obvious trends | Choosing metrics, interpreting context, making tradeoffs | Become a decision analyst; define metric meanings; run scenario reviews | Create one decision memo with assumptions, risks, and next steps |
| tasks, scheduling, workflow | Routing routine tasks and organizing steps | Prioritizing importance, coordinating people, making judgment calls | Become a workflow owner; design team priorities; run weekly reviews | Run one priority triage meeting with a real team |
| code, automation, scripts | Writing boilerplate code and repetitive scripts | Defining requirements, constraints, integration, testing | Become an automation architect; specify requirements; review outputs | Define one automation spec and test it manually |
| no match | Routine retrieval, templating, sorting, summarizing | Judgment, framing, tradeoffs, persuasion, coordination | Move from output producer to decision owner; build a decision brief; run a weekly review | Write one decision brief for a real meeting |

## Data model
| Table | Columns | Stores | Seed data |
|---|---|---|---|
| app_08_users | id, workos_user_id, email, name, plan, created_at | App-side user identity and plan status | Created on WorkOS sign-in |
| app_08_bruises | id, user_id, input_text, job_context, matched_rule_id, created_at | Each bruise input and matched rule | None |
| app_08_rules | id, keyword_match, pattern_part, human_part, next_moves_json, experiment, is_default | Deterministic mapping rules | Six sample rows plus default row |
| app_08_paths | id, bruise_id, rule_id, move_text, created_at | Three next moves for each bruise | None |
| app_08_experiments | id, bruise_id, experiment_text, due_date, status | Weekly experiment and status | None |
| app_08_sprints | id, user_id, bruise_id, chosen_path, decision_brief, evidence, weekly_experiment, due_date, status, created_at | Repositioning sprint worksheet | None |
| app_08_review_slots | id, slot_at, capacity, status | Review slots and availability | Seed pilot slots |
| app_08_reviews | id, user_id, sprint_id, slot_id, status, stripe_payment_id, created_at | Review booking and payment status | None |
| app_08_plans | id, name, price_cents, type, stripe_product_id, stripe_price_id | Stripe plan metadata | Free, Sprint, Review |

- All tables live in the shared iMac-hosted Postgres database, namespaced by app.
- Shared database stores bruises, rules, paths, experiments, sprints, review slots, reviews, plans, and app user records.
- Browser stores only the WorkOS session cookie and Stripe redirect state; app data is not localStorage-only.
- The app connects to the shared database via env config; disconnecting means the app stops pointing at the shared database, but the app itself is not lost.
- There is no per-app database.

## Auth
| Role | Can do |
|---|---|
| Visitor | View landing, run one bruise without saving, view sample rules. |
| Signed-in free user | Save bruises, view history, view billing, view settings. |
| Paying user | Unlock sprint worksheet, submit sprint for review, schedule paid review, download PDF. |

- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; no per-app WorkOS application, client ID, or API key.
- WorkOS callback creates app_08_users row if missing and redirects to dashboard.

## Billing
| Plan | Price | Stripe behavior |
|---|---|---|
| Free | $0 | No paid feature access. |
| Sprint | $49 one-time | Stripe payment unlocks sprint worksheet and PDF export. |
| Review | $126 one-time | Stripe payment unlocks review booking and confirmation. |

- On subscribe/payment: Stripe creates a payment intent, app records payment, and unlocks the paid feature.
- On cancel: current one-time plans remain unlocked unless refunded; if a recurring plan is added later, Stripe cancels the subscription and app removes paid features at period end.
- On failed payment: Stripe returns failure, app does not unlock paid features, and Billing page shows retry checkout.
- Refunds: Stripe refund updates app plan status and removes paid feature access.

## Hosting
- Live host: iMac running the factory Laravel starter kit.
- Live URL: iMac-hosted Laravel app URL configured by env APP_URL; each app gets its own live URL.
- Shared Postgres database is on the same iMac and accessed through env config.
- No hard-coded URLs; app can be disconnected from shared database without losing app code.

## What the real build adds
- Beyond the static prototype page: WorkOS accounts, shared Postgres persistence, server-side rule matching, saved bruise history, sprint worksheet, Stripe checkout, review booking, settings, billing, PDF export, and plan status.
- The static page remains the design reference, not the product.

## Out of scope
- No AI chatbot.
- No career assessment.
- No long onboarding.
- No analytics dashboard.
- No complex recommendation engine.
- No emotional coaching.
- No job marketplace.
- No mobile app.
- No localStorage-only persistence.
- No "no server" or "no backend" behavior.

## User journey
1. Alicia visits landing.
2. Alicia runs one bruise.
3. Alicia signs in with WorkOS.
4. Alicia saves the bruise.
5. Alicia pays $49 for Sprint.
6. Alicia opens the sprint worksheet.
7. Alicia saves the decision brief.
8. Alicia downloads the PDF.
9. Alicia pays $126 for review.
10. Alicia schedules a review slot.
11. Alicia leaves with one experiment scheduled.

## Build checklist
- Create Laravel app from factory starter kit.
- Add app_08_* migrations to shared iMac Postgres.
- Seed rule rows, plan rows, and review slots.
- Add WorkOS auth routes for shared Albert Pass application.
- Add Stripe checkout routes.
- Add bruise intake controller.
- Add deterministic rule matcher service.
- Add sprint worksheet controller.
- Add review booking controller.
- Add PDF export controller.
- Add settings/account controller.
- Add billing status controller.
- Add shared DB env config.
- Add theme config with brand values.
- Add tests for rule matching.
- Add tests for Stripe success and failure.
- Add tests for WorkOS sign-in.
- Add tests for shared DB connection and disconnect.
- Deploy to iMac host.
- Smoke test live URL.

## Acceptance criteria
- User can sign in with WorkOS.
- User can submit a bruise and see a matched rule.
- User can save a bruise to the shared database.
- User can view saved bruise history.
- User can pay $49 through Stripe.
- User can open the sprint worksheet after payment.
- User can save sprint fields.
- User can download a PDF from stored sprint fields.
- User can pay $126 through Stripe for review.
- User can schedule a review slot.
- Failed Stripe payment does not unlock paid features.
- Settings export returns saved app data.
- Delete account removes app_08 rows for that user.
- Brand colors and fonts appear in starter kit theme config.

## Error handling
- If shared DB is unavailable, app shows "database connection unavailable" and does not lose app code.
- If WorkOS auth fails, redirect to sign-in with error message.
- If Stripe payment fails, show retry checkout.
- If rule matching fails, use default rule.
- If PDF export fails, show retry button.
- If review slot is unavailable, show next available slot.

## Security and privacy
- WorkOS handles authentication.
- Stripe handles payment.
- App stores only necessary bruise, sprint, review, and plan fields.
- Shared database tables are namespaced as app_08_.
- Session cookie is scoped to this app.
- No localStorage-only persistence.

## Monetization
- Buyer: Alicia, senior operations analyst at Northwind Consulting, whose pattern-matching work just got automated.
- Price: $49 one-time repositioning sprint, labelled proposal; $126/hr for a 1-hour review, using his First Build rate.
- What paying adds beyond the free page: a repositioning sprint worksheet plus D’Vaughn’s review of the user’s 3 paths.
- First paid test: Alicia pays $49 for the repositioning sprint by Nov 28, 2026, after using the page to identify 3 paths.

## Distribution
First channel: D’Vaughn’s LinkedIn and X/Threads; first named customer/community: Alicia, senior operations analyst at Northwind Consulting, with the Den professional community as the first community test.

## Success check
One named pilot customer — Alicia, senior operations analyst at Northwind Consulting — signs a pilot or pays $49 for the repositioning sprint and leaves with one experiment scheduled this week.

## Key metric
Secondary only: completed inputs and saved results in the shared database. These do not count as success unless the named buyer pays or signs a pilot.

## Preproduction branding: Bruise to Brief
- App name: "Bruise to Brief".
- Logo/mark direction: a rounded bruise-shaped hexagon with a single brief line inside, like a bruise becoming a one-page brief.
- Color palette: Bruise Purple #5A3E65, Brief Slate #2F3B45, Signal Amber #F4B942, Paper White #F7F5F2.
- Typography pairing: Fraunces for headings, IBM Plex Sans for body.
- Voice/tone: direct, non-cynical, practical; it names the bruise without flattering the user and gives one next move.
- Brand is applied through the starter kit's theme config; no image files are required.
- Identity is settled before build.
