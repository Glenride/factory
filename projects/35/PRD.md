# PRD — #35 Third places: run clubs, saunas, neighborhood clubs

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the death of third places (there is almost nowhere left to just hang out without spending $50, which is why run clubs, saunas, and neighborhood clubs are blowing up)"

PRD #35: Third Place Finder

Problem:
People want low-cost, spontaneous places to hang out, but most social spaces require spending money, membership, or planning. Run clubs, saunas, and neighborhood groups are growing because they offer simple, recurring, low-friction connection.

User:
Local adults aged 25-45 who want casual social contact without bars, expensive classes, or complicated scheduling. They are often new to a neighborhood, lonely, or tired of “going out” as a paid activity.

Specific user:
Maya, 31, Cincinnati, recently moved to Over-the-Rhine, wants a low-cost recurring hangout without bars or $50 outings. She does not pay; the venue or club host pays.

Core loop:
1. The page lists 5 hardcoded third places in one named neighborhood (Over-the-Rhine, Cincinnati to start), each with type, cost, time, distance, and a “Join” button.
2. When a visitor taps “Join,” the page increments a local counter stored in localStorage for that place. No live listings, no real RSVPs from other people.
3. The visitor shows up, meets people, and returns because the place is easy, local, and repeatable.

What to build first:
A single static HTML page that lists nearby third places and upcoming casual meetups. Browser localStorage is the only persistence. No server, no backend, no accounts/login, no payments, no chatbot, no database, no live data, no multi-user, no mobile app.

Hardcoded sample dataset written into the page:

| Place | Type | Cost | Time | Distance | Recurring | Join counter rule |
|---|---|---:|---|---:|---|---|
| Cincinnati Run Club | Run club | Free | Tue 6:30 pm | 1.2 mi | Weekly | localStorage key `join-count-cincinnati-run-club` starts at 0; each Join tap adds 1 |
| Cincinnati Sauna Club | Sauna | $10 | Wed 8:00 pm | 2.0 mi | Weekly | localStorage key `join-count-cincinnati-sauna-club` starts at 0; each Join tap adds 1 |
| Over-the-Rhine Neighborhood Club | Neighborhood club | Free | Sat 10:00 am | 0.8 mi | Weekly | localStorage key `join-count-over-the-rhine-neighborhood-club` starts at 0; each Join tap adds 1 |
| Cincinnati Public Library Downtown | Library meetup | Free | Thu 7:00 pm | 1.5 mi | Weekly | localStorage key `join-count-cincinnati-public-library-downtown` starts at 0; each Join tap adds 1 |
| Cincinnati Maker Space Open Night | Maker space | Under $10 | Fri 6:00 pm | 3.0 mi | Weekly | localStorage key `join-count-cincinnati-maker-space-open-night` starts at 0; each Join tap adds 1 |

Join button rule:
- Each “Join” button has a place ID.
- On click, the page reads the localStorage value for that place ID.
- If the value is missing, it starts at 0.
- The page adds 1 and writes the new value back to localStorage.
- The page displays only that local counter. It does not show RSVPs from other people.

Filter keyword map:
- “Free” shows rows where Cost is `Free`.
- “Nearby” shows rows where Distance is 2.0 mi or less.
- “Recurring” shows rows where Recurring is `Weekly`.
- “Quiet” shows rows where Type is `Library meetup`, `Neighborhood club`, or `Sauna`.
- “Active” shows rows where Type is `Run club` or `Maker space`.

Featured listing rule:
- A paid featured listing is hardcoded in the HTML with a `featured` class and a visible badge: “Featured.”
- The weekly “what’s on” line is hardcoded text inside the featured listing.
- No backend updates are required.

Bring-a-friend rule:
- “Bring a friend” is a local-only note saved in localStorage as `bring-friend-{place-id}`.
- It does not create a real RSVP, invite anyone, or notify anyone.

What NOT to build:
- Accounts
- Payments
- Chat
- Event creation
- Mobile app
- AI recommendations
- Complex profiles
- Verification
- Notifications
- Business partnerships
- Full maps or backend database
- Live listings
- Real RSVPs from other people
- Server/backend
- Live data
- Multi-user persistence
- Chatbot
- Database
- Mobile app

Monetization:
- Buyer: Cincinnati Run Club, a named Cincinnati venue/host.
- Price: $25/mo per listing (proposal).
- What paying adds beyond the free page: a featured listing plus a weekly “what’s on” line, added manually to the static HTML.
- First paid test: Cincinnati Run Club signs a pilot and pays $25/mo for a featured listing by December 1, 2026. The visitor does not pay. The venue pays.

Distribution:
First channel: D’Vaughn’s own Cincinnati network; first named customer: Cincinnati Run Club; first visitors: run clubs and the Den.

Success check:
One named Cincinnati venue signs a pilot and pays $25/mo for a featured listing; the static page records 3 Join taps in localStorage on the test device. Usage counts are secondary only.
