# PRD — #28 Software you actually own

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for software you actually own (people are exhausted from renting 30 different subscriptions every month, pay once and run it on your own machine is a massive wedge)"

PRD outline: Prototype #28 — Own Your Software

Problem:
People are exhausted by paying monthly for dozens of subscriptions they barely use. SaaS creates recurring costs, vendor lock-in, and anxiety when tools disappear or prices rise. A strong wedge is software you buy once, install locally, and run on your own machine.

User:
- Concrete user: Alex, 34, solo creator/freelancer in the Den, paying $40/month for tools, wants to stop recurring bills and own software locally.
- Solo creators, freelancers, small teams, and privacy-minded users.
- People who want predictable costs, local control, and fewer recurring bills.
- Users tired of “renting” software and wanting tools they actually own.

Core loop:
1. Discover: user sees a hardcoded starter-pack pitch on one static HTML page.
2. Buy intent: user clicks “Get the starter pack” or “Sign pilot”; the click writes a localStorage record. No payment is processed.
3. Run: actual local installers are outside the prototype; the page only proves demand.

What to build first:
A single static HTML page that proves the wedge.

Include:
- Headline: “Stop renting software. Own it.”
- Short explanation: pay once, run locally, no subscription.
- Three placeholder tool slots: note-taking, PDF editing, time tracking. The page is a landing test for a starter pack D'Vaughn will assemble. The three tools are placeholders until he names them.
- Hardcoded sample dataset written into the page:
  - `tool_slots`: `["note-taking", "PDF editing", "time tracking"]`
  - `starter_pack_price`: `99`
  - `pilot_price`: `49`
  - `first_named_buyer`: `"Alex, solo creator"`
- One clear CTA: “Get the starter pack” or “Sign pilot”.
- Explicit CTA rule: clicking “Get the starter pack” writes `preorder_intent` to localStorage with `{amount: 99, timestamp: Date.now()}`. No payment is processed.
- Explicit pilot rule: clicking “Sign pilot” writes `pilot_intent` to localStorage with `{buyer: "Alex", amount: 49, timestamp: Date.now()}`. No payment is processed.
- Simple mock “buy once” button: clicking it logs interest to localStorage only.
- Trust signals: local install, no account required, works offline.
- Persistence rule: browser localStorage is the only persistence. No server, no backend, no database, no live data, no multi-user, no mobile app.

What NOT to build:
- Full marketplace.
- Payment integration.
- User accounts.
- Cloud sync.
- License management.
- Complex app catalog.
- Native installers yet.
- Analytics dashboards.
- Server.
- Backend.
- Live data.
- Multi-user features.
- Mobile app.
- Chatbot.
- Database.
- Login.
- Payments.

Monetization:
- Buyer: Alex, a solo creator/freelancer in the Den.
- Price: $99 starter pack (proposal; unverified).
- What paying adds beyond the free page: actual installers plus a no-subscription guarantee.
- First paid test: Alex signs a pilot for $49 by Dec 1, 2026.

Distribution:
- First channel: D'Vaughn's X/Threads via the bot.
- First named community: the Den.

Success check:
One named Den member signs a pilot for $49 by clicking “Sign pilot” and localStorage stores `pilot_intent: {buyer: "Alex", amount: 49, timestamp: ...}`. Usage counts are secondary only.

Measure:
- CTA click rate (secondary).
- localStorage pilot intent entries (secondary).
- localStorage preorder intent entries (secondary).
- Qualitative signal: users mention subscription fatigue and ask for local alternatives.
