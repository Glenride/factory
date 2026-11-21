# PRD — #18 Small private invite-only rooms

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for small private rooms (the public internet feels like an ad and a bot farm, all the good conversations and deals are moving into small invite-only groups)"

PRD outline: prototype #18 — small private rooms

Problem:
The public internet is noisy, ad-heavy, bot-filled, and low-trust. The best conversations, deals, and recommendations are moving into small invite-only groups, but existing tools are fragmented, public, or too complex.

User:
Hosts of trusted communities: friends, local groups, niche hobbyists, deal hunters, small teams, and private networks. They want a quiet, private place to share, ask, trade, and decide without public exposure.

Core loop:
One room demo with 5 sample posts hardcoded. The visitor can add a post to localStorage and reply to a sample post. The invite code is a hardcoded string shown on the page. No one else can join.

Explicit demo rules:
- Hardcoded room title: "Den Deal Room Demo".
- Hardcoded room description: "A small private room for trusted friends and deal hunters to share questions, recommendations, and local deals."
- Hardcoded invite code shown on page: `DEN-DEALS-2026`.
- Hardcoded sample dataset:

| Sample post | Title | Body | Deal price/link |
|---|---|---|---|
| 1 | "Best local coffee shop for quiet work?" | "Looking for a place with good coffee, low noise, and no laptop ban." | none |
| 2 | "Deal: used kayak for $180" | "Nearby seller has a used kayak for $180. Good for weekend fishing." | `https://example.com/kayak` |
| 3 | "Recommendation: small private Discord alternative?" | "What tools feel quieter than public feeds for trusted groups?" | none |
| 4 | "Question: who has a spare projector?" | "Need one for a small private meeting this week." | none |
| 5 | "Deal: $120 for a used bike rack" | "Seller is local and can meet at a public parking lot." | `https://example.com/bike-rack` |

- Add-post rule: when the visitor submits a post, the page appends it to browser localStorage under `demoPosts` and displays it in the feed. It does not send the post to anyone.
- Reply rule: when the visitor clicks "Reply" on a sample post, the page appends the reply to browser localStorage under `demoReplies` and displays it under that post. It does not notify anyone.
- Invite-code rule: the page displays the hardcoded invite code string. It does not create accounts, verify members, or restrict access across devices.

Build first: single HTML page
- Room title and short description
- Invite code display: hardcoded string `DEN-DEALS-2026`
- Simple feed of posts: 5 hardcoded sample posts plus this visitor’s localStorage posts
- Post form: title, body, optional deal price/link
- Reply button on each post
- Copy invite code button
- Browser localStorage only for posts and replies on one device
- No login; invite code is a hardcoded string shown on the page
- No real multi-user room; no one else can join

What NOT to build:
- Accounts, passwords, email verification
- Public discovery, search, feeds, recommendations
- Moderation, reporting, spam filters
- Payments, escrow, marketplace infrastructure
- Mobile app, desktop app, real-time chat
- Analytics dashboards, bot detection, AI assistants
- Complex permissions, roles, group management
- Server, backend, database, live data, multi-user rooms, real invite links, hosted membership

Monetization:
- Buyer: a host of a trusted community, specifically a Den host running a private deal-hunting room.
- Price: $9/mo per room (proposal).
- What paying adds beyond the free page: a real hosted room with real members, real invite links, and persistent room data.
- First paid test: one Den host pays $9/mo for a real room by December 20, 2026.

Distribution:
- First channel: the Den / Prism audience.
- First named customer or community: a Den host running a private deal-hunting room.

Success check:
- Primary: one named Den host signs a pilot and pays $9/mo for a real room; the demo is judged on whether the host says "this feels quieter than the public internet."
- Secondary usage signals only: 5 sample posts visible, 1 visitor-added post stored in localStorage, 1 reply stored in localStorage.
