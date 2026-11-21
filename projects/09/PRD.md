# PRD — #09 Effort on purpose, slowness and craft

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for things that take effort on purpose (when everything is instant and free, nothing feels earned, people will pay for slowness and craft)"

PRD outline — prototype #09

Problem:
When everything is instant, free, and frictionless, people feel less ownership, less satisfaction, and less meaning. Prototype #09 tests whether users will pay for deliberate effort, slowness, and craft when the experience makes them feel they earned something.

User:
Maya, 34, a gift-giver and maker who wants to send a handwritten letter to her mother for a birthday but has lost the habit of slow, tactile craft. She would pay $15 for a guided slow-craft kit if it helps her produce a finished keepsake.

Core loop in 3 steps:
1. User chooses the concrete task: write a handwritten letter to someone they care about.
2. The page records effort with explicit fields: minutes spent, three checkboxes, and a confirmation checkbox. The page displays an earned badge using this hardcoded rule:

| Minutes spent | Checkboxes completed | Badge shown |
|---:|---:|---|
| 0–10 | 0 | Not started |
| 10–20 | 1 | Started |
| 20–30 | 2 | Making progress |
| 30+ | 3 | Earned |

3. The page renders a printable keepsake card from the entered values and localStorage. No file is uploaded, stored, or shared.

What to build first:
A single static HTML page for the handwritten-letter task. This is one static HTML page: no server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app. Browser localStorage is the only persistence.

The page includes:
- A clear task prompt: “Write a handwritten letter, then confirm you completed it.”
- A local file preview: the user can choose an image of the letter; the image shows on the page in the browser only, and nothing leaves the browser.
- A confirmation checkbox: “I completed the letter.”
- A timer/step tracker: a local JavaScript timer plus a manual minutes field; values are stored in localStorage.
- An earned badge or completion card based on the scoring table above.
- A hardcoded sample dataset written into the page: Maya, 25 minutes, 3 checkboxes, badge: Earned.
- A short explanation of why slowness matters.

What NOT to build:
- Accounts
- Payments
- Analytics dashboards
- AI assistance
- Gamification beyond simple progress
- Multi-step onboarding
- Mobile app
- Social sharing
- Complex inventory or marketplace features
- Upload storage, file sharing, or server-side persistence

Monetization:
- Buyer: Maya, a 34-year-old gift-giver and maker who wants a crafted handwritten-letter keepsake.
- Price: $15 one-time for a slow-craft kit (proposal).
- What paying adds beyond the free page: a guided letter template, materials list, and a finished keepsake card layout delivered manually; the prototype shows a hardcoded sample of the finished keepsake card.
- First paid test: Maya signs a pilot agreement to pay $15 for the slow-craft kit by Nov 30, 2026.

Distribution:
First channel: D'Vaughn's X/Threads via the bot; first named customer/community: Maya, a 34-year-old gift-giver in the Slow Craft Circle maker community.

Success check:
One named buyer signs a pilot agreement to pay $15 for the slow-craft kit and completes the handwritten-letter task; completion is logged in browser localStorage on the page. Usage counts are secondary.
