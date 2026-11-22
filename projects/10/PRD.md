# PRD — #10 Rooms that push back on your ideas

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Revised as a real working app on the factory Laravel starter kit.

Source thesis: "build for people who miss being told they're wrong. AI agrees with everything you say now. Real rooms where smart people actually push back on your ideas are becoming a luxury."

Open question: A full AI disagreement engine is not buildable in this stack without external AI services. The viable real app is a rule-based critique room plus human expert review, stored in the shared database and paid through Stripe.

## Viable app scope
The app is a real disagreement room, not a static demo.
A user signs in, creates an idea, receives rule-based critique, saves revisions, and can pay for a human expert review.
The app does not claim to generate novel reasoning beyond seeded rules and human review.
The static prototype remains the design reference only.

## App thesis
Problem: AI increasingly agrees with users, and real rooms where smart people push back are rare. People miss being told they are wrong when making decisions, building ideas, or testing plans.
User: Alex, a 34-year-old solo founder who just launched a product and is about to lose $5,000 on a pricing decision. Secondary users: founders, writers, researchers, and managers with a decision to make.
Core loop: A signed-in user submits an idea with context, receives Skeptic, Operator, and Contrarian critique from seeded rules, gets a verdict, revises, and can request an expert-reviewed session.

## Monetization
Buyer: Alex, a 34-year-old solo founder with a pricing decision.
Price: $25 per expert-reviewed critique session, proposal; $49/mo for one room a week, proposal.
What paying adds beyond the free page: D’Vaughn writes a human expert critique instead of the hardcoded template cards.
First paid test: Alex pays $25 for one expert-reviewed critique session by December 21, 2026.

## Distribution
First channel: D’Vaughn’s Den; first named customer/community: Alex, a solo founder in the Den with a pricing decision.

## Success check
Alex pays $25 for one expert-reviewed critique session and revises the idea based on one objection. Secondary: the app records at least one revision in the shared database for the tester’s account.

## App pages
| Page | What it does | End-to-end behavior |
|---|---|---|
| Landing | Explains the disagreement room and invites sign-in. | Shows problem, sample persona cards, pricing, and a “Start a room” button that redirects to Albert Pass WorkOS sign-in. |
| Sign in | WorkOS authentication page. | User signs in through the shared Albert Pass WorkOS application; the app creates or updates an app user row and redirects to Dashboard. |
| Dashboard/home | Shows saved ideas, recent sessions, and next actions. | Lists ideas from `pushback_rooms_ideas`; each row opens its Room; shows free critique status, paid session status, and “New idea” button. |
| New idea | Collects the idea and context. | Fields for title, idea text, goal, audience, constraints, confidence 1-10, and topic dropdown; “Create room” saves to database, runs topic map, creates critique cards and verdict. |
| Room | Runs the rule-based critique. | Shows persona cards from seed rules, verdict, revision textarea, “Save revision” button, and “Request expert review” button; revision saves a new idea version and re-runs rules. |
| Revision history | Shows saved versions of an idea. | Lists each saved revision with timestamp, verdict, and persona cards; “Open latest” button loads the current Room. |
| Session | Shows the paid expert review workflow. | User selects session date; app creates session row; expert sees queued session; expert submits critique text and verdict; user sees final critique and can mark “Revised based on objection”. |
| Expert queue | Internal operator page for D’Vaughn. | Shows sessions awaiting expert review; expert opens session, writes critique, saves it, and marks session complete. |
| Settings/account | Account profile and saved ideas. | Shows WorkOS email, plan status, saved ideas, revision history, and “Delete idea” button that soft-deletes the idea row. |
| Billing | Stripe plan management. | Shows free, $25 session, and $49/mo plans; subscribe button creates Stripe subscription; cancel button stops future sessions; failed payment shows retry link. |

## Core feature behavior
| Feature | How it works end to end | Data written |
|---|---|---|
| Idea creation | User submits title, idea text, goal, audience, constraints, confidence, and optional topic override. | `pushback_rooms_ideas` row. |
| Topic selection | If topic is not overridden, the app scans the idea text for seeded keywords and selects pricing, hiring, product, or strategy. | `topic` column. |
| Persona critique | The app selects three persona rules for the chosen topic and creates Skeptic, Operator, and Contrarian cards. | `pushback_rooms_critiques` rows. |
| Verdict calculation | The app applies the verdict scoring table to confidence and filled context fields. | `pushback_rooms_verdicts` row. |
| Revision | User edits the idea text and context, then saves; the app stores a revision and re-runs topic, critique, and verdict. | `pushback_rooms_revisions`, `pushback_rooms_critiques`, `pushback_rooms_verdicts`. |
| Expert session | A paying user requests a session; the app creates a queued session and shows it in the expert queue. | `pushback_rooms_sessions` row. |
| Expert review | D’Vaughn writes critique text and verdict; the app saves it and marks the session complete. | `pushback_rooms_expert_reviews` row. |
| Billing | Stripe creates payment or subscription; the app updates plan status and unlocks expert review. | `pushback_rooms_payments` row. |

## End-to-end flows
Create room: user signs in, opens New idea, fills fields, clicks Create room, app saves idea, selects topic, creates persona cards, calculates verdict, redirects to Room.
Revise room: user edits idea text, clicks Save revision, app stores revision, re-runs rules, updates Room, and shows revision history.
Pay for session: user opens Billing, chooses $25 session, Stripe payment succeeds, app creates session, user opens Session, expert later writes critique, user sees final critique.
Weekly room: monthly subscriber opens Dashboard, app shows next weekly session slot, user schedules session, expert queue receives it, completed session appears in Dashboard.
Failed payment: Stripe payment fails, Billing shows retry link, Session page remains locked, no expert session is created.
Cancel plan: user clicks Cancel, Stripe cancels subscription, app stops future weekly sessions, completed sessions remain visible.

## Data model
All app tables live in the shared iMac-hosted Postgres database, namespaced by `pushback_rooms`.
The app connects to the shared database through env config; disconnecting the env stops the app from using the shared database but does not delete the app code or app identity.
There is no per-app database.
The factory Laravel starter kit handles the shared database connection.
| Table | Columns | What it stores |
|---|---|---|
| `pushback_rooms_users` | `id`, `workos_user_id`, `email`, `role`, `plan_status`, `created_at`, `updated_at` | App-specific profile, role, and plan status; WorkOS identity comes from Albert Pass. |
| `pushback_rooms_ideas` | `id`, `user_id`, `title`, `idea_text`, `goal`, `audience`, `constraints`, `confidence`, `topic`, `status`, `deleted_at`, `created_at`, `updated_at` | The user’s idea and context; `status` is draft, critiqued, revised, or expert-reviewed. |
| `pushback_rooms_critiques` | `id`, `idea_id`, `persona`, `objection`, `question`, `test`, `created_at` | Rule-based persona cards generated from seed rules. |
| `pushback_rooms_verdicts` | `id`, `idea_id`, `verdict`, `reason`, `created_at` | Verdict calculated from confidence and filled context fields. |
| `pushback_rooms_revisions` | `id`, `idea_id`, `user_id`, `idea_text`, `goal`, `audience`, `constraints`, `confidence`, `topic`, `created_at` | Each saved revision of an idea. |
| `pushback_rooms_sessions` | `id`, `idea_id`, `user_id`, `status`, `scheduled_at`, `expert_id`, `created_at` | Paid expert review sessions; status is queued, in_review, complete, or cancelled. |
| `pushback_rooms_expert_reviews` | `id`, `session_id`, `expert_name`, `critique_text`, `verdict`, `created_at` | Human expert critique saved after payment. |
| `pushback_rooms_payments` | `id`, `user_id`, `stripe_payment_id`, `plan`, `amount`, `status`, `created_at` | Stripe payment and subscription status used by billing pages. |
| `pushback_rooms_topic_keywords` | `id`, `keyword`, `topic` | Seed topic keyword map used to select topic. |
| `pushback_rooms_persona_rules` | `id`, `topic`, `persona`, `objection`, `question`, `test` | Seed persona critique dataset. |
| `pushback_rooms_verdict_rules` | `id`, `condition`, `verdict` | Seed verdict scoring rules. |
Seed data ships on day one: the topic keyword map, persona critique dataset, and verdict scoring table below are inserted into the shared database as rule tables.
Browser-local state is limited to unsaved form input before submit; saved ideas, revisions, sessions, payments, and critiques are stored in the shared database.

## Auth
Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
Visitor: can view landing, sample persona cards, pricing, and sign-in.
Signed-in free user: can create an idea, run rule-based critique, save revisions, view saved rooms, and view session status.
Paying user: can request an expert-reviewed session, receive the human critique, and use weekly room access if on the monthly plan.
Expert/operator: D’Vaughn can access the Expert queue only through an authenticated account with `expert` role.
Auth rules: every Room, Session, Settings, Billing, and Expert queue page requires an Albert Pass WorkOS session; the landing page does not.

## Billing
Stripe billing is built into the factory Laravel starter kit; Stripe products, prices, and webhook secret are per-app.
Free plan: rule-based critique only; no expert review.
$25 one-time plan: unlocks one expert-reviewed critique session for one saved idea.
$49/mo plan: unlocks one expert-reviewed room per week and dashboard access to all saved rooms.
On subscribe: Stripe creates a subscription or payment intent; app sets plan status in `pushback_rooms_payments` and enables the Session page.
On cancel: Stripe cancels the subscription; app stops future weekly sessions but keeps completed sessions and saved ideas.
On failed payment: Stripe marks payment failed; app disables expert review and shows retry link on Billing.
Billing pages: Billing shows current plan, next session date, payment status, and cancel/retry actions.

## Hosting
The app runs live on the iMac as a Laravel app served at an env-configured live URL.
The shared Postgres database is also hosted on the same iMac.
The app connects to the shared database through env config; if the shared database connection is removed, the app stops using stored rooms but remains deployable and can be reconnected.
No hard-coded URLs are used.

## What the real build adds
Beyond the static prototype page, the real app adds Albert Pass WorkOS accounts, shared database persistence, rule-based critique generation, revision history, expert queue, Stripe billing, dashboard, settings, and session status.
The static page remains the design reference only; it is not the product.
Every button performs a database action: create idea, save revision, request session, submit expert critique, subscribe, cancel, or delete idea.
No page is a stub: each page has real data, real actions, and real status changes.

## Explicit rules and seed data
### Topic keyword map
| Keyword in idea | Topic selected |
|---|---|
| price, pricing, revenue, margin, discount | pricing |
| hire, recruit, team, staffing, talent | hiring |
| feature, product, MVP, launch, roadmap | product |
| strategy, positioning, growth, plan, direction | strategy |
| no keyword match | strategy |

### Persona critique dataset
| Topic | Persona | Objection | Question | Test |
|---|---|---|---|---|
| pricing | Skeptic | The price may be too high for the first customer segment. | What is the cheapest version that still proves value? | Offer a limited pricing test to 10 prospects. |
| pricing | Operator | Pricing changes create support and billing friction. | Who updates the price, and how is it communicated? | Run one manual pricing experiment before changing the product. |
| pricing | Contrarian | The price may be too low to signal seriousness. | Would a higher price change buyer behavior? | Test a premium version against the current version. |
| hiring | Skeptic | The role may not be necessary yet. | Can the task be done by an existing person or a contractor? | Try the role as a 2-week contract before hiring. |
| hiring | Operator | Hiring adds onboarding, management, and cost. | Who owns the role after hire? | Define one measurable output for the first 30 days. |
| hiring | Contrarian | The hire may solve a symptom, not the real bottleneck. | What problem would disappear if this role did not exist? | Map the workflow before hiring. |
| product | Skeptic | The feature may not be the thing customers actually want. | What evidence proves customers care? | Interview 5 customers before building. |
| product | Operator | The feature may create maintenance and support load. | Who maintains it after launch? | Build the smallest version that can be supported. |
| product | Contrarian | The product may be too broad for the first user. | What is the narrowest use case that still matters? | Test one core use case only. |
| strategy | Skeptic | The plan may depend on assumptions that are not tested. | What must be true for this plan to work? | Identify the riskiest assumption and test it first. |
| strategy | Operator | The plan may lack execution capacity. | Who does the work, and when? | Break the plan into one 2-week milestone. |
| strategy | Contrarian | The strategy may be optimizing for the wrong outcome. | What would success look like if the current goal is wrong? | Define an alternative success metric. |

### Verdict scoring table
| Condition | Verdict |
|---|---|
| Confidence 1–3, or goal is empty | Weak |
| Confidence 4–6, and at least one context field is filled | Mixed |
| Confidence 7–10, and goal, audience, and constraints are filled | Strong |

## Build notes
Migrations create the `pushback_rooms_*` tables in the shared Postgres database.
Seeders insert the topic keyword map, persona critique dataset, and verdict scoring table on first deploy.
The app reads database connection settings from env config; the shared database is not created by this app.
The starter kit handles WorkOS auth and Stripe billing; this PRD specifies app pages, tables, plans, roles, and seed rules.
The app must not rely on localStorage for saved rooms, sessions, payments, or revisions.

## Acceptance criteria
A visitor can reach the landing page without an account.
An Albert Pass WorkOS user can create a room and see three persona cards from the seeded rules.
A user can save a revision and see the revision in Revision history.
A paying user can create a session and see it in the Expert queue.
An expert can submit a critique and the user sees it in the Session page.
Stripe subscription status appears in Billing and controls access to expert review.
Deleting an idea soft-deletes it from the shared database and removes it from Dashboard.

## Out of scope
No real-time video rooms.
No multiplayer chat rooms.
No voice rooms.
No mobile app.
No social feed.
No external AI reasoning engine.

## Preproduction branding: Friction Room
App name: Friction Room.
Logo/mark direction: A split compass needle pointing toward a question mark, drawn as two opposing arrows meeting at a center point.
Color palette: Ink Black `#111111`, Paper Cream `#F7F3E8`, Amber Warning `#E5A73C`, Slate Gray `#5A6572`, Red Pushback `#C62828`.
Typography pairing: Space Grotesk for headings, IBM Plex Mono for labels and verdict badges.
Voice/tone: Direct, skeptical, and practical; the app says “show your work” and “test the weak part” without flattery.
Brand application: The starter kit theme config uses these colors, fonts, and mark direction; no image files are required.
Brand tokens: `ink-black`, `paper-cream`, `amber-warning`, `slate-gray`, `red-pushback`.
UI direction: dark borders, cream background, amber verdict badges, red objection highlights, monospace test cards.
Distinctiveness: Friction Room looks like a critique ledger, not a productivity dashboard or generic SaaS app.
