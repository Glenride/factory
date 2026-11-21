# PRD — #16 Small-market tools for lobster fishermen

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for markets too small to matter before (500 lobster fishermen was never worth a team, now it's a real business if you can figure out what to build value to add to these fishermen lives!)"

PRD outline: Prototype #16 — Lobster Fisherman Value Engine

Problem:
500 independent lobster fishermen are too small for traditional vendors to serve, but they face repeated, costly problems: wasted trips, gear failures, poor market timing, weather uncertainty, and fragmented local knowledge. A tiny, focused product can create real value if it helps them make better daily decisions.

User:
Independent lobster fishermen in coastal communities, mostly 30–65, mobile-first, low tolerance for complex software, seasonal income, practical and time-constrained. Concrete user: a 45-year-old independent lobster fisherman who just lost $150 on a wasted trip because of a trap leak and would pay $5/mo to avoid another gear failure or bad market timing.

Core loop in 3 steps:
1. Fisherman logs a trip in under 30 seconds: location, catch, gear issues, weather, and market price.
2. The page applies a hardcoded rule table below and gives one clear recommendation: where to fish, what gear to fix, or when to sell.
3. Fisherman records the outcome in browser localStorage. The page can show saved trip history, but recommendations remain the hardcoded rule table; the page does not learn from other fishermen or use live data.

Hardcoded recommendation rule table:

| Weather | Catch | Gear issue | Market price | Rule-based recommendation | Risk warning | Estimated savings |
|---|---:|---|---:|---|---|---:|
| Clear | 20+ | None | $12/lb or higher | Return to same location and sell today | Low | $120 |
| Clear | 15+ | None | $8/lb or lower | Hold catch for 24 hours if storage permits | Storage risk | $80 |
| Clear | 10 or less | None | $12/lb or higher | Try sample alternate location: Harbor A | Low catch risk | $60 |
| Rain/wind | 10 or less | None | $8/lb or lower | Do not fish; wait for a better weather window | Low catch risk | $50 |
| Rain/wind | 15+ | Trap leak | $8/lb or lower | Fix trap before next trip; delay sale | High gear failure risk | $150 |
| Clear | 15+ | Bait shortage | $12/lb or higher | Restock bait before next trip; sell today | Medium bait shortage risk | $100 |

Top 3 recommendation display rule:
1. If a gear issue is entered, show the gear recommendation first.
2. If market price is $12/lb or higher, show “sell today” as the second recommendation.
3. If weather is rain/wind and catch is 10 or less, show “wait for better weather” as the third recommendation.

Hardcoded sample dataset:
- Trip 1: Clear weather, 22 lobsters, no gear issue, market price $14/lb → recommendation: return to same location and sell today; estimated savings: $120.
- Trip 2: Rain/wind, 8 lobsters, trap leak, market price $7/lb → recommendation: fix trap before next trip and delay sale; estimated savings: $150.
- Trip 3: Clear weather, 18 lobsters, bait shortage, market price $13/lb → recommendation: restock bait before next trip and sell today; estimated savings: $100.

Peer benchmark sample line:
Sample benchmark: “In the hardcoded sample dataset, trips with gear issues before departure had lower catch.” This is sample text only, not live peer data.

What to build first:
A single responsive static HTML page with:
- Simple trip entry form
- Basic dashboard showing top 3 recommendations from the hardcoded rule table
- Estimated savings or risk warning from the hardcoded rule table
- Peer benchmark sample line, labelled as sample
- No login required for first test
- Browser localStorage is the only persistence; it stores trip entries on one device only

What NOT to build:
- Full mobile app
- Marketplace
- AI chatbot
- Hardware sensors
- Complex analytics
- Multi-region support
- Payment system
- Compliance portal
- Social network
- Server
- Backend
- Database
- Live data
- Multi-user
- Accounts/login
- In-page payments

Monetization:
- Buyer: independent lobster fishermen in Harbor Lobster Co-op, starting with co-op members.
- Price: $5/mo or $49/season (proposal; unverified).
- What paying adds beyond the free page: a full season logbook saved in localStorage, a downloadable CSV export, and a manual quarterly recommendation review by the project owner. Payment is handled manually outside the static page.
- First paid test: Harbor Lobster Co-op signs a pilot and pays $49/season for 5 members by Dec 15, 2026.

Distribution: First channel: Harbor Lobster Co-op dock bulletin and in-person pilot meeting; first named customer/community: Harbor Lobster Co-op.

Success check:
- Primary: 5 independent lobster fishermen pay $5/mo for the first month by Dec 15, 2026, and one reports a saved trip or an avoided gear failure.
- Secondary usage counts only: 20 fishermen open the page within 2 weeks; 10 report saved time or money; 5 return for a second trip.
