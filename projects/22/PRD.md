# PRD — #22 Return to the physical

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the return to the physical (screens fill with slop, people crave the real world, the hands on, the local, the analog)"

PRD outline — Prototype #22: Return to the Physical

Problem: Digital feeds are saturated with low-quality, algorithmic slop. People feel overstimulated, disconnected, and unable to act in the real world. They want simple prompts that move them toward tangible, local, analog experiences.

User: A Cincinnati resident, 25–45, office worker, spending 4+ hours/day on screens, who wants to spend less time online and do one small physical thing nearby. They would pay $5 for a Cincinnati action pack if it helps them actually leave the screen and do something local.

## Monetization
- Buyer: A local Cincinnati business that wants to be featured as a physical action; first pilot buyer: a coffee shop in Over-the-Rhine.
- Price: $25/mo per business listing (proposal).
- What paying adds beyond the free page: the business’s action appears in the hardcoded action table for one week, and the user gets the full 30-action Cincinnati pack unlocked by a promo code stored in localStorage.
- First paid test: one Cincinnati coffee shop pays $25/mo for a one-week featured action by Dec 1, 2026.

## Distribution
First channel: D’Vaughn’s X/Threads bot posts; first named customer/community: Cincinnati neighborhood businesses in his network, starting with a coffee shop in Over-the-Rhine.

Core loop in 3 steps:
1. The page shows one action from a hardcoded list of 10 sample actions. The user picks a place from a dropdown (Cincinnati neighborhoods to start). No weather, no location, no live data.
2. The user accepts, completes it, and records a tiny proof: a photo, note, object, or timestamp saved in browser localStorage.
3. The page selects the next action using this rule: if the user selected a neighborhood and a goal keyword, show the first uncompleted action in the table matching both; if no match, show the first uncompleted action in the table; if all are completed, show Action ID 1.

Hardcoded action table written into the page:

| Action ID | Neighborhood | Goal keyword | Action | Proof | Nearby sample place |
|---|---|---|---|---|---|
| 1 | Over-the-Rhine | walk | Walk 10 minutes along Findlay Street and count three storefronts | timestamp | Findlay Market |
| 2 | Walnut Hills | touch | Touch three objects at a neighborhood library and note their texture | note | Cincinnati Public Library Walnut Hills |
| 3 | Hyde Park | make | Make a 10-minute sketch of a front porch | photo | Hyde Park fountain |
| 4 | Clifton | repair | Repair or tighten one loose door handle at home | photo | Clifton Hardware |
| 5 | Norwood | visit | Visit one local hardware store and ask for one tool recommendation | note | Norwood Hardware |
| 6 | West End | observe | Observe one tree for 5 minutes and write its name if known | note | West End park |
| 7 | Camp Washington | walk | Walk to a nearby mural and photograph it | photo | nearby mural |
| 8 | Eden Park | touch | Touch three leaves from one tree and note their color | note | Eden Park |
| 9 | Mount Adams | make | Fold a paper map of the neighborhood and mark one route | photo | Mount Adams overlook |
| 10 | Covington | share | Share one physical object with a neighbor or coworker | note | Covington Main Street |

Goal keyword map:
- walk: 1, 4, 7
- touch: 2, 5, 8
- make: 3, 9
- repair: 4
- visit: 5, 10
- observe: 6
- share: 10

What to build first: a single static HTML page with:
- one “do this now” card
- a hardcoded action table
- a Cincinnati neighborhood dropdown
- a goal keyword dropdown
- a simple “done” button
- a short journal entry field
- optional nearby places or analog activities as a hardcoded sample list only
- localStorage persistence for selected neighborhood, completed action IDs, and promo code unlock state
- no login, no feed, no social graph, no server, no backend, no accounts, no payments, no chatbot, no database, no live data, no multi-user, no mobile app

What NOT to build:
- no infinite feed
- no gamification badges
- no AI-generated content farm
- no complex maps or accounts
- no notifications designed to pull users back into screens
- no on-page marketplace or payment processing; paid listings are added offline as hardcoded rows
- no server, backend, database, live data, multi-user features, or mobile app

Success check: One named Cincinnati business signs a pilot and pays $25/mo for a one-week featured action, or one user buys a $5 Cincinnati pack and completes an action within 24 hours. Secondary signals only: completion rate, repeat visits, and qualitative feedback such as “I actually did something in the world.”
