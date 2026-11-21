# PRD — #01 Small-group IRL meetups (solving loneliness)

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026 ~02:47 ET.
Source thesis: "build for solving loneliness (the more AI floods everything,
the more people crave real human connection, IRL and small social)"

## Problem

Loneliness is often not solved by more online interaction, but by low-friction,
small-group, in-person meetups. Existing apps are either too broad, too
social-network-heavy, or too dependent on messaging.

## User

Adults aged 25–45 who want occasional, structured, local meetups with 3–6
people around shared interests such as walking, coffee, board games,
volunteering, or neighborhood events.

## Core loop

1. Discover nearby small-group meetups with clear time, place, topic, and capacity.
2. RSVP with one tap and receive a simple confirmation with location and group size.
3. Attend, mark attendance, and optionally rate the meetup for future recommendations.

## What to build first

A single HTML page prototype that shows:

- A list of 5 nearby meetups
- Each meetup with title, time, location, interest tag, and "3 spots left"
- RSVP button
- Confirmation state after RSVP
- Simple "I attended" button
- Basic nearby filter by interest
- No login, no messaging, no chatbot, no profile page

## What NOT to build

- Chatbots or AI companions
- Direct messaging
- Full user profiles
- Payment
- Event creation by users
- Notifications
- Location tracking
- Social feeds
- Complex matching algorithms

## Success check

The prototype is successful if a user can:

- Find a meetup within 10 minutes
- RSVP without friction
- Understand exactly what the meetup is
- Feel confident enough to attend
- Mark attendance after the event

Key metric: at least 60% of users who view a meetup RSVP, and at least 40%
of RSVPs mark attendance.
