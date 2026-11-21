# PRD — #31 Infinite creative testing

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for infinite creative testing. Some brands are lighting money on fire on Meta because their ads die in 10 days. Build an automated pipeline that pumps out 100 fresh UGC and static ad variations a week based on what's actually converting in their ad account."

PRD outline: Prototype #31 — Infinite Creative Testing

Problem: Meta ads fatigue quickly. Many brands waste spend because creatives stop converting after 7–10 days. They need a continuous supply of fresh UGC and static ad variations based on what is already converting in their ad account.

User: DTC/e-commerce brand owners, media buyers, and creative teams running Meta ads who need more testable creatives without hiring a full creative agency.

Core loop in 3 steps:
1. Pull performance data from the ad account: identify top converting ads, winning hooks, angles, formats, and audience segments.
2. Generate 100 fresh variations: remix winning ads into new UGC-style and static creatives using different hooks, offers, visuals, copy, and CTAs.
3. Publish and test: export creatives into a test-ready batch, launch them in Meta, then feed performance back into the next generation cycle.

What to build first: a single HTML page that acts as the creative testing dashboard. It should allow the user to upload or paste top-performing ad data, select a product, choose creative formats, and generate 100 ad variations. The page should show a preview grid of creatives, allow filtering by hook, angle, format, and CTA, and export creatives as CSV, JSON, or image/copy bundles ready for Meta upload.

What NOT to build: full Meta API integration, automated ad launching, AI video generation, billing, multi-user accounts, attribution dashboards, advanced ML models, campaign management, or a full creative production system. Do not build a polished SaaS platform yet.

Success check: a user can upload 5 top-performing ads and receive 100 distinct creative variations within 24 hours. At least 20 variations should be immediately usable for Meta testing. The prototype should demonstrate that the system can produce fresh creatives based on proven ad performance, not random ideas.
