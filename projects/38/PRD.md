# PRD — #38 Betting and day-trading hangover recovery

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for the sports betting and day trading hangover (a whole generation of young people are addicted to gambling on their phones and blowing up their bank accounts)"

PRD #38: Sports Betting and Day Trading Hangover

Problem
Young people repeatedly gamble on sports or day trade on their phones, lose money, feel shame, then chase losses again. The core problem is not lack of information; it is the emotional hangover after a loss that triggers impulsive decisions.

User
18-30 phone betters and day traders who have recently lost money. They are anxious, impulsive, embarrassed, and looking for a quick reset, not therapy or financial planning.

Core loop in 3 steps
1. After a loss, the user logs the amount lost, platform, time, and emotional trigger.
2. The prototype calculates the “hangover cost”: loss, fees, time spent, missed opportunities, and likely next-loss risk.
3. The user chooses one boundary action: pause betting/trading for 24 hours, set a deposit limit, cash out, or take a break.

What to build first
A single HTML page with:
- Loss amount input
- Platform selector: sports betting, crypto, stocks, options
- Time of loss
- Emotion selector: anger, regret, FOMO, revenge trade
- Output: total hangover cost
- Suggested cooldown action
- Copyable commitment text
- Local storage only

What NOT to build
- Real betting or trading integrations
- Odds, signals, or financial advice
- Gamification, streaks, leaderboards
- AI coaching
- Accounts, payments, KYC
- Addiction diagnosis
- Social sharing
- Mobile app
- Backend analytics

Success check
The prototype succeeds if a user can log a loss, see a clear hangover cost, choose a cooldown action, and commit to a 24-hour pause. The goal is not to stop gambling permanently, but to interrupt the next impulsive decision.
