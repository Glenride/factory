# PRD — #29 Local-only, refuses to scale

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for stuff that only works locally. The internet feels like one giant mall where every city has the exact same coffee shops and trends. Things that refuse to scale are suddenly cool again."

PRD outline — Prototype #29: Local-only things

Problem: The internet flattens culture into repeatable global trends. Users crave things that only make sense in a specific place: a neighborhood bakery, street-specific slang, a local festival, a bus route, a shop that cannot be franchised. Current discovery tools optimize for scale, not locality.

User: A Cincinnati local aged 25–45 who lives in or near a specific neighborhood, wants to feel rooted, and would pay to discover places, rituals, and events that cannot be replicated elsewhere. The buyer is a local Cincinnati business that wants to be found by locals.

Core loop:
1. A user selects a neighborhood from the hardcoded Cincinnati neighborhood list.
2. The page shows only items that pass the local-only rule below.
3. The user saves an item or visits it using the page URL. No shareable per-item link is generated.
4. The page shows the item’s “why it only works here” line from the hardcoded dataset.

Local-only rule:
An item appears only if it meets all three conditions:
- It is tied to a specific Cincinnati place, team, neighborhood, event, or local habit.
- It cannot be delivered, franchised, or meaningfully copied in another city without losing its local meaning.
- It has a concrete location or neighborhood anchor.

Keyword map:
- Include if the item contains: Cincinnati, Reds, Over-the-Rhine, Eden Park, Clifton, Norwood, Covington, Great American Ball Park, neighborhood, local-only, cannot scale, place-bound.
- Exclude if the item contains: nationwide, franchise, global, scalable, online-only, delivery anywhere, generic coffee shop, generic trend.

Hardcoded sample dataset:
1. Cincinnati Reds game day at Great American Ball Park  
   Location: 100 Broadway, Cincinnati, OH 45202  
   Why it only works here: The game day ritual depends on the local team, stadium, neighborhood traffic, and Cincinnati fans’ shared routine.

2. Over-the-Rhine street art walk  
   Location: Over-the-Rhine, Cincinnati, OH 45202  
   Why it only works here: The murals, blocks, and neighborhood history are specific to Over-the-Rhine; copying the walk elsewhere removes the local context.

3. Cincinnati Reds pre-game tailgate at Great American Ball Park  
   Location: Great American Ball Park parking area, Cincinnati, OH 45202  
   Why it only works here: The tailgate culture is tied to the Reds, the stadium location, and local fans’ game-day habits.

4. Eden Park neighborhood block party  
   Location: Eden Park, Cincinnati, OH 45202  
   Why it only works here: The party depends on the specific street grid, neighbors, and local civic identity of Eden Park.

5. Cincinnati chili tasting at a local Cincinnati chili spot  
   Location: Cincinnati, OH 45202  
   Why it only works here: Cincinnati chili is a local food style tied to Cincinnati’s regional palate and neighborhood habits; it loses meaning when treated as a generic national trend.

Build first: single HTML page with a simple local-only directory. Include: place selector, 5 sample local-only items, each with name, location, “why it only works here,” and a small action: save, copy the page link, visit. No accounts, no backend, no maps API. Use static data and plain CSS. Browser localStorage is the only persistence.

What NOT to build: no recommendation engine, no user profiles, no business onboarding, no payment, no mobile app, no global search, no analytics dashboard, no marketplace, no AI generation, no live event feeds, no shareable per-item link, no server, no database, no multi-user system.

Monetization:
- Buyer: A local Cincinnati business that wants to be found by locals.
- Price: $25/mo per listing (proposal).
- What paying adds beyond the free page: a featured listing plus a “why it only works here” story placed above the free local-only items.
- First paid test: one Cincinnati business pays $25/mo for a featured local-only listing by the end of the first prototype week.

Distribution: First channel: D’Vaughn’s Cincinnati network. First named customer or community: Cincinnati local businesses connected through D’Vaughn’s neighborhood network.

Success check: One Cincinnati business pays $25/mo for a featured listing, and 3 visitors save or visit a listed item. Usage counts are secondary only.
