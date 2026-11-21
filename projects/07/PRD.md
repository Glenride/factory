# PRD — #07 Throwaway software for one occasion

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for throwaway software (not everything needs to be a $20 a month subscription, tiny apps made for one trip, one wedding, or one group chat are coming)"

PRD outline — prototype #07: throwaway software

Problem:
People often need tiny software for one moment: a trip, wedding, party, group chat, or temporary task. Existing tools are overbuilt, subscription-based, account-heavy, and hard to abandon. The result is friction, unused apps, and digital clutter.

User:
Maya, a 34-year-old trip organizer planning a weekend trip with 8 friends. She just lost a shared spreadsheet, does not want a $20/month app, and would pay $5 for a disposable trip app that closes after the trip.

Core loop in 3 steps:
1. Create a throwaway app from a template: choose a purpose, enter basic details, and generate a copyable URL-encoded state.
2. One device demo: the organizer fills the form, the page renders the app view, and the state lives in the URL so it can be copied and reopened.
3. Expire or archive: after the event ends, the page clears localStorage, shows a static summary from the URL state, and closes the app.

What to build first:
Build a single static HTML page that demonstrates the full loop.

The page should include:
- A template picker with hardcoded sample dataset:
  - Trip checklist: title, date, participants, packing items, tickets, snacks.
  - Wedding RSVP: title, date, participants, RSVP status, meal choice.
  - Group chat poll: title, date, participants, options, demo vote counts.
  - Event schedule: title, date, participants, schedule rows with time and task.
  - Temporary task list: title, date, participants, tasks with done/not-done status.
- A simple create form: title, date, participants, purpose, end date.
- A generated app view with a copyable URL-encoded state, not a hosted shareable link.
- URL-encoded state as the only sharing mechanism:
  - Example URL state: `?template=trip&title=Weekend+Trip&date=2026-12-01&participants=Maya+Alex+Jordan&items=Tickets,Snacks,Packing&end_date=2026-12-03`
  - If no URL state exists, the page loads the hardcoded sample dataset:
    - Title: Weekend Trip to Austin
    - Date: 2026-12-01
    - Participants: Maya, Alex, Jordan
    - Items: Tickets, Snacks, Packing
    - End date: 2026-12-03
- Browser localStorage as the only persistence on one device.
- An “end event” button with an explicit rule:
  - If the current date is after the end date, or the organizer clicks “End event,” set `localStorage.throwaway_closed = true`.
  - Render a static summary from the URL state.
  - Clear the active app state from localStorage.
  - Do not delete server data because there is no server.

The first version should feel like a disposable tool, not a product platform.

What NOT to build:
- Accounts or login.
- Billing or subscriptions.
- Dashboards or analytics.
- Mobile apps.
- Real-time collaboration.
- Multi-user participation.
- Permissions or admin controls.
- Long-term server storage.
- Integrations with calendars, email, or messaging platforms.
- Notifications.
- Settings or customization beyond the template.
- Server, backend, database, live data, payments, chatbot, or multi-user state.

Monetization:
- Buyer: Maya, a 34-year-old trip organizer planning a weekend trip with 8 friends.
- Price: $5 one-time per throwaway app (proposal; unverified).
- What paying adds beyond the free page: a custom short URL slug and a client-side 30-day expiry rule instead of a long raw URL state.
- First paid test: one organizer from The Den pays $5 for a real trip app by the next Den meetup.

Distribution: First channel: D'Vaughn's X/Threads via the bot; first named community: The Den.

Success check:
One organizer pays $5 and uses the app for a real event; the app is closed afterward with no maintenance. Secondary signal only: one organizer creates the app in under 2 minutes and reopens it from the copied URL.
