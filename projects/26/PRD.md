# PRD — #26 Anti-marketing plain pages

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).
Re-scoped Nov 21, 2026 to a real working app (factory Laravel starter kit with WorkOS and Stripe built in; shared iMac-hosted database).

Open question: The original static page is not a real app; this PRD narrows it to a self-serve plain-page builder that is buildable, sellable, and shippable.
- The static page remains the design reference, not the product.
- The real app uses WorkOS, Stripe, Laravel, and the shared iMac-hosted Postgres database.
- The smallest viable slice is page creation, publishing, rules, billing, and settings.

Source thesis: "build for anti marketing (the slickest, most polished websites now look like AI slop or a scam, sometimes a plain text page from 1998 converts better because it feels like a real person built it)"

Problem: Modern websites are over-polished, templated, and suspicious. Users increasingly associate slick design with AI-generated slop, scams, or hidden agendas. A plain, human-made page can feel more trustworthy, direct, and credible.

User: Maya, a 34-year-old indie maker selling a consulting offer, who just lost a client because her website looked like a generic AI landing page and needs a plain page to sell one service this week.

Core loop:
1. A maker signs in with WorkOS and creates a plain page draft.
2. The app applies anti-marketing rules, previews the page, and publishes it to a public URL.
3. A visitor reads the plain page, clicks the contact CTA, and the maker pays for template or build features through Stripe.

## App pages
| Page | What it does | How each feature works end to end |
|---|---|---|
| Landing | Shows the app promise, sample plain page, pricing, and sign-in. | Sign in opens WorkOS; View sample opens the seed page; Pricing opens billing; each link is a real route. |
| Sign in | Handles WorkOS sign-in and account creation. | Sign in redirects to dashboard; new account creates a user record; sign out returns to landing. |
| Dashboard | Lists the user's pages, billing status, and settings. | New page creates a draft in `am_pages`; Open page opens editor; Billing opens billing; Settings opens account. |
| Page editor | Creates and edits a plain page. | Title, offer, audience, why, proof, CTA, contact, and brief fields save to `am_pages`; Save draft stores status draft; Preview renders the page; Publish sets status published and creates a slug; Delete removes the page; Copy review scans banned words and saves reviewed fields; Export HTML downloads generated HTML. |
| Page preview | Shows the page as a visitor sees it. | Preview button renders saved fields; Copy review highlights banned words and suggests allowed replacements; Publish button publishes the page; Export button downloads HTML. |
| Build brief | Turns a service description into a plain page draft. | Brief field saves to `am_pages`; Generate button creates title, offer, audience, why, proof, CTA, and contact fields from the seed template; Save draft, Preview, Publish, and Export work as in the editor. |
| Published page | Public plain page at `/p/{slug}`. | View increments `am_page_views`; Contact button records click in `am_contact_clicks` then opens the mailto link; Copy link copies the URL. |
| Rules | Shows and manages banned and allowed words. | Add banned word saves to `am_rules`; Add allowed word saves to `am_rules`; Delete removes a rule; editor uses rules live. |
| Settings/account | Profile and account controls. | Update contact email saves to `am_user_settings`; Manage billing opens billing; Sign out clears the WorkOS session. |
| Billing | Stripe plans and payment state. | Subscribe opens Stripe checkout; Cancel cancels the Stripe payment/subscription; Invoice links open Stripe invoices; plan status updates dashboard and editor. |

## Feature map
| Feature | Button/field | Real behavior |
|---|---|---|
| Sign in | Sign in | WorkOS opens sign-in and redirects to dashboard. |
| Create page | New page | Creates a draft row in `am_pages` and opens editor. |
| Save draft | Save draft | Stores fields in `am_pages` with status `draft` and creates a revision row in `am_page_revisions`. |
| Preview page | Preview | Renders saved fields using the plain-page template. |
| Publish page | Publish | Sets status `published`, creates slug, and opens public URL. |
| Delete page | Delete | Removes the page row and redirects to dashboard. |
| Copy review | Copy review | Scans fields against `am_rules`, flags banned words, and saves reviewed fields. |
| Export HTML | Export HTML | Generates a plain HTML file and records it in `am_exports`. |
| Build brief | Generate | Creates a plain page draft from the brief using seed template fields. |
| Add rule | Add banned word | Inserts a banned word into `am_rules`. |
| Add rule | Add allowed word | Inserts an allowed word into `am_rules`. |
| Delete rule | Delete | Removes the rule from `am_rules`. |
| Contact click | Contact button | Records click in `am_contact_clicks` and opens the mailto link. |
| Page view | Public page load | Increments `am_page_views`. |
| Billing subscribe | Subscribe | Opens Stripe checkout for the selected plan. |
| Billing cancel | Cancel | Cancels Stripe payment/subscription and updates `am_subscriptions`. |
| Billing invoices | Invoice link | Opens Stripe invoice URL for the user's payment. |
| Settings update | Update contact email | Saves email to `am_user_settings`. |
| Settings sign out | Sign out | Clears WorkOS session and returns to landing. |
| Dashboard billing status | Billing status | Reads `am_subscriptions` and shows current plan. |
| Publish validation | Publish | Publish fails if title, offer, CTA, or contact are empty. |
| Slug uniqueness | Publish | If slug exists, app appends `-2` and saves unique slug. |
| Delete confirmation | Delete | Delete asks confirmation before removing page. |
| Copy review replace | Replace | Replace swaps banned word with first allowed word and saves field. |
| Export download | Export HTML | Export button downloads `page.html` and records filename. |
| Brief validation | Generate | Generate fails if brief is empty. |
| Rule validation | Add rule | Add rule rejects empty word and shows error. |
| Settings validation | Update contact email | Update saves only valid email. |
| Billing status check | Dashboard | Dashboard shows plan from `am_subscriptions`. |
| Public page load | Published page | Server records view before rendering page. |

## Data model
- The app uses the shared iMac-hosted Postgres database, namespaced by app with the `am_` prefix.
- The app connects to the shared database through env config; disconnecting means the app stops pointing at it, but the app itself is not lost.
- There is no per-app database.
- Browser-local data is only the WorkOS session cookie and Stripe redirect state; no localStorage persistence.
- Seed data ships on day one: the sample plain page and the keyword rules.

| Table | Stores | Columns |
|---|---|---|
| `am_pages` | Plain pages created by users | id, user_id, slug, title, offer, audience, why, proof, cta, contact, brief, status, published_at, created_at, updated_at |
| `am_rules` | Banned and allowed words | id, word, type, created_at |
| `am_seed_pages` | Sample page data shipped on day one | id, title, offer, audience, why, proof, cta, contact |
| `am_billing_plans` | Stripe plan mapping | id, name, price_cents, stripe_product_id, stripe_price_id, active |
| `am_subscriptions` | User billing state | id, user_id, plan_id, stripe_payment_id, stripe_subscription_id, status, started_at, cancelled_at, last_payment_at |
| `am_page_views` | Public page view counts | id, page_id, viewed_at |
| `am_contact_clicks` | CTA click counts | id, page_id, clicked_at |
| `am_exports` | Generated HTML export records | id, page_id, filename, created_at |
| `am_user_settings` | Account settings | id, user_id, contact_email, billing_status, created_at, updated_at |
| `am_page_revisions` | Saved draft revisions | id, page_id, title, offer, audience, why, proof, cta, contact, created_at |
| `am_copy_review_flags` | Copy review scan results | id, page_id, field_name, banned_word, suggested_word, reviewed_at |
| `am_stripe_events` | Stripe webhook audit trail | id, event_type, stripe_event_id, user_id, plan_id, status, received_at |

## Shared database vs browser
| Store | Shared database | Browser |
|---|---|---|
| App data | Pages, rules, billing state, views, clicks, exports, settings | WorkOS session cookie and Stripe redirect state only |
| Persistence | Laravel migrations and seed data | No localStorage persistence |

## Auth
- Sign-in is through the shared Albert Pass WorkOS application (Albert Pass by Glenride), one WorkOS application for all factory apps.
- This app registers only its own callback/redirect URL under Albert Pass; there is no per-app WorkOS application, client ID, or API key.

| Role | Can do |
|---|---|
| Visitor | View landing, sample page, published pages, pricing, and rules; cannot create, edit, publish, or pay. |
| Signed-in free user | Create one draft, edit fields, preview, publish one page, view rules, update settings, and view billing; cannot use copy review, template, build brief, or export. |
| Paying user | Use copy review, template, build brief, export HTML, and manage multiple pages; billing status is stored in `am_subscriptions`. |

## Billing
- Stripe billing is built into the factory Laravel starter kit; Stripe stays per-app with its own Stripe products, prices, and webhook secret.

| Plan | Price | Stripe behavior | What it unlocks |
|---|---|---|---|
| Free | $0 | No Stripe checkout required | One draft, one published page, basic editor, rules, settings |
| Template | $49 one-time | Stripe checkout creates a one-time payment record | Copy review, plain template, export HTML |
| Build | $299 one-time | Stripe checkout creates a one-time payment record | Brief-to-page generation, copy review, template, export HTML |

- On subscribe/purchase: Stripe webhook updates `am_subscriptions`, unlocks features, and shows the plan on dashboard and editor.
- On cancel/refund: Stripe webhook marks the entitlement cancelled, removes paid features, and leaves published pages available.
- On failed payment: Stripe webhook marks the payment failed, keeps the user on free features, and shows a retry link on billing.
- On webhook receipt: the app stores the event in `am_stripe_events` for audit and retries.

## Hosting
- The app is served live from the iMac at a factory-assigned live URL.
- The factory Laravel starter kit runs live on the iMac; the shared Postgres database is on the same iMac.
- The app points to the shared iMac Postgres database through env config; no hard-coded URLs are required.
- The live URL is configured through env variables and can be changed without changing app code.

## What the real build adds
- WorkOS accounts replace the static visitor-only page.
- Stripe checkout replaces hardcoded contact-only CTA.
- Shared Postgres stores pages, rules, billing state, views, clicks, and exports.
- Page editor creates, saves, previews, publishes, deletes, and exports real pages.
- Rule engine scans banned words and suggests allowed replacements.
- Build brief turns a service description into a plain page draft.
- Billing unlocks copy review, template, and build features.
- Published pages have real URLs and contact click tracking.
- Settings store account contact email and billing status.
- Seed data ships as real database rows, not hardcoded page text.
- The app can be disconnected from the shared database without losing the app itself.
- The static prototype remains only as the visual reference for the plain-page template.
- Revisions and Stripe events make the app auditable rather than a one-page mock.

## Rules and seed data
| Rule type | Values |
|---|---|
| Banned words | "revolutionary", "game-changing", "unlock", "scale", "optimize", "AI-powered", "platform", "solution", "funnel", "growth", "conversion", "branding", "premium", "cutting-edge" |
| Allowed words | "plain", "simple", "direct", "real", "person", "offer", "service", "price", "contact" |
| Seed page | Title: "I build plain pages for makers who hate marketing"; Offer: "A one-page site that sells one service."; Who it is for: "Indie makers, consultants, and small businesses."; Why it matters: "Plain pages feel real; polished pages feel like AI slop."; CTA: "Email me at maya@example.com"; Proof: "Built in under 1 hour." |

## Monetization
- Buyer: Maya, a 34-year-old indie maker selling a consulting offer and needing a plain page to look human.
- Price: $299 one-time for a plain page build (proposal; $49 template option).
- What paying adds beyond the free page: the built page plus a copy review that removes marketing fluff and keeps the offer direct.
- First paid test: Maya pays $299 for a plain page build by Nov 30, 2026.

## Success check
- One maker pays $299 for a plain page build and one visitor says the page feels real and simple.

## Distribution
- First channel: D'Vaughn's X/Threads via the bot; first named customer/community: Maya, an indie maker in the Den.

## Measure
- Time to build: under 1 hour.
- Trust note: one visitor says it feels real, simple, or trustworthy.
- Contact clicks: stored in `am_contact_clicks`.
- Page views: stored in `am_page_views`.
- Next step after prototype: compare against a polished page with real traffic.

## Constraints
- No analytics dashboard.
- No chatbot, email funnel, CRM, A/B testing, testimonials carousel, dark mode, fancy layout, or SaaS landing page.
- No localStorage-only persistence.
- No static hosting proposal; the app runs live on the iMac.
- Anti-marketing is not bad design. It is stripped-down honesty.

Preproduction branding: PlainPage
- App name: PlainPage.
- Logo/mark direction: a plain square with one black horizontal line and a small hand-drawn asterisk, like a typed page with a human mark.
- Color palette: Paper #f6f4ef, Ink #111111, Alert red #c94f4f, Graphite #444444.
- Typography pairing: IBM Plex Mono for headings and labels, Georgia for body text.
- Voice/tone: direct, human, and unpolished; the app says what the offer is without hype.
- Brand application: these values are set in the starter kit theme config; no image files are required.
