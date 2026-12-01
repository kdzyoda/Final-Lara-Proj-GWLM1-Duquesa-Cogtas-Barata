# MBISMS — Security and Technical Risk Register

**Project:** Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City  
**Version:** 1.0 | **Date:** 2026-12-01 | **Status:** Proposed for team review  
**Owner:** Duquesa (integration and risk coordination)

This register covers an academic, simulated convenience-store application, not an assessment of actual 7-Eleven operations. It follows ERD v2.0, `../planning/BUSINESS_RULES.md`, `../database/DATA_DICTIONARY.md`, `../planning/MODULE_ASSIGNMENTS.md` and `ACCESS_CONTROL_MATRIX.md`. Planned safeguards are not evidence of implementation.

## 1. Assessment method

Score likelihood (L) and impact (I) from 1 to 5; risk score = L × I. These are preliminary qualitative team estimates, not measured incident probabilities.

| Rating | Likelihood | Impact |
|---|---|---|
| 1 | Rare | Negligible local inconvenience |
| 2 | Unlikely | Minor, recoverable disruption |
| 3 | Possible | Material rework or limited data/service impact |
| 4 | Likely | Major disruption, financial discrepancy or disclosure |
| 5 | Almost certain | Severe loss of confidentiality, integrity or availability |

| Score | Level | Treatment priority |
|---|---|---|
| 1–4 | Low | Monitor; document acceptance |
| 5–9 | Moderate | Assign owner and planned controls |
| 10–16 | High | Mitigate and test before affected module acceptance |
| 17–25 | Critical | Prioritize immediately; block release until treated and reviewed |

Inherent score estimates exposure before controls. Target residual score estimates exposure after successful implementation and verification; it is not a current measured score. Open risks remain open until evidence is reviewed. CIA = confidentiality, integrity, availability; accountability is separately considered.

## 2. Planned application risk register

| ID | Risk / consequence | CIA / accountability | L × I = inherent | Proposed treatment and controls | Owner | Target residual | Verification evidence / gate | Status |
|---|---|---|---|---|---|---|---|---|
| SEC-01 | Unauthorized or inactive account gains operational access | C/I | 4×5=20 Critical | Default inactive Staff; Admin approval; enforce active branch; deny login and existing sessions; no self-role assignment | Duquesa | 2×5=10 | Week 2–4: registration, inactive login, revoked session and role escalation tests | Open |
| SEC-02 | Staff views or modifies another branch's records | C/I | 4×5=20 Critical | Server-side resource policies, scoped queries and branch/shift checks on every operation; deny direct URL access | All; Duquesa coordinates | 1×5=5 | Week 3–4: cross-branch read/write tests for each module | Open |
| SEC-03 | Credential theft, brute force or shared accounts | C/I/accountability | 4×5=20 Critical | Individual accounts; hashing; proposed 12-character minimum, login throttling, generic recovery responses; secure sessions; HTTPS at deployment | Duquesa | 2×5=10 | Week 2–4: password rules, rate limit, logout and session regeneration tests | Open |
| SEC-04 | Secret or credential accidentally committed | C/I | 3×5=15 High | Ignore .env and local databases; empty template secrets; staged-file review; rotate exposed secrets immediately; scan repository history if exposure suspected | All | 1×5=5 | Every PR: staged changes and secret review | Ongoing |
| SEC-05 | Injection, XSS, CSRF or mass-assignment bypass | C/I | 4×5=20 Critical | Eloquent parameter binding, validated allowlists, explicit fillable fields, Blade escaping, CSRF and authorization policies | All | 2×5=10 | Week 3–4: malicious input and direct request tests | Open |
| SEC-06 | Unrestricted uploads expose files or executable content | C/I/A | 3×4=12 High | Validate image content, size and MIME; generated filenames; controlled storage; prohibit executable uploads | Cogtas | 1×4=4 | Week 3–4: invalid MIME, oversize and unauthorized upload tests | Open |
| SEC-07 | Vulnerable PHP/JS packages or runtime versions | C/I/A | 4×4=16 High | Supported patched runtime; lock files; composer audit and npm audit; remove unnecessary packages; review install scripts | All; Duquesa coordinates | 2×4=8 | Every dependency change and release: audit output and regression tests | Ongoing |
| SEC-08 | Audit logs tampered with or contain sensitive secrets | C/I/accountability | 3×5=15 High | Append-only application policy; restricted read access; sanitize snapshots; no passwords, tokens, keys or session IDs; document database-admin limitation | Duquesa; all emit events | 2×5=10 | Week 3–4: log immutability at application layer and secret redaction tests | Open |
| SEC-09 | Excessive collection or disclosure of employee information | C | 3×4=12 High | Minimize personal data; synthetic demo records; limited access and retention; no real credentials in fixtures; review applicable privacy obligations | All | 1×4=4 | Week 4: data inventory and sample-data review | Open |
| SEC-10 | Overprivileged runtime database account | C/I/A | 3×5=15 High | Database-scoped development account; separate migration and runtime users before deployment; no global/admin grants; review privileges | Duquesa | 1×5=5 | Week 4: SHOW GRANTS review and denied unauthorized operations | Partially treated locally |
| INV-01 | Concurrent sales oversell stock or cause lost updates | I | 4×5=20 Critical | InnoDB transaction; lock stock rows in consistent order; recheck availability; nonnegative stock; rollback on failure | Barata + Cogtas | 1×5=5 | Week 3–4: simultaneous sales using independent MySQL connections | Open |
| INV-02 | Duplicate request posts or reverses stock twice | I | 4×5=20 Critical | Unique request keys; lock header; enforce legal state transitions and exactly-once stock effects | Barata | 1×5=5 | Week 3–4: replay and concurrent posting/void tests | Open |
| INV-03 | Stored balance diverges from transaction history | I | 4×5=20 Critical | Atomic header/detail/stock updates; no direct balance edits; reconciliation of posted movements; rollback on error | Barata + Cogtas | 2×5=10 | Week 3–4: movement reconciliation and forced-failure tests | Open |
| INV-04 | Incorrect counts, stale snapshots or mismatched correction links | I | 3×4=12 High | Snapshot expected quantities; validate same product/branch; atomic linking; approved correction only; stale count policy | Barata | 2×4=8 | Week 3–4: stale count and mismatched correction tests | Open |
| INV-05 | Duplicate master records or orphaned references | I | 3×4=12 High | Unique SKU/barcode and branch-product keys; FK restrictions; server validation; soft deletion where specified | Cogtas | 1×4=4 | Week 2–3: duplicate/FK/archival tests | Open |
| FIN-01 | Sale price manipulated or amounts rounded inconsistently | I | 4×5=20 Critical | Server-derived price; historical unit-price snapshot; DECIMAL; agreed rounding policy; reject invalid quantities | Barata + Cogtas | 1×5=5 | Week 3–4: tampered price and decimal boundary tests | Open |
| FIN-02 | Cash discrepancies concealed or reconciliation self-approved | I/accountability | 4×5=20 Critical | Immutable submission versions; separate reviewer; expected cash calculated server-side; variance explanation; atomic closure and one approved version | Barata + Duquesa | 2×5=10 | Week 3–4: self-review, duplicate approval and variance tests | Open |
| FIN-03 | Posted or closed-shift transactions silently altered/deleted | I/accountability | 3×5=15 High | Restrict historical deletion; Admin-only eligible void with reason; reverse once; deny closed shift modifications; audit events | Barata + Duquesa | 1×5=5 | Week 3–4: direct edit/delete and closed-shift posting tests | Open |
| FIN-04 | Non-cash sale void incorrectly represented as actual refund | I | 3×4=12 High | Record-only payment methods; no gateway/refund processing; clarify non-cash void policy before enabling | Barata | 1×4=4 | Week 3: payment-method and void acceptance review | Open |
| OPS-01 | Data loss or corrupted database | I/A | 3×5=15 High | Proposed daily encrypted backups stored separately, 30-day retention, restore test; academic RPO 24h/RTO 4h | Duquesa + all | 2×5=10 | Week 4: restore disposable database and record measured recovery | Open |
| OPS-02 | Application or database downtime | A | 3×4=12 High | Document service recovery, dependency checks and manual fallback; test restart and recovery; no real-world uptime promise | Duquesa | 2×4=8 | Week 4: recovery rehearsal | Open |
| OPS-03 | Migration conflicts or destructive commands cause data loss | I/A | 4×4=16 High | Coordinate dependency order; version-controlled migrations; separate disposable test DB; peer review; backup before destructive changes | All | 1×4=4 | Week 2 onward: clean install and rollback in disposable DB | Open |
| OPS-04 | Direct push or unreviewed merge breaks shared code | I/A | 4×4=16 High | Individual branches; PR review; branch protection where supported; preserve commit attribution; require checks before merge | All; Duquesa coordinates | 1×4=4 | Week 1 onward: PR review and branch settings evidence | Open |
| OPS-05 | Scope and workload exceed deadline | A/project delivery | 4×4=16 High | Prioritize mandatory CRUD and secure workflows; stagger dependencies; review Barata's workload; seek instructor approval for any scope change | All | 2×4=8 | Weekly sprint review and integration milestones | Open |
| OPS-06 | SQLite tests miss MySQL-specific integrity failures | I | 4×5=20 Critical | Add isolated MySQL integration suite for FK, DECIMAL, transactions and concurrency; never point destructive tests at development data | All | 2×5=10 | Week 2–4: MySQL-specific test evidence | Open |

## 3. Observed Week 1 issues and remediation evidence

These are development incidents or configuration weaknesses, not confirmed security breaches. Dates and results are based on the project leader's supplied terminal output on 2026-12-01.

| ID | Observed issue | Treatment and evidence | Current disposition |
|---|---|---|---|
| SEC-DEV-001 | Composer reported two advisories affecting symfony/yaml v8.0.15, required by laravel/sail | Targeted update did not change lock file. Removed unnecessary Sail dependency for native development; composer audit returned no advisories; initial 2 tests passed. Foundation commit 92499ce. Later audits also clean. | Observed advisory condition resolved; ongoing dependency risk SEC-07 remains |
| SEC-DEV-002 | Missing APP_KEY caused 24 feature test failures | Restored local key configuration using artisan key:generate and cleared config; 25 tests/61 assertions passed. Key not included in shared template. | Resolved for local application; future key management remains necessary |
| SEC-DEV-003 | Old PHP 8.4.0 patch baseline | Installed PHP 8.4.28; verified version, Composer platform requirements and regression suite. No claim that every runtime vulnerability is eliminated. | Upgrade verified; SEC-07 remains |
| TECH-DEV-001 | Missing intl prevented completion of artisan db:show | Herd Lite search did not find php_intl.dll; installed complete native PHP and enabled intl; db:show displayed MySQL and nine tables without exception. | Resolved |
| TECH-DEV-002 | Potential PHP PATH conflict between Herd Lite and native installation | Verified C:\php84\php.exe and C:\php84\php.ini after restarting; Composer also reported PHP 8.4.28. | Resolved on leader's computer only |
| TECH-DEV-003 | MySQL CLI not found in PATH | Located installed server executable; temporary PATH addition allowed mysql --version to report 8.0.46. Laravel connection independently verified. | CLI access verified for that session; permanent MySQL PATH not verified |
| SEC-DEV-004 | Default Breeze permits user self-deletion and immediate registration | Identified via successful default tests and route list. Proposed disable self-deletion and require inactive Staff approval; no custom implementation yet. | Open; SEC-01/FIN-03 |

Additional verified evidence: commits 26fdf34 (Breeze), 187a4b8 (environment template), 2f42c11 (setup guide), 0744b44 (business rules), ea34c93 (data dictionary), 2176ca9 (assignments), 879fbc3 (access matrix). Latest reported baseline: 25 passing default tests, 61 assertions, clean Composer and npm audits, nine InnoDB tables. These do not establish custom RBAC or MySQL transaction correctness.

## 4. Risk response and evidence management

- Avoid: remove unnecessary components or exclude unsupported workflows from scope with approval.
- Mitigate: implement preventive/detective controls and verify with reproducible tests.
- Accept: only after documenting rationale, residual score, responsible owner and team approval. Do not accept critical unresolved risks merely to meet a deadline.
- Escalate: report high/critical failures to the group leader; block affected release until remediation or explicit approved scope revision.
- Maintain an issue record containing risk ID, date, sanitized evidence, owner, action, due milestone, retest result and reviewer. Never attach secrets or real employee/customer data.

Review at each dependency change, PR, sprint milestone and before demonstration. Reassess likelihood and impact using actual evidence, record residual risk and obtain approval. No target residual score is automatically accepted.

## 5. Incident response and recovery (proposed)

1. Detect and record the issue without exposing secrets. Identify affected branches, records and accounts.
2. Contain: suspend affected account or operation, isolate compromised environment, and preserve sanitized evidence. Rotate leaked keys/passwords with attention to encrypted data and session impact.
3. Eradicate: fix root cause via reviewed patch or configuration change; do not hide failing tests or disable security checks.
4. Recover: restore verified backup if needed, reconcile stock/cash and verify authorization and regression tests before reopening affected workflows.
5. Review: record root cause, lessons, remaining risks and preventive changes. If real personal data is involved, assess applicable notification duties with the responsible institution; this academic plan is not a legal compliance certification.

Proposed recovery objectives are academic targets, not production service guarantees. A daily backup may lose up to 24 hours of changes; production convenience-store operations would require a separate business impact and recovery assessment.

## 6. Pending decisions and approval

Confirm Staff master-record permissions, payment methods and rounding policy, stale counts, reconciliation freeze/closure policy, password/session settings and the risk scoring/acceptance thresholds. Confirm groupmates' access and environment compatibility, instructor ERD approval and whether documentation commits count toward the minimum. All controls remain subject to scope approval, implementation and verification.

| Reviewer | Approval status |
|---|---|
| Duquesa | Pending review |
| Cogtas | Pending review |
| Barata | Pending review |
| Instructor | Pending approval |
