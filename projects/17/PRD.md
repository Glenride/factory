# PRD — #17 Warm, not creepy AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none; the idea fits the decided stack as a rule-based audit app.

Viability check:
- Buildable: factory Laravel starter kit, shared Albert Pass WorkOS auth, per-app Stripe billing, shared iMac Postgres database.
- Sellable: Clarity Assistant’s product team pays $374.50 for a transparency audit.
- Shippable: a live URL lets a user sign in, create an audit, run controls, and pay.

Source thesis: "build for helpful without being creepy. AI is getting very personal very fast. Whoever figures out how to make it feel warm instead of weird owns consumer tech."

Problem: AI assistants personalize too fast, making users feel watched. The app makes one personal detail visible, explainable, and removable.

User: Maya Chen, product manager at Clarity Assistant, needs an audit app that shows how an assistant uses one personal detail transparently and lets the user remove it.

Core loop:
1. User creates an audit with sample task: "Plan a dinner for 4 people."
2. App applies detail "vegetarian" only if task contains keyword "vegetarian".
3. User runs Ask me, Why did you use this?, and Forget this; each writes a real audit event.

App pages:
| Page | What it does | How each feature works end to end |
|---|---|---|
| Landing | Shows thesis, public sample audit preview, and Start audit CTA | Visitor clicks Start audit; WorkOS redirects to sign-in; signed-in users reach dashboard. |
| Sign-in | WorkOS sign-in built into the starter kit | WorkOS returns a user; starter kit creates a session; app redirects to dashboard. |
| Dashboard/home | Lists audits, plan status, and recent audit events | User clicks New audit; app inserts audit row in shared database and opens workspace. |
| Audit workspace | Creates and edits audit name, sample task, and rule | User enters fields; app validates, saves rows, and runs controls against saved rule. |
| Rules editor | Adds, edits, and deletes personal detail rules | User sets keyword, detail, Ask reply, and Why reply; app stores rule in warmsignal_rules. |
| Sample tasks | Adds and deletes sample tasks | User adds task text; app stores task and preview uses latest task. |
| Assistant preview | Runs Ask me, Why did you use this?, and Forget this | Ask applies active rule if keyword matches and stores response; Why returns stored rule trace; Forget sets detail inactive and stores forget event. |
| Audit report | Shows which detail was used, why, and whether removed | Report queries details, rules, responses, and forgets; paid users download CSV. |
| Audit history | Shows every Ask/Why/Forget event chronologically | Page queries warmsignal_responses and warmsignal_forgets and renders each event with timestamp. |
| Detail ledger | Shows active and removed personal details | Page queries warmsignal_details and shows active/inactive state with rule source. |
| Settings/account | Shows WorkOS profile, plan status, and audit history | User updates display name; app reads WorkOS user and plan grant from shared database. |
| Billing | Stripe plans, checkout, receipts, and plan status | User selects plan; Stripe Checkout charges; app grants plan; failed payment downgrades access. |
| Pilot status | Shows whether Clarity Assistant has signed a pilot or paid | App reads warmsignal_pilot_status and displays pilot, paid, or pending. |

Core feature behavior:
| Feature | Page | Real behavior |
|---|---|---|
| Create audit | Dashboard/home | App inserts audit row and opens workspace. |
| Add sample task | Audit workspace | App inserts task row and updates preview. |
| Add rule | Rules editor | App inserts rule row with keyword, detail, Ask reply, and Why reply. |
| Run Ask me | Assistant preview | App checks task keyword, finds active detail, stores response, displays reply. |
| Run Why did you use this? | Assistant preview | App returns rule trace: keyword, detail, task, and timestamp. |
| Run Forget this | Assistant preview | App sets detail inactive, stores forget event, and future replies use no detail. |
| View audit report | Audit report | App renders detail used, reason, removal state, and response history. |
| Download CSV | Audit report | Paid users click Download CSV; app generates CSV from audit tables and streams it. |
| Edit rule | Rules editor | App updates rule row and re-runs preview against new rule. |
| Delete rule | Rules editor | App deletes rule row and removes its detail from audit state. |
| Switch plan | Billing | App calls Stripe Checkout and updates warmsignal_plan_grants. |
| View plan status | Settings/account | App reads plan grant and shows Free, Audit Pilot, or Team Audit. |
| Record pilot | Pilot status | D'Vaughn or buyer marks pilot signed or paid; app stores status. |
| Audit limit | Dashboard/home | Free users can create one audit; app blocks second audit with billing CTA. |
| Session persistence | All pages | WorkOS session cookies keep user signed in across pages. |

Data model:
All app tables live in the shared iMac-hosted Postgres database, namespaced by app. There is no per-app database. The app connects to the shared database via env config; disconnecting means the app stops pointing at it, and the app itself is not lost.

| Table | Columns | Stores | Seed data |
|---|---|---|---|
| warmsignal_audits | id, user_id, name, status, created_at, updated_at | Audit ownership and status | sample audit "Clarity Assistant pilot" |
| warmsignal_tasks | id, audit_id, task_text, created_at | Sample tasks used by audit | "Plan a dinner for 4 people." |
| warmsignal_rules | id, audit_id, keyword, detail, reply_ask, reply_why, created_at | Personal detail rules and canned replies | keyword "vegetarian", detail "vegetarian", Ask reply, Why reply |
| warmsignal_details | id, audit_id, rule_id, detail, active, created_at | Stated personal detail state | "vegetarian" active |
| warmsignal_responses | id, audit_id, task_id, detail_id, action, reply, created_at | Ask/Why/Forget outcomes | canned Ask and Why replies |
| warmsignal_forgets | id, audit_id, detail_id, forgotten_at | Removal events | none |
| warmsignal_plan_grants | id, user_id, plan, stripe_customer_id, stripe_subscription_id, status, expires_at, created_at | Billing access and plan status | none |
| warmsignal_pilot_status | id, audit_id, buyer_name, status, paid_amount, paid_at, created_at | Pilot and payment status | Clarity Assistant, pending |
| warmsignal_exports | id, audit_id, user_id, format, created_at | CSV export history | none |
| warmsignal_audit_events | id, audit_id, event_type, payload, created_at | Audit history for dashboard and history page | sample Ask, Why, Forget events |

Shared database vs browser: all audit state, rules, tasks, responses, forget events, plan grants, pilot status, exports, and audit events are stored in the shared database; the browser stores only session cookies and transient UI state.

Auth:
- Sign-in uses the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view landing page and public sample audit read-only.
- Visitor cannot create audits, edit rules, run controls, or download reports.
- Signed-in free user: can create one audit, run Ask/Why/Forget controls, and view audit report.
- Free user cannot download CSV, create second audit, or edit custom rules beyond sample rule.
- Paying user: can create multiple audits, edit custom rules, download CSV audit reports, and see full audit history.
- WorkOS user ID is stored in warmsignal_audits.user_id and warmsignal_plan_grants.user_id.
- Unauthenticated requests to protected pages redirect to WorkOS sign-in.
- WorkOS session cookies are the only browser-side auth state.

Billing:
- Stripe billing is built into the factory Laravel starter kit and stays per-app.
- Free plan: one audit, sample rules, no CSV export.
- Audit Pilot: $374.50 one-time Stripe payment; unlocks full audit report, custom rules, and CSV export.
- Team Audit: $374.50/month Stripe subscription; unlocks multiple audits, custom rules, CSV export, and audit history.
- On subscribe: Stripe creates payment or subscription; app grants plan in warmsignal_plan_grants.
- On cancel: Team Audit access ends at end of billing period; one-time Audit Pilot access remains unless refunded.
- On failed payment: Team Audit access downgrades to Free; app shows retry checkout button.
- On refund: Stripe webhook revokes plan grant and app downgrades access.
- Stripe customer and subscription IDs are stored in warmsignal_plan_grants.
- Billing pages show current plan, next billing date, and download receipt.

Hosting:
- One live URL per app, served live from the iMac.
- The factory Laravel starter kit runs on the iMac PHP host.
- The shared Postgres database is on the same iMac.
- Env config points the app to the shared database.
- Disconnecting env config stops the app from pointing at the shared database; the app itself is not lost.
- There is no per-app database.
- WorkOS and Stripe are configured through the starter kit env variables.
- No hard-coded URLs are used.

What the real build adds:
- WorkOS auth and Stripe billing replace the static prototype.
- Shared Postgres audit state replaces browser-only persistence.
- Audit workspace, rules editor, and sample tasks replace canned page content.
- Ask/Why/Forget controls write real audit events to the shared database.
- Audit report and CSV export create the sellable audit deliverable.
- Billing plans and pilot tracking enable the first paid test.
- Audit history and detail ledger make the app inspectable after use.
- Plan grants enforce free, pilot, and team access.
- Pilot status records the named buyer and payment.
- Live URL makes the app shippable to Clarity Assistant.
- Shared database makes audit state survive browser refresh and device changes.
- WorkOS sessions make the app usable by a real product team.
- Stripe receipts make the paid audit verifiable.
- CSV export turns the audit into a deliverable for the buyer.
- Rule validation prevents empty keyword, detail, or reply fields.

Monetization
Buyer: Clarity Assistant’s product team. No standalone consumer buyer. This is a transparency audit app and consulting asset, not a static prototype.
Price: $374.50 audit (proposal).
What paying adds beyond the free page: the full pattern spec plus D'Vaughn's review.
First paid test: Clarity Assistant’s product team pays $374.50 for a transparency audit of their assistant’s personalization by Dec 1, 2026.

Success check: A user can see exactly what detail was used, why, and remove it in one click — and one named assistant maker signs a pilot or pays $374.50 for the pattern-spec audit. Usage counts are secondary only.

Distribution: First channel: D'Vaughn's Threads/X bot posts the live app link; first named customer/community: Clarity Assistant’s product team pilot.

Explicit rules and sample data:
| Sample task | Keyword rule | Stated personal detail | Canned reply after Ask me | Canned reply after Why did you use this? | State after Forget this |
|---|---|---|---|---|---|
| Plan a dinner for 4 people | If task contains "vegetarian", use detail "vegetarian" | vegetarian | I can suggest vegetarian dinner ideas. | I used "vegetarian" because the sample task contains the keyword "vegetarian". | "vegetarian" is removed from the audit state; next reply uses no personal detail. |

Control behavior table:
| Control | Button behavior | Stored result |
|---|---|---|
| Ask me | Applies active rule if keyword matches task | Inserts warmsignal_responses row with action "ask" and reply |
| Why did you use this? | Returns rule trace for active detail | Inserts warmsignal_responses row with action "why" and reply |
| Forget this | Sets detail inactive and records removal | Inserts warmsignal_forgets row and updates warmsignal_details.active=false |

Validation rules:
- Audit name cannot be empty.
- Sample task text cannot be empty.
- Rule keyword cannot be empty.
- Rule detail cannot be empty.
- Ask reply cannot be empty.
- Why reply cannot be empty.
- A rule can only be active if its detail is active.
- Forget action cannot delete a rule; it only deactivates the detail.
- Free users cannot create more than one audit.
- Free users cannot download CSV.
- Paying users can create multiple audits.
- Paying users can download CSV.

Security:
- WorkOS sessions protect audit pages.
- Stripe webhooks update plan grants.
- Audit rows are scoped by user_id.
- Pilot status is visible only to the audit owner and D'Vaughn.
- CSV export is generated server-side from shared database rows.
- No personal detail is stored outside the audit tables.
- No app data is stored in browser localStorage.
- No app data is stored in the static prototype page.
- No app data is stored in the PHP host’s local files.
- No app data is stored in WorkOS or Stripe beyond auth and billing records.
- No app data is stored in the shared database outside the warmsignal namespace.
- No app data is exposed to unauthenticated visitors.

Testing:
- Visitor sees landing page and public sample audit.
- Visitor cannot create an audit.
- WorkOS sign-in creates a session.
- Free user can create one audit.
- Free user cannot create a second audit.
- Free user can run Ask me.
- Free user can run Why did you use this?.
- Free user can run Forget this.
- Free user cannot download CSV.
- Paying user can download CSV.
- Paying user can create multiple audits.
- Forget this removes detail from future replies.
- Audit report shows detail, reason, and removal state.
- Pilot status updates when payment is recorded.

Buildable constraints:
- The app is rule-based, not an AI model.
- The app does not call external AI providers.
- The app does not require queues, background jobs, or external storage.
- The app uses the factory Laravel starter kit for auth, billing, routing, and theme config.
- The app uses the shared iMac Postgres database for all persistent data.
- The app does not use localStorage as product persistence.
- The app does not require a separate app database.
- The app does not require an external edge hosting layer.
- The app does not require a custom hosting layer beyond the starter kit’s PHP host.
- The app does not require team seats unless Team Audit is enabled.
- The app does not require PDF generation; CSV export is sufficient.
- The app does not require real-time chat; controls are event-based.

Non-goals:
- No hidden personalization engine.
- No automatic user profiling.
- No emotion detection.
- No voice analysis.
- No social graph.
- No background data collection.
- No predictive personalization.
- No dark patterns.
- No “we know you better than you know yourself” messaging.
- No free-text chatbot.
- No multi-model AI reasoning.
- No mobile app.

Preproduction branding: WarmSignal
- App name: WarmSignal
- Logo/mark direction: a rounded signal arc with a visible tag, drawn as a single line and a small square tag.
- Color palette: Warm Amber #F2A65A, Trust Slate #233138, Paper Cream #F6F1E7, Signal Green #3E7C64.
- Typography pairing: Bricolage Grotesque for headings, IBM Plex Sans for body, IBM Plex Mono for rule traces.
- Voice/tone: Plain, consent-first, and calm; it explains choices without pretending to know the user.
- Brand application: applied through the starter kit's theme config using these values.
- Brand fit: the palette feels warm but not playful; the mark signals transparency rather than surveillance.
- Distinctiveness: WarmSignal is not a generic dashboard brand; it uses a visible tag motif and warm amber/slate contrast.
- UI brand rule: rule traces use Signal Green, active details use Warm Amber, removed details use Trust Slate.
- Landing brand rule: the thesis appears in Paper Cream background with Trust Slate text.
- Billing brand rule: Stripe checkout buttons use Warm Amber; plan badges use Signal Green.
- Settings brand rule: WorkOS account panel uses Paper Cream cards with Trust Slate borders.
- Audit report brand rule: CSV download button uses Signal Green; removed detail badges use Trust Slate.
- Pilot status brand rule: pending pilot uses Warm Amber; paid pilot uses Signal Green.
- No image files are specified; the brand is expressed through theme config values.
