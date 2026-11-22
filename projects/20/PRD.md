# PRD — #20 Learning that keeps up

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: None; the idea is viable as a real Laravel app with WorkOS, Stripe, and the shared iMac Postgres database.

Source thesis: "build for learning that actually keeps up (a four year degree is way too slow for how fast things move now)"

Problem: Four-year degrees are too slow for fast-changing skills; learners need short, practical cycles that adapt to current tools, jobs, and real-world demands.

User: Maya, a 34-year-old career switcher moving from operations to data analytics, with 5 hours per week available, needing a job-relevant artifact in 2 weeks, and willing to pay $49 for a sprint plus review.

Core loop:
1. Learner states a goal, current level, and available time.
2. The app applies the Sprint Generation Rule stored in the shared database to select a 2-week sprint.
3. Learner completes checklist items, submits an artifact, marks the checkpoint, and sees the next action.

## Stack fit

- Built from the factory Laravel starter kit.
- Auth is through the shared Albert Pass WorkOS application, not a per-app WorkOS application.
- Stripe billing is built into the starter kit and remains per app.
- The app uses the shared iMac-hosted Postgres database via env config.
- The app runs live on the iMac and serves one live URL.

## Real app flows

- Goal to sprint: user submits goal, level, and time; app matches keyword map, creates sprint and checklist.
- Progress: user checks tasks; app updates checklist rows, progress, and next action.
- Artifact: user submits artifact text or file; app stores artifact and sets status.
- Review: reviewer opens queue, writes feedback, sets next sprint goal, and saves review.
- Billing: user chooses plan, Stripe checkout creates subscription, app updates access.
- Recovery: failed payment shows Stripe portal retry link and disables review.

## App pages

Every button and field on these pages is wired to a real action.

| Page | What it does | How each feature works end to end |
|---|---|---|
| Landing | Explains the sprint model and invites sign-in. | Shows sample sprint preview; “Start a sprint” redirects to WorkOS sign-in. |
| Sign-in | WorkOS authentication through Albert Pass. | Visitor signs in with WorkOS; app creates or links a `learning_users` row and redirects to dashboard. |
| Dashboard/home | Shows active sprint, progress, next action, and billing status. | Loads user’s latest sprint from DB; progress bar updates from checklist rows; next action is computed from checkpoint/artifact status. |
| Sprint builder | Lets user choose goal, level, and time. | User submits goal text; app matches keyword map in `learning_sprints`; creates `learning_user_sprints` and checklist items. |
| Sprint detail | Shows tasks, resources, progress, and artifact submission. | Checklist checkboxes update `learning_checklist_items`; progress recalculates; artifact form saves to `learning_artifacts`. |
| Artifact review | Shows submitted artifact and review status. | Users submit artifact; reviewer feedback is stored in `learning_reviews`; free users see submission but no review. |
| Review queue | Staff reviewer sees paid artifacts waiting for feedback. | Reviewer opens queue, selects artifact, writes feedback, sets next sprint goal, and saves to `learning_reviews`. |
| Settings/account | Profile, plan, and data export. | User can update name/goal, view plan, download sprint history as CSV from DB, and manage Stripe portal. |
| Billing | Stripe checkout and subscription management. | Stripe checkout creates subscription; app updates `learning_subscriptions`; cancel/failure updates status and access. |

## Data model

All app tables live in the shared iMac-hosted Postgres database, namespaced by `learning_`. The app connects via env config; disconnecting stops pointing at the shared database but does not lose the app code. There is no per-app database.

| Table | Stores | Key columns |
|---|---|---|
| `learning_users` | WorkOS-linked user identity, role, and plan status | `id`, `workos_user_id`, `email`, `name`, `role`, `plan`, `subscription_status`, `created_at` |
| `learning_sprints` | Seed sprint rules and sample sprint templates | `id`, `goal_category`, `level`, `time_hours`, `tasks_json`, `resources_json`, `checkpoint`, `fallback` |
| `learning_user_sprints` | Each learner’s selected sprint and status | `id`, `user_id`, `sprint_id`, `goal_text`, `level`, `time_hours`, `status`, `progress_percent`, `next_action`, `created_at`, `completed_at` |
| `learning_checklist_items` | Task completion for each sprint | `id`, `user_sprint_id`, `task_order`, `task_text`, `completed`, `completed_at` |
| `learning_artifacts` | Learner artifact submissions | `id`, `user_sprint_id`, `title`, `body`, `file_path`, `submitted_at`, `review_status` |
| `learning_reviews` | Human review and next-sprint recommendation | `id`, `artifact_id`, `reviewer_id`, `feedback`, `next_sprint_goal`, `created_at` |
| `learning_reflections` | Learner reflection text for each sprint | `id`, `user_sprint_id`, `reflection_text`, `created_at`, `updated_at` |
| `learning_subscriptions` | Stripe billing state for app access | `id`, `user_id`, `stripe_customer_id`, `stripe_subscription_id`, `plan`, `status`, `current_period_end`, `created_at` |
| `learning_billing_events` | Stripe webhook events for audit and status changes | `id`, `subscription_id`, `event_type`, `stripe_event_id`, `status`, `created_at` |

Shared database stores: user identity, sprint rules, selected sprints, checklist progress, artifacts, reflections, reviews, billing status, and billing events. Browser stores only session cookies and transient UI state; no localStorage-only persistence.

Seed data on day one: the Sprint Generation Rule rows below, the fallback row, and one sample sprint for Maya’s data-analytics goal.

## Auth

Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps. This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.

- Visitor: can view landing page, sample sprint preview, pricing, and sign-in.
- Signed-in free user: can create a sprint, track checklist progress, submit an artifact, and see the next action.
- Paying user: can receive human review, get a next-sprint recommendation, save sprint history, and export progress.
- Reviewer: staff reviewer can access the review queue only if authenticated and assigned a reviewer role in `learning_users`.

## Billing

Stripe billing is built into the factory Laravel starter kit and uses this app’s Stripe products, prices, and webhook secret.

- Plan 1: $49 one-time Sprint Pass for one 2-week sprint plus one human review.
- Plan 2: $29/month Sprint Membership for ongoing sprints, weekly review, and saved history.
- Free access: sprint creation, checklist tracking, artifact submission, and self-check are available without payment.
- On subscribe: Stripe creates a subscription; app sets `learning_subscriptions.status` to active and unlocks review.
- On cancel: Stripe subscription becomes inactive; app disables new reviews but keeps existing artifacts and history.
- On failed payment: Stripe marks subscription past_due; app disables review access and shows Stripe portal retry link.
- On renewal: Stripe webhook updates `learning_billing_events` and refreshes `learning_subscriptions.status`.

## Hosting

The app is served live from the iMac as a live PHP application. The iMac hosts the app and the shared Postgres database on the same machine. The live URL is env-driven; no hard-coded URLs are used. The app connects to the shared iMac Postgres database via env config and can be disconnected from it without losing the app code.

## What the real build adds

- WorkOS sign-in and role-based access instead of a static page.
- Stripe checkout, subscription state, and billing events instead of no payments.
- Shared Postgres persistence for sprints, progress, artifacts, reviews, and billing.
- Sprint rule engine stored as seed tables and applied on user input.
- Dashboard, sprint detail, artifact upload, review queue, settings, and billing pages.
- Multi-device progress and account history instead of browser-only state.
- Human review workflow with reviewer queue and stored feedback.
- CSV export of sprint history from the shared database.
- File storage for artifact uploads on the iMac-hosted app storage, with paths stored in the shared database.

## Monetization

- Buyer: Maya, a 34-year-old career switcher moving from operations to data analytics, with 5 hours per week and a $49 budget for a 2-week sprint.
- Price: $49 per sprint or $29/month for sprints plus a weekly review.
- What paying adds beyond the free app: a human review of the learner’s artifact and a next-sprint recommendation.
- First paid test: Maya pays $49 for one 2-week data-analytics sprint by Nov 28, 2026, completes one artifact, and books the next sprint.

Distribution: First channel: D'Vaughn's LinkedIn audience. First named customer/community: Maya, a 34-year-old career switcher from operations to data analytics, and her local career-switcher Discord group.

Success check: One switcher pays $49, completes one artifact, and books the next sprint. Secondary usage counts, such as visitors completing a sprint, are not the success check.

## Explicit rules and seed data

Sprint Generation Rule:

Keyword map:
- analytics, data, python, SQL, dashboard → Data Analytics
- web, html, css, website, landing page → Web Development
- excel, spreadsheet, pivot, formulas → Spreadsheet Automation
- sales, copy, email, landing page → Sales Copywriting
- project, plan, manager, roadmap → Project Management
- prompt, writing, AI writing → Prompt Writing

Sprint table:

| Goal category | Level | Time available | 2-week task list | 3 resource links | Checkpoint |
|---|---:|---:|---|---|---|
| Data Analytics | Beginner | 5 hrs/week | 1. Install Python and Jupyter. 2. Load a sample CSV. 3. Clean one column. 4. Make one chart. 5. Write a 1-page insight. 6. Present the insight to a manager. | https://www.python.org, https://www.kaggle.com/datasets, https://support.google.com/docs/answer/185368 | Submit one 1-page insight by end of week 2. |
| Web Development | Beginner | 5 hrs/week | 1. Create a simple web page. 2. Add CSS styling. 3. Add one image. 4. Add one form. 5. Deploy the page to a live URL. 6. Write a 1-page project summary. | https://developer.mozilla.org/en-US/docs/Web/HTML, https://developer.mozilla.org/en-US/docs/Web/CSS, https://pages.github.com | Publish one live web page by end of week 2. |
| Spreadsheet Automation | Beginner | 5 hrs/week | 1. Import a sample CSV into Google Sheets. 2. Create one pivot table. 3. Add one formula. 4. Create one dashboard. 5. Write a 1-page summary. 6. Share the summary with a manager. | https://support.google.com/docs/answer/185368, https://support.google.com/docs/answer/185368, https://support.google.com/docs/answer/185368 | Submit one pivot-table dashboard by end of week 2. |
| Sales Copywriting | Beginner | 5 hrs/week | 1. Write one landing-page headline. 2. Write one product description. 3. Write one email draft. 4. Test two headlines. 5. Write a 1-page offer summary. 6. Send the offer summary to a manager. | https://www.copywriting.com, https://www.hubspot.com, https://www.mailchimp.com | Submit one landing-page copy draft by end of week 2. |
| Project Management | Intermediate | 5 hrs/week | 1. Define one project goal. 2. Create a 2-week task list. 3. Identify three risks. 4. Create a weekly review checklist. 5. Write a 1-page status report. 6. Present the status report to a manager. | https://www.atlassian.com, https://www.notion.com, https://www.trello.com | Submit one 1-page status report by end of week 2. |
| Prompt Writing | Beginner | 5 hrs/week | 1. Write one prompt for a job task. 2. Write one prompt for a manager update. 3. Write one prompt for a customer email. 4. Compare two outputs. 5. Write a 1-page prompt guide. 6. Share the guide with a manager. | https://www.openai.com, https://www.promptingguide.ai, https://www.huggingface.co | Submit one 1-page prompt guide by end of week 2. |

Fallback rule: If the goal does not match the keyword map, use the Data Analytics Beginner row.

Next Action Rule:
- If the checkpoint is marked complete and the artifact is marked complete, show: “Book the next sprint: choose the next goal from the Sprint Generation Rule table.”
- If the checkpoint is not complete, show: “Finish the checkpoint: submit the artifact.”
- If the artifact is complete but the checkpoint is not, show: “Add the checkpoint evidence: attach the artifact file or paste the artifact text.”

Progress bar rule:
- Progress = completed checklist items / total checklist items × 100.
- Progress is stored in `learning_user_sprints.progress_percent` and updated when checklist items are completed.

Reflection box rule:
- Reflection text is saved in `learning_reflections` in the shared database.
- The app sends reflection text to the shared database; it is not browser-only.

Artifact status rule:
- `learning_artifacts.review_status` starts as `submitted`.
- Reviewer feedback moves status to `reviewed` for paying users.
- Free users can submit artifacts but cannot receive reviewer feedback.

Sprint status rule:
- `learning_user_sprints.status` starts as `active`.
- It becomes `completed` when all checklist items are complete and the artifact is submitted.
- It becomes `reviewed` when a reviewer saves feedback for the artifact.

Out of scope for this app: full LMS, grading, certificates, AI tutor, mobile app, peer benchmarks, live chat, and large content library.

## Error handling

- If goal does not match keyword map, app uses fallback sprint and shows a note.
- If artifact upload fails, app keeps form data and shows retry.
- If Stripe webhook fails, app retries and logs event in `learning_billing_events`.
- If shared DB is unreachable, app shows a connection error and does not lose app code.

## Preproduction branding: SprintLoop

- App name: SprintLoop.
- Logo/mark direction: A circular loop made from four short chevrons, representing a 2-week sprint cycle ending in a review arrow.
- Color palette: Ember `#E4572E`, Slate `#22303A`, Paper `#F7F4EE`, Moss `#2E6F4F`.
- Typography pairing: Space Grotesk for headings, IBM Plex Sans for body text.
- Voice/tone: Direct, practical, coach-like; it says “do this next” without hype.
- Brand application: The starter kit theme config sets CSS variables for Ember, Slate, Paper, and Moss; the SprintLoop mark appears in the header and billing pages.
- Brand fit: The palette and typography feel like a career-switching coach, not a generic learning platform.
