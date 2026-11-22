# PRD — #07 Throwaway software for one occasion

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The original URL-only prototype is not a real app. Narrowed scope: server-backed throwaway app built on the factory Laravel starter kit with WorkOS, Stripe, and the shared iMac Postgres database.

Source thesis: "build for throwaway software (not everything needs to be a $20 a month subscription, tiny apps made for one trip, one wedding, or one group chat are coming)"

Stack fit:
- Fits the decided stack: factory Laravel starter kit, WorkOS auth, Stripe billing, shared iMac Postgres.
- The app is a Laravel app namespaced as throwaway.

Problem:
- People need tiny software for one trip, wedding, party, group chat, or temporary task.
- Existing tools are overbuilt, account-heavy, subscription-based, and hard to abandon.

User:
- Maya, a 34-year-old trip organizer planning a weekend trip with 8 friends.
- She lost a shared spreadsheet, does not want a $20/month app, and would pay $5 for a disposable trip app that closes after the trip.

Core loop:
1. Create a throwaway app from a template.
2. Add participants, items, schedule, RSVP, or poll data.
3. Share a short app URL.
4. End or expire the app and show a summary.

What to build first:
- A Laravel app on the factory starter kit.
- WorkOS sign-in, Stripe one-time payment, shared Postgres persistence.
- Template picker, create/edit app, share link, end event, summary.

What NOT to build:
- Multi-user real-time collaboration.
- Calendar, email, messaging integrations.
- Notifications.
- Mobile app.
- Analytics dashboards.
- Long-term retention beyond expiry.

App pages:
| Page | Purpose | End-to-end behavior |
| Landing | Explain throwaway apps and show templates | Visitor sees templates, sample app, sign-in button; clicking template opens create page |
| Sign-in | WorkOS authentication through shared Albert Pass WorkOS application | User signs in; session cookie returns to dashboard; failed auth shows error |
| Dashboard/home | List user's throwaway apps | Signed-in user sees apps, status, expiry, share link, edit, end, pay |
| Create app | Create a throwaway app | User selects template, enters title/date/end date/participants, saves to shared DB, gets app URL |
| Template detail | Show template fields and sample data | User views trip, wedding, poll, schedule, task fields before creating |
| App view | Use the throwaway app | Participants open short URL; app loads from DB; users can add items, RSVP, vote, mark tasks, view schedule |
| Join app | Participant access to an app | Visitor opens app URL, sees app, can add participant or vote if app is open |
| App settings | Edit app details | Owner edits title, dates, participants, template fields; changes save to DB |
| Billing | Stripe payment for paid features | User clicks pay; Stripe checkout; success webhook enables custom slug and expiry; failure shows retry |
| Account | User profile and app list | WorkOS profile, app list, billing status, logout |
| Summary | Closed/expired app view | After end date or owner ends, app shows final summary and no edit buttons |
| Archive | Read-only closed apps | Closed apps remain viewable for 30 days, then archived |

Core features:
| Feature | Page | How it works end to end |
| Template picker | Landing/create | User selects trip, wedding, poll, schedule, or task template; template fields load from throwaway_templates |
| Create app | Create app | Form fields title, event date, end date, participants; save creates throwaway_apps row and app URL |
| Share link | Dashboard/app view | Free apps use app id slug; paid apps use custom slug; link opens app view from DB |
| Add item | App view | User adds label, quantity, notes, done status; row saved to throwaway_items |
| RSVP | App view | Participant adds name, email, status, meal choice; row saved to throwaway_participants |
| Poll vote | App view | Participant selects option; vote saved to throwaway_votes; counts update |
| Schedule | App view | User adds time, task, owner; row saved to throwaway_items |
| End event | Dashboard/app settings | Owner clicks End event; status becomes closed; summary page renders final state |
| Expire | App view/summary | Server checks end_date; after end date app becomes read-only summary |
| Pay | Billing | Stripe one-time payment unlocks custom slug and 30-day expiry |
| Export summary | Summary | Server builds text summary from app, participants, items, votes, schedule |
| Archive | Archive | Closed apps remain read-only for 30 days, then status becomes archived |

Fields and buttons:
| Field/button | Page | Real behavior |
| Template picker | Landing/create | Selects template; loads fields from DB |
| Title | Create app | Required text saved to throwaway_apps.title |
| Event date | Create app | Required date saved to throwaway_apps.event_date |
| End date | Create app | Required date saved; expiry rule uses it |
| Participants | Create app | Comma-separated names create participant rows |
| Save | Create app | Inserts app row, redirects to app view |
| Share link | Dashboard/app view | Copies app URL to clipboard |
| Add item | App view | Inserts throwaway_items row |
| RSVP | App view | Inserts throwaway_participants row |
| Vote | App view | Inserts throwaway_votes row |
| Mark done | App view | Updates throwaway_items.done |
| End event | Dashboard/settings | Updates status closed and closed_at |
| Pay $5 | Billing | Opens Stripe checkout; success webhook enables paid features |
| Export summary | Summary | Generates text summary from DB rows |
| Logout | Account | Ends WorkOS session |

Data model:
| Table | Columns | Stores |
| throwaway_apps | id, user_id, template_id, title, event_date, end_date, slug, status, created_at, closed_at | app metadata, owner, status, expiry |
| throwaway_templates | id, name, fields_json, seed_data_json | template definitions and seed data |
| throwaway_participants | id, app_id, name, email, rsvp_status, meal_choice | participant records |
| throwaway_items | id, app_id, label, done, quantity, notes | packing, tasks, schedule rows, poll options |
| throwaway_votes | id, app_id, participant_id, option_id, created_at | poll votes |
| throwaway_payments | id, app_id, stripe_payment_id, amount, status, paid_at | Stripe payment status |
| throwaway_rules | id, app_id, rule_type, value, created_at | expiry, sharing, end-event rules |
| throwaway_exports | id, app_id, format, content, created_at | generated summaries |

Shared database:
- All tables live in the shared iMac Postgres database, namespaced by app: throwaway_*.
- The app connects via env config; disconnecting stops pointing at shared DB but app code remains intact.
- Browser local state: unsaved form draft and current template selection only.
- Seed data day one: trip checklist, wedding RSVP, group chat poll, event schedule, temporary task list templates.
- Seed sample app: Weekend Trip to Austin, date 2026-12-01, participants Maya, Alex, Jordan, items Tickets, Snacks, Packing, end date 2026-12-03.
- There is no per-app database.

Explicit rules:
| Rule | Implementation |
| End event | If current date > end_date or owner clicks End event, status becomes closed |
| Closed app | App view renders summary from DB; edit buttons disabled |
| Free sharing | App URL uses app id slug |
| Paid sharing | Custom short slug and 30-day expiry enforced server-side |
| Expiry | Closed apps remain read-only for 30 days, then archived |
| Ownership | Only owner can edit, end, pay, or export |
| Participant access | Open apps allow participant add, RSVP, vote, item add |
| Archived apps | Read-only summary remains available; no edit or payment |

Auth:
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.
| Role | Can do |
| Visitor | View landing, templates, sample app, sign in |
| Signed-in free user | Create app, edit own app, share app id URL, end app, view summary |
| Paying user | Custom short slug, 30-day expiry, paid badge, export summary |
| Factory admin | View app records for support through starter kit admin |

Billing:
| Plan | Price | What included |
| Free | $0 | Create, edit, share app id URL, end app, summary |
| One-time paid | $5 | Custom short slug, 30-day expiry, paid badge, export summary |

Billing events:
- Subscribe: Stripe one-time checkout; webhook sets throwaway_payments.status paid; enables custom slug and expiry.
- Cancel/refund: Stripe webhook sets status refunded/canceled; custom slug disabled; app remains free.
- Failed payment: Stripe checkout fails; no paid features; user can retry.
- Paid feature check: app view checks throwaway_payments.status before enabling custom slug.
- Expired app: server checks end_date and status; closed apps show summary.
- Stripe products, prices, and webhook secret are per-app.
- No recurring subscription.

Monetization:
- Buyer: Maya, a 34-year-old trip organizer planning a weekend trip with 8 friends.
- Price: $5 one-time per throwaway app (proposal; unverified).
- What paying adds beyond the free page: a custom short URL slug and a 30-day expiry rule enforced by the app.
- First paid test: one organizer from The Den pays $5 for a real trip app by the next Den meetup.

Distribution: First channel: D'Vaughn's X/Threads via the bot; first named community: The Den.

Success check:
- One organizer pays $5 and uses the app for a real event; the app is closed afterward with no maintenance.
- Secondary signal only: one organizer creates the app in under 2 minutes and reopens it from the copied URL.

What the real build adds:
- Server-side app records instead of URL-only state.
- WorkOS accounts and ownership.
- Stripe payment and paid feature gating.
- Shared Postgres persistence and seed templates.
- End-event status and summary pages.
- Live URL per app.
- Participant RSVP, voting, and item tracking.
- Export summary from stored data.

Hosting:
- Live URL per app served live from the iMac by the factory Laravel starter kit.
- Shared Postgres on the same iMac via env config.
- WorkOS and Stripe handled by starter kit.
- Env-driven config; no hard-coded URLs.

Build sequence:
- Create Laravel app from starter kit.
- Add throwaway migrations to shared Postgres.
- Seed templates and sample app.
- Add WorkOS auth routes.
- Add Stripe billing routes.
- Add app pages and controllers.
- Add end-event and expiry logic.
- Test create, share, edit, pay, end, summary.

Validation:
- Create app saves row in throwaway_apps.
- Share link loads app from DB.
- Add item updates DB.
- RSVP updates participant row.
- Vote updates vote row.
- End event sets status closed.
- Stripe success enables custom slug.
- Expired app shows summary.

Edge cases:
- Missing end date: app cannot be created.
- Duplicate slug: app uses app id slug.
- Closed app edit: buttons disabled.
- Failed Stripe webhook: paid features remain disabled.
- Participant without account: can join open app.
- Owner deleted: app remains read-only summary.
- Shared DB unavailable: app shows connection error, code remains intact.

Preproduction branding: One-Use
- App name: One-Use
- Logo/mark direction: A perforated event ticket with a countdown ring and a tear line.
- Color palette: Ink #121212, Ticket Yellow #F7D84B, Coral #E45735, Paper #F4F1EA.
- Typography: Space Grotesk for headings, IBM Plex Sans for body.
- Voice/tone: Direct, playful, disposable; the app talks like a friend who knows the event is temporary.
- Theme config: starter kit theme uses these colors, fonts, and mark direction.
