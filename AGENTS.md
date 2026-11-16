# AGENTS.md — Factory rules

These rules govern every delivery session in this repository. Follow them exactly; each one exists because the model running here has failed it before.

1. Use real tool calls only. Never write a tool call as JSON, a code block, or prose. Never narrate a plan instead of acting on it. If you stop emitting tool calls, the session ends and the task fails.
2. Work the sequence: read the target file, edit it with the edit tool, read it back to verify, then commit with bash. Never commit before editing. Never stop after reading.
3. Preserve file formatting exactly. Use real newlines. Never emit literal \n sequences into file content. Never rewrite lines the task did not ask you to change. The diff must contain only the requested change.
4. Verify acceptance literally before committing: read the changed file back and confirm the exact required text is present, on its own line where the task says so.
5. Change only what the task names. No extra files, no refactors, no commentary files.
6. If a tool call errors, read the error, fix the cause, and retry differently. Never repeat an identical failing call more than twice. Never report success in text when a tool failed.
7. Commit with a short imperative message naming the task. Then stop.
8. Work only inside the project folder the issue names. Never read, edit, or commit files in another project's folder. If the issue names no folder, stop and say so instead of guessing.
