# Factory

One repo for new projects built by Orbi. Every new project gets its own folder under `projects/`. Orbi only works in this repo. Existing repos are never touched.

## Layout

- `projects/<project>/` — one folder per project. A project starts the day its first issue names its folder.
- `AGENTS.md` — the rules every Orbi run follows here.

## How to order work

File a GitHub Issue in this repo and label it `ai-ready`:

1. First line: the deliverable.
2. Name the project folder.
3. Steps, in order.
4. Exact acceptance: file, line, behavior.
5. What not to touch.

Vague tickets are sent back for detail before any work starts. Nothing merges until a human adds the `ai-human-review` label to the issue.

Or send the same order to Orbi on Bot HQ, starting the message with `factory:`.
