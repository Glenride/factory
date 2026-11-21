# PRD — #16 Small-market tools for lobster fishermen

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for markets too small to matter before (500 lobster fishermen was never worth a team, now it's a real business if you can figure out what to build value to add to these fishermen lives!)"

PRD outline: Prototype #16 — Lobster Fisherman Value Engine

Problem:
500 independent lobster fishermen are too small for traditional vendors to serve, but they face repeated, costly problems: wasted trips, gear failures, poor market timing, weather uncertainty, and fragmented local knowledge. A tiny, focused product can create real value if it helps them make better daily decisions.

User:
Independent lobster fishermen in coastal communities, mostly 30–65, mobile-first, low tolerance for complex software, seasonal income, practical and time-constrained.

Core loop in 3 steps:
1. Fisherman logs a trip in under 30 seconds: location, catch, gear issues, weather, and market price.
2. The system compares the trip to local patterns and gives one clear recommendation: where to fish, what gear to fix, or when to sell.
3. Fisherman records the outcome, improving future recommendations.

What to build first:
A single HTML page with:
- Simple trip entry form
- Basic dashboard showing top 3 recommendations
- Estimated savings or risk warning
- Peer benchmark: “Fishermen near you are doing better when…”
- No login required for first test

What NOT to build:
- Full mobile app
- Marketplace
- AI chatbot
- Hardware sensors
- Complex analytics
- Multi-region support
- Payment system
- Compliance portal
- Social network

Success check:
20 fishermen use the page within 2 weeks. At least 10 report saved time or money. At least 5 return for a second trip. One measurable outcome: $50–$200 saved per trip, fewer gear failures, or better catch timing.
