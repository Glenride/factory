# PRD — #15 Proactive background AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for life after the chat box. Typing prompts already feels old. The best AI products won't look like chatbots at all, they'll just sit in the background and proactively handle things."

Problem: Chat boxes make users do the work: they must notice a need, type a prompt, provide context, and wait. AI should become ambient, proactive, and action-oriented.

User: A busy knowledge worker with calendar, email, documents, tasks, and recurring workflows.

Core loop:
1. Observe context: calendar, inbox, recent files, task status, deadlines, and user preferences.
2. Infer next action: identify what matters now, such as prepare a meeting, summarize a thread, draft a reply, or flag a risk.
3. Act with low friction: present a clear suggested action with Accept, Edit, or Ignore.

What to build first:
A single HTML page called “Ambient Assistant.”
It shows:
- Today’s context: meetings, unread emails, open tasks, deadlines.
- Three proactive suggestions: “Prepare meeting brief,” “Draft reply to Sarah,” “Flag overdue invoice.”
- Each suggestion has Accept, Edit, Ignore.
- After Accept, the page shows a status: “Draft ready,” “Reminder scheduled,” or “Waiting for approval.”
- No chat box. No prompt field. No conversation UI.

What NOT to build:
- Chat interface.
- Prompt input.
- Real integrations.
- Autonomous irreversible actions.
- Complex auth.
- Multi-agent orchestration.
- Long reasoning traces.
- Settings or dashboards beyond the core loop.

Success check:
A user can open the page, see three context-aware suggestions, accept one, and see a completed or queued action without typing anything.
