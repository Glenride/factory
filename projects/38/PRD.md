# PRD — #38 Betting and day-trading hangover recovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: none; the smallest viable product is a Laravel app with WorkOS sign-in, Stripe billing, and shared Postgres persistence.

Source thesis: "build for the sports betting and day trading hangover (a whole generation of young people are addicted to gambling on their phones and blowing up their bank accounts)"

Problem
- Young betters and day traders lose money, feel shame, then chase losses.
- The core problem is the emotional hangover after a loss, not lack of information.
- The product interrupts the next impulsive action after a loss.

User
- 18-30 phone betters and day traders who recently lost money.
- They are anxious, impulsive, embarrassed, and want a quick reset.
- They do not want therapy, odds, signals, or financial advice.

Monetization
- Buyer: Marcus, 24, college sports bettor who lost $120 on DraftKings last week.
- Secondary buyer: Gamblers Anonymous.
- Price: $9/mo via Stripe for Marcus; $250 pilot via Stripe for Gamblers Anonymous.
- What paying adds beyond the free page: full logbook, deposit-limit reminders as a due list, weekly review.
- First paid test: Marcus pays $9/mo via Stripe by Nov 28, 2026, or Gamblers Anonymous funds a $250 Stripe pilot by Dec 1, 2026.

Distribution
- First channel: D'Vaughn's X/Threads.
- First named customer/community: Marcus and the College Men's Gaming Discord.

Success check
- One named user, Marcus, pays $9/mo via Stripe and completes a 24-hour pause recorded in the app database, or Gamblers Anonymous funds a $250 Stripe pilot.
- Usage counts are secondary only.

Core loop
1. After a loss, the user logs the amount lost, platform, time, hours spent, hourly value, missed opportunity, and emotional trigger.
2. The app calculates the hangover cost using stored rules and shows a cooldown recommendation.
3. The user chooses one boundary action: pause betting/trading for 24 hours, set a deposit limit, cash out, or take a break.
4. The app stores the chosen action and lets the user mark it complete.

Rules and seed data
| Input | Rule | Example |
|---|---|---|
| Loss amount | User enters the actual loss. | $120 |
| Platform fee | Stored rule map: sports betting $10, crypto $5, stocks $2, options $3. | $10 |
| Hours spent | User enters hours spent. | 3 |
| Hourly value | User enters their own value; if blank, the app uses $25 as the fallback. | $25 |
| Missed opportunity estimate | User enters $0-$100; default $0. | $50 |

| Risk flag rule | Condition | Output |
|---|---|---|
| Repeat-loss risk | 2 or more logged losses within 7 days for the signed-in user | "High repeat-loss risk" |
| No repeat-loss flag | Fewer than 2 logged losses within 7 days | "No repeat-loss flag" |

| Cooldown action keyword map | Trigger | Action |
|---|---|---|
| anger | anger | 24-hour pause + cash out + copyable commitment |
| regret | regret | deposit-limit due list + 24-hour pause |
| FOMO | FOMO | 24-hour pause + no new platform + copyable commitment |
| revenge trade | revenge trade | 24-hour pause + log next trigger + copyable commitment |

| Priority rule | Condition | Output |
|---|---|---|
| High-risk priority | loss amount is $100 or more and the risk flag is true | "24-hour pause + deposit-limit due list" |
| Standard priority | otherwise | "24-hour pause + copyable commitment" |

Seed data shipped on day one
| Name | Loss | Platform | Hours | Hourly value | Missed opportunity | Emotion | Losses in 7 days | Cost | Risk flag | Action |
|---|---|---|---:|---:|---:|---|---:|---:|---|---|
| Marcus | $120 | sports betting | 3 | $25 | $50 | anger | 2 | $215 | High repeat-loss risk | 24-hour pause + deposit-limit due list |

App pages
- Landing page: explains the hangover-cost tool, shows the Marcus sample result, and links to sign-in.
- Sign-in page: uses Albert Pass WorkOS sign-in, redirects to the dashboard, and creates or updates the app user record.
- Dashboard/home: shows the latest hangover log, calculated hangover cost, risk flag, recommended cooldown action, and quick log form.
- Log a hangover page: collects loss amount, platform, time, hours spent, hourly value, missed opportunity, emotion, and saves the log to Postgres.
- Logbook page: lists all saved hangover logs for the signed-in user with filters by date, platform, and emotion.
- Cooldown page: shows the calculated hangover cost, risk flag, recommended action, and lets the user mark a 24-hour pause complete.
- Deposit-limit due list page: creates due dates for deposit limits, lets the user mark each limit set, and shows overdue items.
- Weekly review page: summarizes losses, triggers, completed pauses, and deposit-limit compliance for the paid user.
- Settings/account page: lets the user edit display name, hourly value, delete logs, and manage WorkOS-linked account.
- Billing page: shows plan status, Stripe subscription, upgrade to $9/mo, pilot seat, and payment history.

Feature behavior
- Loss form: each field is validated, saved to `hangover_losses`, and triggers the hangover-cost calculation.
- Hangover-cost calculation: loss amount + platform fee + hours spent × hourly value + missed opportunity estimate.
- Risk flag calculation: counts logged losses within 7 days for the signed-in user and stores the result in `hangover_risk_flags`.
- Cooldown recommendation: applies the priority rule and cooldown keyword map, then stores the chosen action in `hangover_cooldown_actions`.
- Deposit-limit due list: creates `hangover_deposit_limits` rows with due dates and status; marking a limit set updates status.
- Weekly review: aggregates losses, completed pauses, and overdue limits into `hangover_weekly_reviews`.
- Billing status: Stripe webhooks update `hangover_users.plan` and `hangover_billing_events`.

Data model
- Shared iMac-hosted Postgres database; this app's tables are namespaced with `hangover_`.
- The app connects to the shared database via env config; disconnecting the app from the database stops persistence but does not delete the app.
- There is no per-app database.
- Browser local storage is not used for product persistence; only transient form drafts may remain in the browser.
- `hangover_users`: id, workos_user_id, email, display_name, hourly_value, plan, pilot_org_id, created_at.
- `hangover_losses`: id, user_id, loss_amount, platform, loss_time, hours_spent, hourly_value, missed_opportunity, emotion, created_at.
- `hangover_rules`: id, rule_type, input_name, rule_value, created_at.
- `hangover_platform_fees`: id, platform, fee, created_at.
- `hangover_risk_flags`: id, user_id, flag_type, calculated_at.
- `hangover_cooldown_actions`: id, user_id, loss_id, action_type, completed_at, created_at.
- `hangover_deposit_limits`: id, user_id, limit_amount, due_date, status, created_at.
- `hangover_weekly_reviews`: id, user_id, week_start, total_loss, completed_pauses, overdue_limits, created_at.
- `hangover_billing_events`: id, user_id, stripe_event_type, amount, status, created_at.
- Day-one seed data: Marcus user, Marcus loss, platform fee rules, cooldown keyword rules, priority rules, and sample weekly review.

Auth
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
- Visitor: can view landing page, sample result, and sign-in prompt.
- Signed-in free user: can create one hangover log, view current recommendation, and mark one 24-hour pause.
- Paying user: can create unlimited logs, view full logbook, use deposit-limit due list, and view weekly review.
- Pilot user: gets paid features through a Stripe pilot seat tied to Gamblers Anonymous.
- WorkOS session controls access to dashboard, logbook, cooldown, due list, weekly review, settings, and billing pages.

Billing
- Stripe is the billing provider, built into the factory Laravel starter kit.
- Free plan: one log, current recommendation, one pause.
- Hangover Recovery plan: $9/mo via Stripe subscription for Marcus.
- Pilot plan: $250 one-time Stripe payment for Gamblers Anonymous.
- On subscribe: Stripe webhook marks the user as paid and unlocks full logbook, due list, and weekly review.
- On cancel: Stripe webhook marks the subscription canceled; paid features revert to free after the current billing period.
- On failed payment: Stripe webhook marks the subscription past_due; paid features are locked and the billing page shows retry.
- On pilot payment: Stripe webhook creates a pilot seat and unlocks paid features for the pilot organization.
- Stripe products and prices are per-app; WorkOS is shared.

Hosting
- Each app gets a live URL served live from the iMac.
- The Laravel app runs live on the iMac and connects to the same iMac-hosted Postgres database.
- Env config sets `APP_URL`, `DB_HOST`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, `WORKOS_REDIRECT_URL`, `STRIPE_SECRET_KEY`, and `STRIPE_WEBHOOK_SECRET`.
- No hard-coded URLs are used in the app.
- The app can be disconnected from the shared database by changing env config; the app itself remains intact.

What the real build adds
- The static prototype remains only as a design reference.
- The real app adds WorkOS sign-in, Stripe billing, Postgres persistence, multi-page app flow, saved logs, calculated rules, due lists, weekly review, and billing status.
- Every button and field writes to or reads from the shared database; no stubs, placeholders, or dead buttons.
- The app replaces localStorage-only persistence with server-side persistence.

Caution
- No odds, no signals, no financial advice, no diagnosis.
- This interrupts one impulsive decision; it does not treat addiction.

What NOT to build
- Real betting or trading integrations.
- Odds, signals, or financial advice.
- Gamification, streaks, leaderboards.
- AI coaching.
- KYC.
- Addiction diagnosis.
- Social sharing.
- Mobile app.
- Real-time market feeds.

Acceptance criteria
- A visitor can reach the landing page without an account.
- A WorkOS sign-in creates or updates a `hangover_users` row.
- A signed-in user can submit a hangover log and see the calculated cost.
- The app stores the log in `hangover_losses` in the shared Postgres database.
- The risk flag is calculated from stored logs within 7 days.
- The cooldown recommendation is stored in `hangover_cooldown_actions`.
- A paid user can create a deposit-limit due list and mark limits set.
- A paid user can view a weekly review generated from stored logs.
- Stripe subscription status changes unlock or lock paid pages.
- The app can be disconnected from the shared database via env config without deleting the app.

Edge cases
- Blank hourly value uses the $25 fallback.
- Missing loss amount prevents save and shows a validation error.
- A user with no logs sees "No repeat-loss flag".
- A user with exactly 2 losses in 7 days sees "High repeat-loss risk".
- A canceled Stripe subscription keeps logs but locks paid pages.
- A failed Stripe payment shows retry on the billing page.
- A pilot payment unlocks paid features without a monthly subscription.
- A deleted user removes app rows but does not remove WorkOS identity.

Security
- WorkOS session controls access to protected pages.
- Stripe webhook signatures are verified before updating billing status.
- User rows are scoped by `user_id` in every query.
- Env secrets are not hard-coded in the app.
- Shared database access is limited to the app's namespaced tables.
- Billing events are stored for auditability.

Testing
- Unit test the hangover-cost formula against the Marcus seed data.
- Unit test the risk flag rule for 0, 1, and 2 losses within 7 days.
- Unit test the priority rule for loss amount >= $100 with and without risk flag.
- Integration test WorkOS sign-in creates a user row.
- Integration test Stripe subscription unlock locks paid pages.
- Integration test Stripe cancellation reverts paid features to free.
- Integration test deposit-limit due list creates and updates rows.
- Integration test weekly review aggregates completed pauses and overdue limits.

Preproduction branding: Hangover Ledger
- Name: Hangover Ledger
- Logo/mark direction: a cracked coin with a pause bar across it, drawn as a simple ledger stamp.
- Color palette: Ink #121417, Signal #E45735, Cool #2E7D6B, Paper #F4F1EA.
- Typography pairing: Space Grotesk for headings, IBM Plex Sans for body.
- Voice/tone: calm, blunt, non-judgmental; it talks like a friend who wants the user to stop before the next click.
