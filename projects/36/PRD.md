# PRD — #36 Second act after 65

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Source thesis: "build for people who can't retire at 65. Either they can't afford it or they're going to live to 95 and don't want to spend 30 years watching TV. The second act market is huge."

Open question: None. This is viable as a real app on the decided stack: factory Laravel starter kit, shared Albert Pass WorkOS auth, per-app Stripe billing, and the shared iMac-hosted Postgres database.
Scope: The app ships as a Laravel app with WorkOS sign-in, Stripe billing, shared Postgres persistence, and a live URL served from the iMac.

Problem:
Retirement at 65 is broken for many people. Some cannot afford it. Others expect to live to 95 and do not want 30 years of passive waiting. They need a practical way to design a second act: income, purpose, health, and contribution after 65.

User:
Adults 45-70 who are not financially ready for traditional retirement, or who want to keep working, learning, or contributing into their 80s and 90s. They are anxious about money, identity, and longevity. Named example: Marta, 58, freelance operations manager, $30k savings, 10 years before planned retirement, wants a second-act income plan.

Distribution:
First channel: D'Vaughn's LinkedIn and X/Threads posts. First named customer/community: Marta, 58, freelance operations manager, and the "Second Act After 65" LinkedIn pilot group.

Monetization:
- Buyer: Marta, 58, freelance operations manager, $30k savings, 10 years before planned retirement, wants a second-act income plan.
- Price: $99 one-time for the full plan plus 30-day checklist (proposal); $29/mo for a monthly check-in (proposal).
- What paying adds beyond the free page: the full personalized plan with income math, path scoring details, and a human review of the buyer's first income experiment; the free static page only shows a sample plan and checklist.
- First paid test: Marta pays $99 for the full plan and 30-day checklist within 7 days of the static page launch.

Caution: No investment advice, no legal or medical advice. Every income figure is labelled an estimate.

Core loop:
1. Assess: user answers 10 questions about age, health, savings, skills, desired work, and retirement date.
2. Plan: The app applies stored scoring rules, keyword map, and income formula to produce one of 3 paths: part-time work, micro-business, or community role.
3. Act: user picks one path and gets a 30-day starter checklist: one skill to learn, one income experiment, one social connection, one health habit.

App pages:
- Landing: explains the second-act problem, shows sample plan, links to sign in, and links to billing.
- Sign in: redirects to Albert Pass WorkOS sign-in, returns to dashboard after callback, and shows demo sample if not signed in.
- Dashboard/home: shows saved assessment status, selected path, checklist progress, billing status, and buttons to start assessment, open plan, open checklist, open billing.
- Assessment: renders 10 questions, validates inputs, saves answers to shared database, runs rule engine, and links to generated plan.
- Plan: shows path, matched rule, scoring details, income estimate, assumptions, and buttons to save plan, start checklist, request human review if paid.
- Checklist: shows 30-day starter checklist for selected path, lets user mark items complete, add notes, and view progress percentage.
- Income experiment review: lets paid user submit first income experiment, review notes, and see admin review status.
- Monthly check-in: for monthly subscribers, shows last check-in, next action, progress summary, and lets user submit monthly update.
- Assessment history: lists saved assessments, lets user open one, compare paths, and export.
- Settings/account: shows WorkOS profile, app plan status, saved assessments, export assessment as JSON, and shared database connection status.
- Billing: shows free, $99 one-time full plan, and $29/mo monthly check-in; Stripe checkout buttons, subscription status, cancel button, and failed-payment notice.
- Admin review queue: staff-only page where D'Vaughn reviews submitted income experiments, writes notes, and marks review complete.
- Every button triggers a real action: save, generate, checkout, cancel, mark complete, submit review, export.

Feature behavior:
- Assessment submit: server validates age 45-70, savings band, health 1-10, hours 0-21+, income need, social need, risk tolerance, and skill/desired work keywords.
- Rule engine: stored rules are evaluated in priority order; the first matching rule sets the path and saves the matched rule ID.
- Path scoring: the plan page shows which rule matched, why it matched, and the keyword contribution.
- Income estimate: server calculates path estimate using stored formula and user hours; all figures are labelled estimates.
- Checklist generation: selected path creates 30 checklist items across skill, income experiment, social connection, and health habit.
- Checklist progress: each item can be marked complete with notes; progress percentage is computed from completed items.
- Human review: paid full-plan users submit an income experiment; admin writes a note and marks review complete.
- Monthly check-in: monthly subscribers submit a progress summary and next action; app stores each month's check-in.
- Export: settings page exports the current assessment, path, checklist, and progress as JSON.
- Billing unlock: Stripe webhook updates plan access; dashboard and feature pages read plan access before showing paid features.
- Admin queue: staff allowlist sees pending reviews, completed reviews, and can add notes.
- Assessment history: dashboard and settings list saved assessments; selecting one loads its plan and checklist.
- Plan comparison: paid plan shows alternative path scores and why selected path scored highest.
- Review status: review page shows pending, reviewed, and admin note.
- Monthly reminders: monthly subscribers see due check-in date and status.
- Staff notes: admin notes are stored and visible to user.

Data model:
- All app tables live in the shared iMac-hosted Postgres database, namespaced with `second_act_`.
- The app connects to the shared database via env config; disconnecting means the app stops pointing at it, not that the app is lost.
- No per-app database exists.
- Browser stores only transient form state before submit; persistent data is in the shared database.
- `second_act_assessments`: id, user_id, age, savings_band, health_band, skill_keyword, desired_work_keyword, retirement_date, available_hours, income_need, social_connection_need, risk_tolerance, path_id, created_at, updated_at.
- `second_act_paths`: id, name, description, created_at.
- `second_act_rules`: id, condition, path_id, priority, created_at.
- `second_act_keywords`: id, keyword, path_id, condition, created_at.
- `second_act_income_estimates`: id, path_id, formula, example_estimate, created_at.
- `second_act_path_scores`: id, assessment_id, path_id, matched_rule_id, score, created_at.
- `second_act_checklists`: id, assessment_id, path_id, title, created_at.
- `second_act_checklist_items`: id, checklist_id, category, title, due_day, status, notes, completed_at, created_at.
- `second_act_reviews`: id, assessment_id, user_id, experiment_text, status, admin_notes, reviewed_at, created_at.
- `second_act_plan_access`: id, user_id, plan_type, stripe_product_id, stripe_price_id, stripe_subscription_id, status, unlocked_at, expires_at, created_at.
- `second_act_monthly_checkins`: id, user_id, assessment_id, month, progress_summary, next_action, submitted_at, created_at.
- `second_act_stripe_events`: id, event_id, type, payload, processed_at, created_at.
- `second_act_assessment_history`: id, user_id, assessment_id, opened_at, created_at.
- `second_act_app_settings`: id, key, value, updated_at.
- `second_act_seed_versions`: id, seed_name, version, loaded_at.
- `second_act_review_notes`: id, review_id, note, created_at.
- `second_act_monthly_reminders`: id, user_id, month, due_date, status, created_at.
- Seed data ships on day one: the 3 paths, scoring rules, keyword map, income formulas, sample dataset, and default 30-day checklist templates.

Rules and seed data:
Scoring table:

| Condition | Path rule |
|---|---|
| Health <= 4 or available hours <= 5 | Path C: Community role |
| Savings > $50k, risk tolerance medium/high, skill keyword in operations/consulting/digital/trades, available hours >= 11 | Path B: Micro-business |
| Savings $10k-$50k, skill keyword in operations/consulting/digital/trades/teaching, available hours >= 6 | Path A: Part-time work |
| Savings <$10k, skill keyword in caregiving/community/volunteering, or social connection need high | Path C: Community role |
| Otherwise | Path A: Part-time work if skill keyword is operations/consulting/digital/trades/teaching; otherwise Path C: Community role |

Keyword map:

| Keyword | Path |
|---|---|
| operations, consulting, digital, trades, teaching | Part-time work |
| operations, consulting, digital, trades | Micro-business if savings > $50k, risk medium/high, hours >= 11 |
| caregiving, community, volunteering, travel, learning | Community role |
| part-time, consulting, freelance | Part-time work |
| micro-business, digital, trades | Micro-business if conditions above are met |

Rough income formula:

| Path | Formula | Example estimate |
|---|---|---|
| Part-time work | hours × hourly rate | 12 hrs × $75/hr = $900/mo (estimate) |
| Micro-business | hours × hourly rate × 0.7 | 12 hrs × $75/hr × 0.7 = $630/mo (estimate) |
| Community role | stipend + hours × hourly rate × 0.2 | $200 stipend + 10 hrs × $25/hr × 0.2 = $250/mo (estimate) |

Default checklist templates:

| Path | Skill item | Income experiment | Social connection | Health habit |
|---|---|---|---|---|
| Part-time work | Update résumé and LinkedIn | Apply to 3 part-time roles | Join 1 professional group | Walk 20 minutes daily |
| Micro-business | Define offer and pricing | Test 3 customer conversations | Join 1 local business group | Track sleep 7 nights |
| Community role | Identify local organization | Volunteer 2 hours | Attend 1 community meeting | Stretch 10 minutes daily |

Hardcoded sample dataset:

| Name | Age | Savings | Health | Skill | Desired work | Retirement date | Hours | Risk | Path | Rough income |
|---|---:|---:|---:|---|---|---:|---:|---|---|---|
| Marta | 58 | $30k | 7 | operations | consulting | 70 | 12 | medium | Part-time work | 12 × $75 = $900/mo (estimate) |
| Ray | 62 | $60k | 8 | digital | micro-business | 75 | 15 | high | Micro-business | 15 × $60 × 0.7 = $630/mo (estimate) |
| Linda | 67 | $8k | 4 | caregiving | community | 95 | 5 | low | Community role | $200 + 5 × $25 × 0.2 = $250/mo (estimate) |

Auth:
- Sign-in uses the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Callback URL: `/auth/callback/second-act` registered under Albert Pass.
- Session: WorkOS session controls dashboard access; app reads user ID from starter kit session.
- Visitor: can view landing, sample plan, and sign in.
- Signed-in free user: can create and save an assessment, view basic path, view basic checklist, and view billing.
- Paid full-plan user: can view full income math, scoring details, human review request, and checklist progress.
- Paid monthly user: can view full plan, monthly check-in, progress tracking, and recurring review requests.
- Admin/staff: WorkOS email allowlist grants access to admin review queue.
- Role check: admin queue requires WorkOS email in staff allowlist stored in app settings.

Billing:
- Stripe is per-app: this app has its own Stripe products, prices, and webhook secret.
- Stripe plans: Free, Full Plan $99 one-time, Monthly Check-in $29/mo.
- Stripe product names: `second-act-full-plan`, `second-act-monthly-checkin`.
- Webhook endpoint: `/webhooks/stripe/second-act`.
- On subscribe: Stripe webhook creates or updates `second_act_plan_access`, unlocks the corresponding app features, and records Stripe product/price IDs.
- On cancel: Stripe webhook marks subscription canceled; monthly features are disabled, but a previously purchased one-time full plan remains unlocked.
- On failed payment: Stripe webhook marks subscription past_due; monthly features lock after grace period; one-time full plan remains unlocked.
- Grace period: monthly features remain visible for 7 days after failed payment before locking.
- Refund: manual refund via Stripe support; app marks plan access inactive if refund event received.
- Billing page shows current plan, Stripe checkout, cancel, and failed-payment status.
- Dashboard hides paid features until `second_act_plan_access` status is active.

Hosting:
- The app runs live on the iMac using the factory Laravel starter kit.
- The live URL is env-driven; no hard-coded URLs.
- The app uses the shared iMac-hosted Postgres database via env config.
- If env config points away from the shared database, the app stops using it but remains installed.
- The shared database is the only app data store; app tables are namespaced by app.
- Env variables: `APP_URL`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `WORKOS_CALLBACK_URL`, `STRIPE_SECRET_KEY`, `STRIPE_WEBHOOK_SECRET`.
- Starter kit reads env config; app does not hard-code the shared database or live URL.

What the real build adds:
- Real sign-in through Albert Pass WorkOS.
- Real Stripe billing and plan access.
- Server-side rule engine stored in the shared database.
- Saved assessments, generated plans, checklists, progress, reviews, and monthly check-ins.
- Admin review queue for paid human review.
- Live dashboard and settings instead of a static prototype.
- Shared database persistence instead of browser-only storage.
- Progress dashboard with completion percentage and due checklist items.
- Staff review workflow with status and notes.
- JSON export for pilot reporting.

Preproduction branding: Second Act Engine
- App name: Second Act Engine.
- Logo/mark direction: a rising arc over an hourglass, with the lower half filled and the upper half open, suggesting time not wasted.
- Color palette: Ember Amber #E5632B, Slate Indigo #2F3E46, Warm Paper #F4F1EA, Moss Green #4C7A58, Ink #172026.
- Typography pairing: Fraunces for headings, IBM Plex Sans for body and UI.
- Voice/tone: practical, warm, and direct; it talks like a planner, not a wellness app.
- Brand application: starter kit theme config uses these colors, fonts, and mark direction; no image files are required.
- Distinctness: the brand is warm, practical, and time-focused, not generic modern blue.
- UI direction: warm paper background, amber accents, dark slate text, moss green progress states.
- Icon direction: simple line icons for time, income, health, community.

Success check:
- One named buyer pays $99, picks a path, and completes the first checklist item within 7 days.
- Secondary: signed pilot from Marta or the "Second Act After 65" LinkedIn pilot group, plus questionnaire completions, path selections, and checklist progress saved in the shared database.
- Pilot metrics: assessment completions, paid conversions, checklist completion, review notes delivered.

Not in scope:
- Investment advice, legal advice, medical advice, AI chatbot, marketplace, mobile app, complex financial modeling, or any feature requiring external providers beyond WorkOS, Stripe, and the shared Postgres database.
- No AI-generated financial advice or automated investment recommendations.
