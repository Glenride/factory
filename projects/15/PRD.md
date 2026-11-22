# PRD — #15 Proactive background AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The thesis cannot be proven by a static mock. This PRD narrows to a viable real app: import calendar/inbox/task data, run rule-based proactive suggestions, and let users accept/edit/ignore. Full live Gmail/Calendar OAuth is out of scope unless added to the starter kit.

Source thesis: "build for life after the chat box. Typing prompts already feels old. The best AI products won't look like chatbots at all, they'll just sit in the background and proactively handle things."

Problem: Chat boxes make users do the work: they must notice a need, type a prompt, provide context, and wait.
The prototype is a static storyboard mock that shows what an ambient assistant could look like.
It does not observe real context, connect to real tools, or prove proactive intelligence.

User: Priya, 34, operations manager at a 12-person agency.
She is drowning in calendar, inbox, tasks, and recurring workflows.
She loses 2–3 hours per week chasing replies, meeting prep, and overdue invoices.
She would pay $20/mo if an assistant could surface the next action without her typing a prompt.

Monetization:
- Buyer: Priya, operations manager at a 12-person agency, drowning in inbox and calendar.
- Price: $20/mo (proposal, unverified).
- What paying adds beyond the free page: real stored calendar/inbox/task data via imports, real task status, and actions that execute inside the app: create reminder, flag invoice, save draft reply.
- First paid test: Priya signs a paid pilot for $20/mo for the real ambient assistant by Dec 1, 2026.

Distribution: First channel: D'Vaughn's X/Threads via the bot; first named customer: Priya, operations manager at a 12-person agency.

Success check: Priya signs a paid pilot for $20/mo for the real ambient assistant and accepts one suggestion in the app; usage counts are secondary.

Core loop:
- Priya signs in through Albert Pass WorkOS.
- The app loads seed data and any imported calendar/inbox/task rows.
- The rule engine scans stored rows for signals.
- Suggestions appear on Dashboard without a chat prompt.
- Priya accepts, edits, ignores, or snoozes a suggestion.
- The app writes the action to Postgres and logs it.
- Scheduled Laravel jobs re-run rules and surface new suggestions.
- Stripe limits free and Pro usage.
- The paid pilot succeeds when Priya accepts one real suggestion.

App pages:
- Landing: explains the app, shows a non-interactive preview from seed data, and links to sign-in; no fake buttons.
- Sign-in: uses the shared Albert Pass WorkOS application; after WorkOS callback, the app creates or updates the user profile and redirects to Dashboard.
- Dashboard/Home: shows today’s top suggestions, pending actions, imported source counts, next scheduled rule run, and quick filters.
- Dashboard actions: Accept, Edit, Ignore, and Snooze update the suggestion record and action log in Postgres.
- Inbox: lists imported inbox messages with sender, subject, received date, status, and rule hits.
- Inbox actions: Import CSV/JSON stores rows in Postgres; Mark read/unread updates message status; Open message shows body and related suggestions.
- Calendar: lists imported calendar events with title, start/end, attendees, and status.
- Calendar actions: Import ICS/CSV stores events in Postgres; Add reminder creates a task and action log entry; Snooze event creates a future review task.
- Tasks: lists tasks with title, due date, priority, status, and source.
- Task actions: Add task, Complete, Snooze, and Delete update the task table and audit trail.
- Suggestions: lists all generated suggestions by score, signal, status, and created date.
- Suggestion actions: Edit saves a revised suggestion body; Accept creates an action; Ignore closes the suggestion; Snooze sets a future review time.
- Rules: shows the rule table and keyword map.
- Rule actions: Enable/Disable, edit score, edit suggestion, and Save update the rule table and trigger a re-run for the current user.
- Imports: accepts CSV/JSON/ICS files, validates columns, stores import status, and creates calendar/inbox/task rows.
- Import actions: Download sample file serves seed data from the database; Retry import reprocesses the stored file.
- Reminders: lists scheduled reminder actions for accepted suggestions.
- Reminder actions: Snooze, Complete, and Delete update reminder status and the action log.
- Activity log: shows all accepted, edited, ignored, snoozed, imported, and reminder actions.
- Activity actions: Filter by date, type, and status; Export CSV writes an export audit row.
- Reports: shows suggestion counts, accepted actions, ignored actions, and rule effectiveness.
- Report actions: Generate report runs a query against stored rows; Download CSV creates an export record.
- Settings: lets the user set timezone, notification preferences, import limits, and connected source names.
- Settings actions: Save writes to the profile table; Reset demo data restores seed records for the current user.
- Billing: shows current plan, Stripe subscription status, upgrade to Pro, cancel, and payment history.
- Billing actions: Upgrade calls Stripe Checkout; Cancel calls Stripe; webhook updates subscription state.

Rules and seed data:
- Sample meetings: “Client kickoff 10:00,” “Budget review 14:00,” “Vendor call 16:00.”
- Sample unread emails: Sarah reply needed, invoice overdue, boss deadline, newsletter.
- Sample open tasks: “Prepare Q2 report,” “Renew domain.”
- Sample deadlines: “Invoice due today,” “Q2 report due Friday.”
| Signal | Score | Suggestion | Status after Accept |
|---|---:|---|---|
| Invoice overdue | 3 | Flag overdue invoice | Waiting for approval |
| Meeting within 2 hours | 2 | Prepare meeting brief | Draft ready |
| Reply requested | 1 | Draft reply to Sarah | Draft ready |
| Newsletter | 0 | Ignore | No action |
- Keyword map: “kickoff” or “review” + meeting within 2 hours → “Prepare meeting brief”.
- Keyword map: sender contains “Sarah” + subject contains “reply” → “Draft reply to Sarah”.
- Keyword map: subject contains “invoice” or task status contains “overdue” → “Flag overdue invoice”.
- Seed rule rows are inserted into `afterthought_rules` on first user sign-in.
- Seed calendar rows are inserted into `afterthought_calendar_events`.
- Seed inbox rows are inserted into `afterthought_inbox_messages`.
- Seed task rows are inserted into `afterthought_tasks`.

Data model:
- Shared database: the app connects to the iMac-hosted Postgres database through env config (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`).
- Disconnecting means the app stops pointing at the shared database; the app itself is not lost.
- Namespaced tables: all app tables are prefixed with `afterthought_` in the shared database; there is no per-app database.
- Shared storage: users, imports, calendar events, inbox messages, tasks, rules, suggestions, actions, reminders, exports, and billing subscription status are stored in the shared Postgres database.
- Browser-local only: transient UI filters, unsaved draft text before submit, and temporary toast messages stay in the browser; they are not persisted as product state.
- Seed data ships on day one: the sample meetings, emails, tasks, deadlines, rules, and keyword map above are inserted as demo records for the first signed-in user.
| table | columns | stores |
|---|---|---|
| afterthought_users | id, workos_user_id, email, name, created_at, updated_at | WorkOS identity and app user record |
| afterthought_profiles | user_id, timezone, notification_preferences, import_limit, plan, created_at, updated_at | user settings and plan state |
| afterthought_sources | id, user_id, type, name, source_ref, imported_at | imported calendar, inbox, or task source metadata |
| afterthought_calendar_events | id, user_id, source_id, title, start_at, end_at, attendees, status, created_at | imported calendar events |
| afterthought_inbox_messages | id, user_id, source_id, sender, subject, body, received_at, status, created_at | imported inbox messages |
| afterthought_tasks | id, user_id, title, due_at, priority, status, source_id, created_at, updated_at | task records and status |
| afterthought_rules | id, user_id, name, signal, score, suggestion, status_after_accept, keyword_map, enabled, created_at, updated_at | proactive rule definitions |
| afterthought_rule_runs | id, user_id, rule_id, started_at, completed_at, status, suggestions_created | rule execution audit |
| afterthought_suggestions | id, user_id, rule_id, signal, score, title, body, status, created_at, accepted_at, snoozed_until | generated proactive suggestions and status |
| afterthought_actions | id, user_id, suggestion_id, action_type, payload, status, created_at, updated_at | accepted, edited, ignored, snoozed, or reminder actions |
| afterthought_reminders | id, user_id, suggestion_id, due_at, message, status, created_at, updated_at | scheduled reminder actions for accepted suggestions |
| afterthought_imports | id, user_id, file_name, file_type, rows_imported, status, created_at | import audit and validation results |
| afterthought_exports | id, user_id, file_name, file_type, rows_exported, created_at | export audit for suggestion and action history |
| afterthought_billing_subscriptions | id, user_id, stripe_customer_id, stripe_subscription_id, plan, status, current_period_end, updated_at | Stripe subscription state per app |

Auth:
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride).
- This app registers only its own callback/redirect URL under that one WorkOS application.
- There is no per-app WorkOS application, no per-app WorkOS client ID, and no per-app WorkOS API key.
- Visitor: can view the landing page and preview seed data; cannot import, accept suggestions, or change settings.
- Signed-in free user: can import one CSV/JSON/ICS file, view suggestions, accept/edit/ignore/snooze suggestions, and view billing.
- Paying user: can import unlimited files, run scheduled rule checks, export suggestion/action history, and receive reminder actions for accepted suggestions.
- WorkOS callback creates or updates `afterthought_users` and redirects to Dashboard.
- Logout clears the app session but does not delete stored app data.
- Role rules are enforced in Laravel controllers and middleware.
- WorkOS user identity is stored as `workos_user_id`; no app-specific WorkOS credentials are created.

Billing:
- Stripe is the only billing provider, built into the factory Laravel starter kit.
- Stripe products, prices, and webhook secret are per-app.
- Free plan: one import, limited rule runs, no export, no scheduled reminders.
- Pro plan: $20/mo, unlimited imports, scheduled rule runs, export, reminder actions, and priority rule editing.
| plan | price | Stripe action | app effect |
|---|---:|---|---|
| Free | $0 | no subscription | limited imports and manual rule runs |
| Pro | $20/mo | Stripe Checkout subscription | unlimited imports, scheduled rules, export, reminders |
- On subscribe: Stripe Checkout creates a subscription; the Stripe webhook updates `afterthought_billing_subscriptions` and the profile plan field.
- On cancel: subscription status becomes canceled; the app keeps data but downgrades to Free after the current period ends.
- On failed payment: Stripe retries; after the grace period the app downgrades to Free and shows a billing notice on Dashboard and Billing.
- Billing page shows current plan, next charge date, cancel button, and payment history from Stripe webhooks.
- Plan limits are checked before imports, exports, and scheduled rule runs.
- Stripe webhook events are stored in `afterthought_billing_subscriptions` for audit.

Hosting:
- The app is served live from the iMac at a live URL per app.
- The Laravel app runs live on the iMac using the factory Laravel starter kit.
- The shared Postgres database is also hosted on the same iMac.
- Config is env-driven: app URL, WorkOS callback URL, Stripe webhook URL, database credentials, and app namespace are set in env files.
- No hard-coded URLs.
- No Cloudflare Pages, Workers/Functions, or D1.
- The app can be disconnected from the shared database by changing env config; the app code remains intact.
- Laravel routes serve landing, dashboard, inbox, calendar, tasks, suggestions, rules, imports, reminders, activity, reports, settings, and billing.
- Laravel scheduler runs rule re-checks and reminder jobs.
- Stripe webhook endpoint is exposed through the live app URL.
- WorkOS callback endpoint is exposed through the live app URL.

What the real build adds:
- Replaces the static prototype with a Laravel app using the factory Laravel starter kit.
- Adds WorkOS sign-in through Albert Pass and Stripe billing through the starter kit.
- Adds a shared Postgres data model for imports, rules, suggestions, actions, reminders, exports, and billing status.
- Adds real import handling for CSV/JSON/ICS files instead of hardcoded page data.
- Adds a rule engine that scores signals and creates suggestions from stored calendar, inbox, and task rows.
- Adds Accept/Edit/Ignore/Snooze as database writes with an action log, not page-only status changes.
- Adds scheduled Laravel jobs that re-run rules and surface new proactive suggestions.
- Adds billing pages, Stripe webhooks, plan limits, and subscription state.
- Adds settings, export, import audit, and user-specific rule editing.
- Adds reminders for accepted suggestions using Laravel scheduled jobs and Postgres rows.
- Adds activity log and reports so Priya can see what the assistant noticed and acted on.
- Removes localStorage persistence, static mock-only behavior, and any “no backend” assumptions.

What NOT to build:
- No chat interface.
- No prompt input.
- No localStorage-only persistence.
- No static mock as the product.
- No autonomous irreversible external actions.
- No per-app WorkOS application, client ID, or API key.
- No Cloudflare Pages, Workers/Functions, or D1.
- No non-Stripe billing provider.
- No multi-agent orchestration.
- No long reasoning traces.
- No mobile app.

Success metrics:
- Priya signs a paid pilot for $20/mo.
- Priya accepts at least one suggestion in the app.
- At least one import creates calendar, inbox, or task rows.
- At least one rule run creates a suggestion from stored data.
- Stripe subscription status is active after payment.
- An accepted suggestion creates an action log entry.
- A scheduled reminder appears in Reminders.

Preproduction branding: Afterthought
- App name: Afterthought — a proactive background operations assistant for busy operators.
- Logo/mark direction: a small circular dial with a quiet dot moving behind a desk line; the mark suggests something working in the background, not a chat bubble.
- Logo variants: full wordmark for landing, dial-only mark for app icon, dot-on-line mark for loading state.
- Color palette: Ink #162028, Paper #F7F4EF, Amber #E4B363, Slate #5A6672, Moss #3C6E57.
- UI color use: Ink for text and primary buttons, Paper for surfaces, Amber for action highlights, Slate for secondary text, Moss for completed actions.
- Typography pairing: Space Grotesk for headings, IBM Plex Sans for body, IBM Plex Mono for rule scores and timestamps.
- Voice/tone: calm, direct, and operator-minded; it says “I noticed this” and “here is the next action,” never “ask me anything.”
- Brand application: the starter kit theme config uses these colors, fonts, and logo direction; no image files are required.
- Distinct identity: Afterthought reads as quiet, operational, and proactive, not generic modern SaaS.
- Accessibility: high-contrast Ink on Paper, Amber reserved for actionable states, mono timestamps for scanability.
- Brand fit: the identity matches Priya’s need for calm, reliable background help rather than a chatbot.
