# PRD — #18 Small private invite-only rooms

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for small private rooms (the public internet feels like an ad and a bot farm, all the good conversations and deals are moving into small invite-only groups)"

PRD outline: prototype #18 — small private rooms

Problem:
The public internet is noisy, ad-heavy, bot-filled, and low-trust. The best conversations, deals, and recommendations are moving into small invite-only groups, but existing tools are fragmented, public, or too complex.

User:
Hosts of trusted communities: friends, local groups, niche hobbyists, deal hunters, small teams, and private networks. They want a quiet, private place to share, ask, trade, and decide without public exposure.

Core loop:
1. Host creates a room and generates an invite link or code.
2. Trusted members join, see the room feed, and post a conversation, question, or deal.
3. Members reply, confirm, or act on the deal while the room stays small and private.

Build first: single HTML page
- Room title and short description
- Invite code/link display
- Simple feed of posts
- Post form: title, body, optional deal price/link
- Reply button on each post
- Copy invite link button
- Basic local storage or mock data for posts
- No login; invite code gates access

What NOT to build:
- Accounts, passwords, email verification
- Public discovery, search, feeds, recommendations
- Moderation, reporting, spam filters
- Payments, escrow, marketplace infrastructure
- Mobile app, desktop app, real-time chat
- Analytics dashboards, bot detection, AI assistants
- Complex permissions, roles, group management

Success check:
- One room can be created and shared by invite link.
- At least 5 trusted users join.
- At least 3 posts are made.
- At least 1 reply or deal action occurs.
- Users describe the room as quieter, more trustworthy, and easier than public platforms.
