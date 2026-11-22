# PRD — #23 Caregiving support for families

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none — the idea is buildable, sellable, and shippable as a real app.

Source thesis: "build for the caregiving wave. The population is aging fast, tens of millions are caring for parents, and the whole burden is landing on families with no support."

App: CareLoop — a family caregiving coordination app for one household.
Problem: Aging parents need help with medications, appointments, household tasks, finances, and emotional support; families need one shared dashboard for what is due, assigned, and missing.
User: Maya Rivera, 42, a project manager caring for her 78-year-old mother after a fall. She needs one family dashboard showing what is overdue, assigned, and due today.
Core loop: Capture care needs, assign helpers, calculate due status, surface the next action, and generate a copyable care summary.

## Stack fit
- Built from the factory Laravel starter kit with WorkOS auth and Stripe billing.
- Uses one shared iMac-hosted Postgres database namespaced by app.
- The app connects to the shared database through env config.
- Disconnecting the env stops the app from pointing at the shared database without losing the app code.
- Stripe products, prices, and webhook secret are per-app; WorkOS auth is shared through Albert Pass.

## App pages
Every page is server-rendered Laravel; no page is a placeholder.
| Page | What it does | How it works end to end |
|---|---|---|
| Landing | Explains CareLoop and invites sign-in | Sign-in button opens WorkOS; pricing button opens Billing; no care data is stored before sign-in. |
| Sign-in | WorkOS sign-in and account creation | Sign-in uses the shared Albert Pass WorkOS application; after sign-in, the app creates a CareLoop workspace if none exists. |
| Dashboard/Home | Shows parent profile, due list, next action, and quick add | Dashboard queries careloop_tasks, careloop_medications, and careloop_appointments; due status and next action are computed from rule tables. |
| Care tasks | Add, edit, complete, and delete tasks | Add task saves to careloop_tasks; due status updates from due_date; Mark done updates status; Delete removes row. |
| Medications | Manage medication schedule and refill dates | Add medication saves to careloop_medications; refill_due_date feeds due status; Mark done records refill status. |
| Appointments | Manage provider visits and follow-ups | Add appointment saves to careloop_appointments; date/time feeds due status; Mark done updates status. |
| Helpers | Add family helpers and assign tasks | Add helper saves to careloop_helpers; assigning a helper updates careloop_tasks.assigned_helper_id; helper name appears in dashboard and summary. |
| Summary | Generate a plain-text care summary | Summary reads workspace tasks, medications, appointments, and helpers; Copy summary copies the generated text to clipboard. |
| Settings/account | Edit parent name, workspace name, and account profile | Parent name saves to careloop_workspaces; account profile updates WorkOS-linked user fields stored in careloop_users. |
| Billing | Subscribe, cancel, and view plan status | Stripe checkout creates a subscription; Stripe status updates careloop_subscriptions; paid features unlock or disable based on subscription status. |

## Buttons and fields
- Add task: title, due date, category, helper, notes; Save inserts into careloop_tasks.
- Mark done: updates careloop_tasks.status to done.
- Delete task: removes careloop_tasks row.
- Add medication: medication_name, dose, frequency, refill_due_date, notes; Save inserts into careloop_medications.
- Mark medication done: updates careloop_medications.status.
- Add appointment: provider, date, time, location, notes; Save inserts into careloop_appointments.
- Mark appointment done: updates careloop_appointments.status.
- Add helper: name, role, email; Save inserts into careloop_helpers.
- Assign helper: dropdown updates careloop_tasks.assigned_helper_id.
- Copy summary: generates plain text from workspace rows and copies it to clipboard.
- Subscribe: opens Stripe checkout for Family Plan or Setup Plan.
- Cancel: calls Stripe cancellation and updates careloop_subscriptions.status.

## Feature flows
- Add task: user enters title, due date, category, helper, and notes; Save inserts a row; Dashboard recomputes due status and next action.
- Mark done: user clicks Mark done; status updates; task moves to completed list.
- Assign helper: user selects helper; task assignment updates; helper name appears in dashboard and summary.
- Generate summary: Summary page queries workspace rows; Copy summary copies generated text.
- Subscribe: Billing page opens Stripe checkout; subscription status unlocks paid features.

## Data model (Laravel migrations)
All tables live in the shared iMac-hosted Postgres database, namespaced with careloop_. There is no per-app database. The app connects to the shared database through env config; disconnecting the env stops the app from pointing at the shared database without losing the app itself.
| Table | Columns | Stores |
|---|---|---|
| careloop_workspaces | id, user_id, parent_name, workspace_name, created_at, updated_at | One caregiving household per signed-in user. |
| careloop_users | id, workos_user_id, email, name, created_at | WorkOS-linked app user identity. |
| careloop_tasks | id, workspace_id, title, category, due_date, status, assigned_helper_id, notes, created_at, updated_at | Care tasks, due dates, completion status, and helper assignment. |
| careloop_medications | id, workspace_id, medication_name, dose, frequency, refill_due_date, status, notes, created_at, updated_at | Medication schedule and refill due dates. |
| careloop_appointments | id, workspace_id, provider, date, time, location, status, notes, created_at, updated_at | Appointment log and follow-up status. |
| careloop_helpers | id, workspace_id, name, role, email, created_at | Named helpers assigned to tasks. |
| careloop_care_notes | id, workspace_id, body, created_at | Care notes and observations. |
| careloop_category_keywords | id, category, keyword | Keyword rules used to classify tasks. |
| careloop_next_action_signals | id, signal, score | Scoring rules for the next action. |
| careloop_subscriptions | id, user_id, stripe_subscription_id, stripe_customer_id, plan, status, created_at, updated_at | Stripe billing state for each app user. |

Shared database rules:
- All app tables live in the shared iMac-hosted Postgres database, namespaced with careloop_.
- There is no per-app database.
- The app connects to the shared database through env config; disconnecting the env stops the app from pointing at the shared database without losing the app itself.
- Browser storage is only for transient UI state such as filters; care data, billing state, and rule tables are stored in the shared database.

Seed data shipped on day one:
- Rule tables: due status rules, next action scoring signals, and category keyword map below.
- Sample workspace: Maya Rivera, parent: Mother, helpers: Sarah, Maya, David.
- Sample tasks, medications, appointments, and notes from the source dataset.

## Rules and seed data
Due status rule:
| Condition | Display |
|---|---|
| due_date < today | Overdue, shown in red |
| due_date = today | Due today, shown in amber |
| due_date > today | Upcoming, shown in green |
| status = done | Hidden from overdue list, shown in completed list |

Next action scoring rule:
| Signal | Score |
|---|---:|
| Overdue | +10 |
| Due today | +5 |
| Medication task | +4 |
| Appointment task | +3 |
| Household or financial task | +2 |
| Assigned to a named helper | +1 |
| Unassigned | +0 |

The app shows the task with the highest score. If scores tie, the earliest due date is shown first. If no tasks exist, the dashboard shows: "No next action yet."

Category keyword map:
| Category | Keywords that classify a task |
|---|---|
| Medication | meds, pill, dose, prescription, refill |
| Appointment | doctor, clinic, follow-up, dentist, hospital |
| Household | cleaning, groceries, laundry, bills, repairs |
| Finances | insurance, taxes, benefits, bills, payments |
| Emotional support | call, visit, check-in, talk, support |

Sample dataset seeded into careloop_tasks:
| Task | Category | Due date | Assigned to | Status |
|---|---|---|---|---|
| Refill lisinopril | Medication | 2026-11-21 | Sarah | Overdue |
| Cardiology follow-up | Appointment | 2026-11-22 | Maya | Due today |
| Grocery run | Household | 2026-11-24 | David | Upcoming |
| Call mother once | Emotional support | 2026-11-21 | None | Due today |
| Pay water bill | Finances | 2026-11-20 | Sarah | Overdue |

Copy summary rule:
The Summary page generates plain text from the workspace: "Care summary for [parent name]: Overdue: [task list]. Due today: [task list]. Assigned: [name — task]. Next action: [highest-scoring task]."

## Auth
Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps. CareLoop registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view Landing and Billing pricing, but cannot create or edit care data.
- Signed-in free user: can create one workspace, add up to 5 tasks, view due status, and copy a limited summary.
- Paying user: can add unlimited tasks, medications, appointments, helpers, notes, and full summary export.
- WorkOS sessions are enforced server-side; free limits are checked in Laravel controllers.

## Billing
Stripe is the billing provider; WorkOS is the auth provider.
- Family Plan: $12/mo.
- Setup Plan: $99 one-time.
- Subscribe: Stripe checkout creates a subscription; the app updates careloop_subscriptions and unlocks paid features.
- Cancel: Stripe marks the subscription canceled; paid features are disabled after the current billing period ends.
- Failed payment: Stripe retries the payment; the Billing page shows the failure; paid features are disabled after Stripe’s grace period.
- Plan status is stored in careloop_subscriptions and read by the dashboard to show paid or limited features.

## Hosting
- Each app has a live URL served live from the iMac by the factory Laravel starter kit.
- The app uses the shared iMac-hosted Postgres database through env config.
- The app remains deployable even if the shared database connection is removed; only the app stops pointing at the shared database.

## What the real build adds
- WorkOS sign-in and account creation.
- Stripe billing and subscription state.
- Shared Postgres data persistence instead of localStorage.
- CRUD pages for tasks, medications, appointments, helpers, notes, and settings.
- Rule tables that calculate due status and next action.
- Seed data and a generated copy summary.
- Billing page with subscribe, cancel, and plan status.
- Settings/account page for parent name and workspace name.

## Not in scope
- Full medical records system.
- HIPAA compliance.
- Provider integrations.
- AI chatbot.
- Mobile app.
- Marketplace for caregivers.
- Legal or regulatory features.

## Monetization
- Buyer: Maya Rivera, 42, adult child caring for her aging mother and coordinating tasks with siblings and helpers.
- Price: $12/mo family plan or $99 one-time setup.
- What paying adds beyond the free page: the free page is a static demo with sample data; the paid version is the editable dashboard with medication schedule, appointment log, assigned names, due list, and copy summary. Payment is handled by Stripe.
- First paid test: Maya Rivera’s family pays $12/mo via Stripe for the editable dashboard by Dec 15, 2026.

## Distribution
First channel: caregiver communities and his own audience; first named community: Caregiver Circle Facebook group.

## Success check
Maya Rivera’s family pays $12/mo and uses the dashboard twice in 7 days. Usage counts are secondary only.

## Preproduction branding: CareLoop
- Name: CareLoop — a family care coordination loop.
- Logo/mark direction: a simple looped care ribbon forming a C, with a small dot for the parent and a small dot for the helper.
- Color palette: Warm Sage #7A8B7A, Care Amber #D9822B, Slate Ink #24333B, Paper Cream #F4F1E8.
- Typography pairing: Inter for UI labels and buttons; Source Serif 4 for headings and summaries.
- Voice/tone: calm, practical, and direct; the app speaks like a dependable family coordinator, not a medical portal.
