# PRD — #02 Offline, no-camera spaces

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for places with no cameras and no recording (being offline and unseen is turning into the new status symbol)"

PRD outline — Prototype #02: Unseen Places

Problem:
People increasingly value being offline, unrecorded, and unseen. Current apps reward visibility, check-ins, and content capture. There is no simple way to discover, verify, or signal participation in places where cameras and recording are not allowed.

User:
Privacy-conscious users, event attendees, creators, and people seeking status through absence rather than exposure. Secondary users: venues, hosts, and communities that want to advertise “no recording” as a feature.

Core loop in 3 steps:
1. A place is listed as “no cameras, no recording.”
2. A host, attendee, or community attests that the place follows the rule.
3. A user visits and receives an ephemeral “unseen” badge or receipt proving they were there without being recorded.

What to build first:
A single HTML page with:
- A short intro: “Places where you are not recorded.”
- A list of sample places.
- A simple form to add a place: name, type, rule, optional host.
- A “claim unseen” button that generates a badge text or timestamp.
- A small explanation of why being unseen is status.
- No backend, no login, no maps, no camera detection.

What NOT to build:
- Accounts or profiles.
- GPS tracking.
- Real-time verification.
- Social feeds.
- Analytics dashboards.
- Payments.
- Mobile app.
- Camera scanning or hardware integration.
- Moderation systems.
- Complex trust scoring.

Success check:
The prototype succeeds if a user can understand the concept in under 30 seconds, add or claim a place, generate a badge, and explain why “unseen” is valuable. A strong signal is users asking for more places or wanting to share the badge without revealing location details.
