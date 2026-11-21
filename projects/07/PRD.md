# PRD — #07 Throwaway software for one occasion

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for throwaway software (not everything needs to be a $20 a month subscription, tiny apps made for one trip, one wedding, or one group chat are coming)"

PRD outline — prototype #07: throwaway software

Problem:
People often need tiny software for one moment: a trip, wedding, party, group chat, or temporary task. Existing tools are overbuilt, subscription-based, account-heavy, and hard to abandon. The result is friction, unused apps, and digital clutter.

User:
A person organizing a one-off event or temporary group activity. They want something fast, disposable, and easy to share. They do not want to create an account, pay monthly, or maintain a tool after the event ends.

Core loop in 3 steps:
1. Create a throwaway app from a template: choose a purpose, enter basic details, and generate a shareable link.
2. Use it briefly: participants add items, RSVP, vote, track tasks, or coordinate plans.
3. Expire or archive: after the event ends, the app closes, summarizes what happened, and deletes or hides the data.

What to build first:
Build a single HTML page that demonstrates the full loop.

The page should include:
- A template picker: trip checklist, wedding RSVP, group chat poll, event schedule, or temporary task list.
- A simple create form: title, date, participants, and purpose.
- A generated app view with a shareable link or copyable state.
- Basic local storage or URL-encoded state so the app can be reopened.
- An “end event” button that archives or clears the app.

The first version should feel like a disposable tool, not a product platform.

What NOT to build:
- Accounts or login.
- Billing or subscriptions.
- Dashboards or analytics.
- Mobile apps.
- Real-time collaboration.
- Permissions or admin controls.
- Long-term storage.
- Integrations with calendars, email, or messaging platforms.
- Notifications.
- Settings or customization beyond the template.

Success check:
A user can create a throwaway app in under 2 minutes, share it with at least 3 people, use it for one event, and then close it without needing to maintain it. The prototype should prove that software can be useful for a single moment and then disappear cleanly.
