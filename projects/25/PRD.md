# PRD — #25 Housing and a stable home base

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for the housing and rootlessness problem (people can't afford to settle down, and the whole idea of a stable home base is up for grabs)"

PRD outline: prototype #25

Problem:  
Many people cannot afford to settle down. Housing is unstable, expensive, and fragmented. People move, rent, share, commute, or live in temporary arrangements. The result is rootlessness: no stable home base, no routine, no sense of belonging, and no practical way to build a life that feels anchored.

User:  
Maya, 28, a part-time retail worker in Cincinnati who rents a room in a shared house, moves every 6–8 months, and has no stable place to keep belongings, routines, or commitments. She cannot afford a lease, mortgage, or dedicated home base. She wants one small anchor that makes her life feel less scattered. Maya does not pay for the tool; the payer is the housing org serving her.

Monetization:  
- Buyer: Cincinnati Housing Coalition, a named Cincinnati housing nonprofit serving renters and unstable-housing clients. The user does not pay. The payer is the org.  
- Price: $1,000 one-time license per org (proposal).  
- What paying adds beyond the free page: a branded Home Anchor page with the org’s resources, referral path, and a pilot report template for staff.  
- First paid test: Cincinnati Housing Coalition pays $1,000 for a pilot with 20 clients by Dec 15, 2026.

Distribution:  
First channel: direct outreach to Cincinnati Housing Coalition; first named customer: Cincinnati Housing Coalition.

Core loop in 3 steps:  
1. Capture the current housing reality.  
The user records where they live, how stable it feels, what is uncertain, and what they want to protect.

2. Choose one anchor.  
The user selects a small, concrete thing that can make life feel more settled: a routine, a place, a community connection, a storage system, a financial habit, or a personal home base.

3. Take the next action.  
No magic: the page uses a hardcoded keyword map to show one next action.

| Anchor keyword typed by user | Next action shown on the page |
|---|---|
| routine | Set one 10-minute daily reset at the same time. |
| place | Put one labeled bin in the room you use most. |
| community | Message one neighbor or group member this week. |
| storage | Pack one bag of essentials and keep it in one place. |
| financial | Move one small amount to a labeled savings jar or account. |

If no keyword matches, the page shows this default next action: “Put one labeled bin in your room and put one essential item in it.”

Progress display rule:  
The page stores the anchor, next action, and completion checkbox in browser localStorage on the same device. If localStorage is empty, the page shows this hardcoded sample dataset:  
- Your anchor: “Friday 7pm kitchen reset”  
- Next action: “Put one box of kitchen supplies in a labeled bin”  
- Completed: no  

What to build first:  
A single static HTML page called “Home Anchor.”

The page should have:  
- A short intro: “Build a stable home base even if your housing is unstable.”  
- A form with fields:  
  - Current housing situation  
  - What feels unstable  
  - What you want to feel stable  
  - One anchor you can create this week  
  - Next action  
  - Completion checkbox  
- A simple progress display:  
  - “Your anchor: …”  
  - “Next action: …”  
  - “Completed: yes/no”  
- A small “why this matters” section explaining that stability can be built through routines, places, and commitments, not only through owning a home.

Persistence: browser localStorage only. No server, backend, accounts, login, payments, chatbot, database, live data, multi-user, or mobile app.

What NOT to build:  
- No user accounts  
- No payments on the page  
- No housing marketplace  
- No landlord tools  
- No legal advice  
- No AI chatbot  
- No mobile app  
- No dashboard  
- No complex onboarding  
- No real estate listings  
- No long-term planning system  
- No server  
- No backend  
- No database  
- No live data  
- No multi-user sharing  

Success check:  
Primary: Cincinnati Housing Coalition signs a pilot and pays $1,000 for a branded Home Anchor page by Dec 15, 2026. Secondary: one pilot user completes an anchor and takes the next action, and the org asks for the tool. Usage counts are secondary only.
