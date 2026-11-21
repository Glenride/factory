# PRD — #29 Local-only, refuses to scale

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for stuff that only works locally. The internet feels like one giant mall where every city has the exact same coffee shops and trends. Things that refuse to scale are suddenly cool again."

PRD outline — Prototype #29: Local-only things

Problem: The internet flattens culture into repeatable global trends. Users crave things that only make sense in a specific place: a neighborhood bakery, street-specific slang, a local festival, a bus route, a shop that cannot be franchised. Current discovery tools optimize for scale, not locality.

User: Curious locals, travelers, neighborhood organizers, small businesses, and people who want to feel rooted rather than globally generic.

Core loop:
1. A user enters a place or selects a neighborhood.
2. The page surfaces only things that cannot work elsewhere: local-only events, untransferable traditions, hyperlocal products, place-bound rituals.
3. The user saves, shares, or visits one thing, then sees why it fails outside that place.

Build first: single HTML page with a simple local-only directory. Include: place selector, 5 sample local-only items, each with name, location, “why it only works here,” and a small action: save, share, visit. No accounts, no backend, no maps API. Use static data and plain CSS.

What NOT to build: no recommendation engine, no user profiles, no business onboarding, no payment, no mobile app, no global search, no analytics dashboard, no marketplace, no AI generation, no live event feeds.

Success check: within 10 minutes, a user can pick a neighborhood, find at least 3 items that feel genuinely local, and understand why each item would not scale. If users say “this feels like my place,” the prototype works.
