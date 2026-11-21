# PRD — #17 Warm, not creepy AI

Reasoned by Naomi (Strata, qwen3.8-flash-next-q2_0) live Nov 21, 2026.
Source thesis: "build for helpful without being creepy. AI is getting very personal very fast. Whoever figures out how to make it feel warm instead of weird owns consumer tech."

Problem: AI assistants increasingly personalize interactions, but users feel watched, judged, or manipulated when systems infer too much too fast. The goal is helpful warmth without creepy surveillance.

User: Everyday consumers using an AI assistant for tasks like planning, reminders, recommendations, or emotional support. They want useful help, but not unsolicited personalization, hidden profiling, or intrusive tone.

Core loop in 3 steps:
1. The user gives a task or context.
2. The assistant asks only for the minimum personal detail needed to help.
3. The assistant explains why it used that detail and lets the user adjust, reject, or forget it.

What to build first: a single HTML page prototype with a simple chat interface. It should show three modes: “Ask me,” “Why did you use this?” and “Forget this.” The assistant can respond to a task, display a short personalization note, and offer a clear control to remove or change the detail.

What NOT to build: no hidden user profiles, no long-term memory by default, no emotion detection, no background data collection, no social graph, no voice analysis, no predictive personalization, no dark patterns, no “we know you better than you know yourself” messaging.

Success check: users feel the assistant is helpful, transparent, and respectful. A good test is whether users can see exactly what personal detail was used, understand why it helped, and easily remove it without feeling punished or confused.
