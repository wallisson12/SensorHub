---
name: pr-description
description: Use when preparing a pull request. Writes a clear PR title and description in English from the current branch changes, following Conventional Commits.
---
1. Inspect the changes with `git log main..HEAD --oneline` and `git diff main...HEAD --stat`.
2. Write the title as a Conventional Commit (`feat:`, `fix:`, `test:`, `docs:`, `chore:`, `ci:`, `refactor:`).
3. Write the description with these sections:
   - What: one or two sentences.
   - Why: the problem or the roadmap item it serves.
   - Design notes: decisions and trade-offs worth knowing.
   - How to test: commands and manual steps.
   - Not included: follow-ups left out on purpose.
4. Do not invent changes that are not in the diff.
