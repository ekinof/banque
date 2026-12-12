# Security policy

## Reporting a vulnerability

Don't report a security issue in a public issue, a pull request or a discussion.

Report it privately with GitHub: open the **Security** tab of the repository, then
**Report a vulnerability**. Give:

- the affected part (`api/`, `front/`, Docker setup) and the commit or version;
- the steps to reproduce, or a proof of concept;
- the impact you expect.

You get an answer within 7 days. Please don't disclose the issue before a fix is released.

## Supported versions

Only the latest commit of `main` gets security fixes.

## Scope

This project is a demonstration banking application. It holds no real customer data. The
default credentials and secrets in `compose.yaml`, `api/.env` and `api/.env.dev` are for local
development only and are not vulnerabilities.
