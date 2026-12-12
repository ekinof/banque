# Tool-agnostic agent setup

Several agents and models work on this repository. What one of them writes must
work for the others.

## 1. No solution tied to one AI tool

Don't add to the project a file, a setting or a piece of code that only one AI
tool or one model understands.

- Before you write something for an agent, look for a generic form that other
  tools can read: Markdown, a shell script, a `composer` or `pnpm` script, a
  Makefile target, a standard config file.
- Write instructions as plain text that any model can follow. Don't rely on the
  syntax, the commands or the features of one tool.
- If a tool can only read its own format, keep the content in the generic file
  and point the tool to it (a symbolic link, an import, one line that says where
  to read). Don't copy the content: two copies drift apart.
- Tool-specific files and directories (`CLAUDE.md`, `.claude/`...) stay local.
  They are ignored by git.

## 2. Where to store information for agents

- `AGENTS.md` files hold the project knowledge: architecture, commands,
  conventions, constraints. Use the root `AGENTS.md` for what applies to the
  whole repository, `api/AGENTS.md` and `front/AGENTS.md` for one app.
- `.agents/` holds the shared agent configuration: rules (`.agents/rules/`),
  and later skills, prompts or commands, each in its own subdirectory.
- When you learn something that the next agent needs, such as a convention the
  team decided or a trap in the setup, write it in the right file in the same
  change. Don't keep it in the memory of one tool.
- Keep one source for each piece of information. Link to it instead of
  repeating it.
