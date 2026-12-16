# AI-assisted development

This project was built with AI coding assistants as a development tool. This page explains how, so the process is transparent and reproducible.

## Principles

- I direct the work: I define the scope, the architecture and the acceptance criteria.
- AI proposes; I review. Every change goes through a pull request and I read the diff.
- Automated checks are the safety net: Pint, Larastan and PHPUnit run locally and in CI. Nothing is merged with a red pipeline.
- I must be able to explain every line in the repository.

## Setup

- `AGENTS.md`: project rules for any AI coding tool (commands, architecture, conventions, security). Read by GitHub Copilot's coding agent and CLI, and by VS Code when enabled.
- `.github/copilot-instructions.md`: the essential rules repeated for Copilot features that do not read `AGENTS.md`.
- `.github/instructions/tests.instructions.md`: testing rules applied only to files under `tests/`.

## Workflow

1. Plan the task first and review the plan.
2. Write a failing test.
3. Implement the smallest change that makes it pass.
4. Run Pint, Larastan and the tests.
5. Review the diff myself, optionally with an AI review pass first.
6. Commit with Conventional Commits and open a pull request.

## What I delegate and what I do myself

- Delegated: boilerplate, test scaffolding, first drafts of documentation, refactoring suggestions.
- Mine: architecture decisions, data modeling, security decisions, reviewing and understanding all code, hardware and firmware.

## Lessons learned

To be filled in as the project evolves.
