# PRD — #20 Learning that keeps up

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Revised Nov 21, 2026 from review: [naomi-prd-review-2026-11-21.md](reviews/naomi-prd-review-2026-11-21.md).

Source thesis: "build for learning that actually keeps up (a four year degree is way too slow for how fast things move now)"

Problem: Four-year degrees are too slow for fast-changing skills. People need short, practical learning cycles that adapt to current tools, jobs, and real-world demands.

User: Maya, a 34-year-old career switcher moving from operations to data analytics, with 5 hours per week available, needing a job-relevant artifact in 2 weeks, and willing to pay $49 for a sprint plus review.

Core loop in 3 steps:
1. Learner states a goal, current level, and available time.
2. The page applies the Sprint Generation Rule below to select a hardcoded 2-week sprint from the sample dataset. If no exact match exists, the page uses the fallback row.
3. Learner completes an artifact, marks the self-check, and sees the next action from the Next Action Rule.

Sprint Generation Rule (hardcoded sample dataset):

Keyword map:
- analytics, data, python, SQL, dashboard → Data Analytics
- web, html, css, website, landing page → Web Development
- excel, spreadsheet, pivot, formulas → Spreadsheet Automation
- sales, copy, email, landing page → Sales Copywriting
- project, plan, manager, roadmap → Project Management
- prompt, writing, AI writing → Prompt Writing

Sprint table:

| Goal category | Level | Time available | 2-week task list | 3 resource links | Checkpoint |
|---|---:|---:|---|---|---|
| Data Analytics | Beginner | 5 hrs/week | 1. Install Python and Jupyter. 2. Load a sample CSV. 3. Clean one column. 4. Make one chart. 5. Write a 1-page insight. 6. Present the insight to a manager. | https://www.python.org, https://www.kaggle.com/datasets, https://support.google.com/docs/answer/185368 | Submit one 1-page insight by end of week 2. |
| Web Development | Beginner | 5 hrs/week | 1. Create an HTML file. 2. Add CSS styling. 3. Add one image. 4. Add one form. 5. Publish the page as a static file. 6. Write a 1-page project summary. | https://developer.mozilla.org/en-US/docs/Web/HTML, https://developer.mozilla.org/en-US/docs/Web/CSS, https://pages.github.com | Publish one static HTML page by end of week 2. |
| Spreadsheet Automation | Beginner | 5 hrs/week | 1. Import a sample CSV into Google Sheets. 2. Create one pivot table. 3. Add one formula. 4. Create one dashboard. 5. Write a 1-page summary. 6. Share the summary with a manager. | https://support.google.com/docs/answer/185368, https://support.google.com/docs/answer/185368, https://support.google.com/docs/answer/185368 | Submit one pivot-table dashboard by end of week 2. |
| Sales Copywriting | Beginner | 5 hrs/week | 1. Write one landing-page headline. 2. Write one product description. 3. Write one email draft. 4. Test two headlines. 5. Write a 1-page offer summary. 6. Send the offer summary to a manager. | https://www.copywriting.com, https://www.hubspot.com, https://www.mailchimp.com | Submit one landing-page copy draft by end of week 2. |
| Project Management | Intermediate | 5 hrs/week | 1. Define one project goal. 2. Create a 2-week task list. 3. Identify three risks. 4. Create a weekly review checklist. 5. Write a 1-page status report. 6. Present the status report to a manager. | https://www.atlassian.com, https://www.notion.com, https://www.trello.com | Submit one 1-page status report by end of week 2. |
| Prompt Writing | Beginner | 5 hrs/week | 1. Write one prompt for a job task. 2. Write one prompt for a manager update. 3. Write one prompt for a customer email. 4. Compare two outputs. 5. Write a 1-page prompt guide. 6. Share the guide with a manager. | https://www.openai.com, https://www.promptingguide.ai, https://www.huggingface.co | Submit one 1-page prompt guide by end of week 2. |

Fallback rule: If the goal does not match the keyword map, use the Data Analytics Beginner row.

Next Action Rule:
- If the checkpoint is marked complete and the artifact is marked complete, show: “Book the next sprint: choose the next goal from the Sprint Generation Rule table.”
- If the checkpoint is not complete, show: “Finish the checkpoint: submit the artifact.”
- If the artifact is complete but the checkpoint is not, show: “Add the checkpoint evidence: attach the artifact file or paste the artifact text.”

Progress bar rule:
- Progress = completed checklist items / total checklist items × 100.
- The page stores checklist completion in browser localStorage on one device.

Reflection box rule:
- The reflection text is saved in browser localStorage on one device.
- The page does not send reflection text to a server, a tutor, or another user.

What to build first: a single static HTML page with:
- Goal input
- Current skill level selector
- Time available selector
- Hardcoded sprint plan selected by the Sprint Generation Rule
- Task checklist
- Resource links
- Progress bar
- Reflection box
- Self-check box
- “Next action” prompt
- localStorage persistence for checklist and reflection on one browser

What NOT to build:
- User accounts
- Full LMS
- Grading system
- Certificates
- AI tutor
- Mobile app
- Payments in the static page
- Large content library
- Analytics dashboard
- Social features
- Server/backend
- Live data
- Multi-user collaboration
- Database
- Chatbot
- Live feedback engine
- Peer benchmarks
- Preference learning

Monetization:
- Buyer: Maya, a 34-year-old career switcher moving from operations to data analytics, with 5 hours per week and a $49 budget for a 2-week sprint.
- Price: $49 per sprint (proposal, unverified) or $29/month for sprints plus a weekly review.
- What paying adds beyond the free page: a human review of the learner’s artifact and a next-sprint recommendation. The static prototype does not process payment or provide live feedback.
- First paid test: Maya pays $49 for one 2-week data-analytics sprint by Nov 28, 2026, completes one artifact, and books the next sprint.

Distribution: First channel: D'Vaughn's LinkedIn audience. First named customer/community: Maya, a 34-year-old career switcher from operations to data analytics, and her local career-switcher Discord group.

Success check: One switcher pays $49, completes one artifact, and books the next sprint. Secondary usage counts, such as visitors completing a sprint, are not the success check.
