# Security Policy

## Supported Versions
We ship fixes for actively maintained versions.

| Version  | Status     |
|---------:|------------|
| 1.1.x    | ✅ Supported |
| 1.0.x    | ⚠️ Best-effort (upgrade recommended) |

## Reporting a Vulnerability
Please **do not** open public issues for security problems.

Email: **info@ghostfrog.co.uk**  
Subject: `Vuln Report: GhostFrog_OpenGraph`

Include:
- A clear description and **impact** (e.g., read/write, privilege required).
- **Steps to reproduce** or proof-of-concept.
- Environment: Magento **version**, PHP **version**, module **version**.
- Relevant logs / screenshots (sanitize secrets).

If you prefer encryption, request our PGP key in your first email.

## Scope
Issues in this repository (GhostFrog Open Graph module) only.  
Out of scope: Magento core bugs, server config, third-party extensions, CSP settings unrelated to this module.

## Our Process & Timelines
- **Acknowledge**: within **1 business day**.
- **Triage**: within **3 business days** (severity & repro).
- **Fix**: aim for **14 days** for High/Critical; otherwise next scheduled release.
- **Disclosure**: we coordinate a responsible disclosure after a fixed version is available. Credit given if desired.

## Getting the Fix
When a fix is released:
- Update via Composer to the patched version (e.g., `^1.1`).
- See the release notes and `CHANGELOG.md` for details.

Thanks for helping keep GhostFrog users safe. 🐸
