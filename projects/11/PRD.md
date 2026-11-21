# PRD — #11 Skin-in-the-game platform

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for skin in the game. The internet is full of free takes and bots. Any platform where people have to put real money, real names, or real work behind what they say wins."

PRD outline: Prototype #11 — Skin in the Game

Problem:
The internet rewards free takes, bots, and low-effort opinions. People can say anything without consequences. A useful platform needs stakes: real names, real money, or real work attached to claims.

User:
People who want credible opinions, predictions, or commitments: investors, creators, operators, researchers, and communities tired of anonymous noise.

Core loop in 3 steps:
1. A person posts a claim with identity and stake.
   Example: “I think this product will hit 10k users by June.”
   Stake: $50, a public name, or a deliverable.

2. The claim gets a verification path.
   The claimant defines how it will be judged: a metric, a deadline, a public artifact, or a third-party check.

3. The claim is resolved and reputation updates.
   If correct, the stake is returned or rewarded. If wrong, the stake is forfeited or the work is completed.

What to build first:
A single HTML page with:
- Claim form: claim text, name, stake type, stake amount, deadline, verification method.
- Simple leaderboard: claims, stakes, status, outcome.
- Local storage or a tiny backend to save claims.
- “Resolve” button to mark a claim as true, false, or pending.
- No login, no payments, no feeds.

What NOT to build:
- Full user accounts.
- Real payment rails.
- Social comments.
- AI bots.
- Moderation tools.
- Mobile app.
- Complex gamification.
- Crypto or token systems.
- Long-term reputation graphs.

Success check:
The prototype works if 10 users submit claims with real stakes, at least 5 claims are resolved, and users return to check outcomes. The key signal is not engagement alone, but willingness to put something behind a claim.
