# Git rules

## Branches

- `main` is stable. It changes only through a pull request.
- `dev` is the work branch. Pull requests go from `dev` (or from a branch made
  from `dev`) to `main`.
- A branch made from `dev` is named `<type>/<short-description>`, with a type
  from the list below: `feat/account-list`, `fix/login-redirect`.
- The CI runs on pull requests and on `main`. A push to another branch doesn't
  run it.

## Commit messages

Commit messages follow [Conventional Commits](https://www.conventionalcommits.org/),
with the rules of
[`@commitlint/config-conventional`](https://github.com/conventional-changelog/commitlint/tree/master/%40commitlint/config-conventional).

```
<type>(<scope>): <subject>

<body>

<footer>
```

Example:

```
fix(api): reject transfers with a negative amount

The amount was validated on the front only.

Refs: #42
```

### Types

| Type       | Use it for                                                                       |
|------------|----------------------------------------------------------------------------------|
| `feat`     | A new feature                                                                    |
| `fix`      | A bug fix                                                                        |
| `docs`     | Documentation only changes                                                       |
| `style`    | Changes that don't affect the meaning of the code (white space, formatting...)   |
| `refactor` | A code change that neither fixes a bug nor adds a feature                        |
| `perf`     | A code change that improves performance                                          |
| `test`     | Adding missing tests or correcting existing tests                                |
| `build`    | Changes to the build system or to external dependencies (Docker, Composer, pnpm) |
| `ci`       | Changes to the CI configuration files and scripts (`.github/`)                   |
| `chore`    | Other changes that don't modify source or test files                             |
| `revert`   | Reverts a previous commit                                                        |

No other type is allowed.

### Scopes

The scope says which part of the repository changes:

| Scope    | Part                                                  |
|----------|-------------------------------------------------------|
| `api`    | `api/`: the Symfony application                       |
| `front`  | `front/`: the Vue application                         |
| `docker` | Dockerfiles, Compose files, Caddyfile                 |
| `ci`     | `.github/`                                            |
| `deps`   | Dependency updates (Dependabot uses `chore(deps)`)    |
| `core`   | The whole repository, or files at its root            |

The scope is optional when no scope fits, but prefer one.

### Header

The header is the first line: `<type>(<scope>): <subject>`.

- The type is in lower case and is never empty.
- The subject is never empty. It is in the imperative mood ("add", not "added"
  or "adds") and in English.
- The subject doesn't start with a capital letter: no sentence case, start
  case, Pascal case or upper case. Proper nouns and code names keep their case
  later in the subject.
- The subject doesn't end with a full stop.
- The header has 100 characters at most, with no leading or trailing white
  space.

### Body and footer

- The body is optional. It explains why the change was made, when the reason
  isn't obvious. Don't repeat what the diff shows.
- A blank line separates the header from the body, and the body from the
  footer.
- Lines of the body and of the footer have 100 characters at most.
- The footer holds references (`Refs: #42`, `Closes: #42`) and breaking changes.

### Breaking changes

- Mark a breaking change with `!` after the type or the scope:
  `feat(api)!: remove the v1 endpoints`.
- Explain it in a `BREAKING CHANGE: <description>` footer.
- Never start the header with `BREAKING CHANGE:`.

### Reverts

A revert commit is `revert: <header of the reverted commit>`, and its body
says `This reverts commit <hash>.` with the reason.

## Content of a commit

- One commit is one logical change. Don't mix a refactoring with a feature, or
  a formatting change with a fix.
- Each commit leaves the project in a working state: it builds and the checks
  pass.
- Don't add `Co-Authored-By` or any other attribution trailer.
- Don't commit secrets, `.env.local` files, IDE files, tool-specific agent files
  (`CLAUDE.md`, `.claude/`) or generated files that are ignored.

## History

- Don't rewrite the history of `main`.
- Don't force-push a branch that someone else uses without asking first.
