# MBISMS — Security Test Plan

**Project:** Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City  
**Version:** 1.0 | **Date:** 2026-12-01 | **Status:** Proposed for team and instructor approval  
**Coordinator:** Duquesa; module owners: Duquesa, Cogtas and Barata.

## 1. Purpose and scope

Verify confidentiality, integrity, availability and accountability of the academic simulation, from authentication through inventory and shift reconciliation. This is not a penetration-test report, production security certification, or assessment of actual 7-Eleven operations. Test only authorized local or disposable environments.

References: [Business rules](../planning/BUSINESS_RULES.md), [Data dictionary](../database/DATA_DICTIONARY.md), [Module assignments](../planning/MODULE_ASSIGNMENTS.md), [Access control matrix](ACCESS_CONTROL_MATRIX.md), [Risk register](RISK_REGISTER.md), ERD v2.0. IDs in the risk column refer to the risk register, not similarly numbered business rules. All custom cases below are planned, not passed.

## 2. Verified Week 1 baseline

| Evidence | Reported result | Limitation |
|---|---|---|
| Laravel 12.74.0, Breeze 2.4.2 | Installed; initial server runs | Default scaffold only |
| PHP 8.4.28 native Windows, intl and PDO drivers | Loaded after restart; Composer platform checks passed | Leader's computer only |
| MySQL 8.0.46, mbisms_db, mbisms_app | Connected; 9 InnoDB tables; 3 migrations ran | Application schema not implemented |
| php artisan test | 25 passed, 61 assertions, 21.59 seconds on latest reported run | Default tests; database engine for tests not independently confirmed |
| composer audit / npm audit | No reported advisories / 0 vulnerabilities | Point-in-time dependency results only |
| Git inspection | .env, local SQLite file, vendor, node_modules, public/build excluded; lock files tracked | Not a full history secret scan |
| Shared environment template | APP_KEY and DB_PASSWORD blank; commit 187a4b8 | Local development configuration only |
| Known Breeze gaps | Default self-deletion and unrestricted registration still present | Must replace corresponding tests when custom policies are implemented |

## 3. Test environment and safety controls

- Use synthetic fixtures: active Admin A and B; active Staff A and B assigned to different active branches; second Staff in branch A; inactive Staff; unassigned Staff; disabled branch; products, supplier, shifts and movements with known quantities. Guest and Pending are access states, not roles. Never reuse real employee credentials or data.
- Keep fast PHPUnit feature/unit tests isolated in SQLite memory where suitable. Check phpunit.xml for forced DB_CONNECTION and DB_DATABASE settings. Confirm the actual connection from inside the test process; do not assume .env.testing overrides PHPUnit settings.
- Create a separate disposable MySQL database, e.g. mbisms_test, with its own localhost-only account and unique local password. Grant migration privileges only on that database. Do not grant this test account access to mbisms_db. Keep credentials in an ignored local .env.testing; verify ignore rules before creating it, and keep a separate generated testing APP_KEY. Do not commit secrets. Use a separate PHPUnit MySQL configuration without SQLite overrides, and add a test bootstrap guard that aborts unless the connection is mysql and database is exactly mbisms_test before any schema reset. Review this configuration before running.
- Never use migrate:fresh, RefreshDatabase, rollback or destructive SQL against development, shared, or production data. MySQL concurrency cases require independent connections/processes, committed fixtures, explicit synchronization and bounded timeouts; a single connection or outer test transaction cannot prove concurrent behavior.
- For every test, record initial fixture state, actor, branch, request, expected response, persisted state and sanitized evidence. For denials verify no mutation, no sensitive disclosure, and appropriate audit events where specified.
- Perform CSRF and cookie/session behavior checks in a real HTTP test environment as framework feature tests may bypass middleware such as CSRF by default. Test mail delivery only with an isolated test mail sink; reset tokens must not be logged in evidence.

## 4. Execution schedule and responsibilities

| Phase | Scope | Owner |
|---|---|---|
| Week 1 | Baseline evidence, dependency audits, secret exclusion, setup and PR review | All; Duquesa coordinates |
| Week 2 | Migration constraints, seeders, account states, authentication, test isolation | All; Duquesa leads auth, Cogtas master records, Barata transactions |
| Week 3 | CRUD policies, branch scoping, validation, postings, reversal, reconciliation | Module owners |
| Week 4 | MySQL concurrency, full regression, audit integrity, backup/restore and release review | All |
| Week 5 | Rehearse demonstration with synthetic data and verified controls | All |

## 5. Authentication and access control cases

All cases start Pending. AC IDs preserve the existing access matrix acceptance cases; additional ST IDs cover risks outside that matrix. D = Duquesa, C = Cogtas, B = Barata.

| ID | Risk | Procedure / expected result | Owner |
|---|---|---|---|
| AC-01 | SEC-01 | Guest requests protected pages and write endpoints directly; redirect/login or 401, no data or mutation | D/All |
| AC-02 | SEC-01/05 | Register with forged Admin role, activation and branch fields; reject or create inactive Staff only; no operational session | D |
| AC-03 | SEC-01 | Attempt login with pending/disabled/unassigned Staff; operational access denied; disable active account with existing session and verify next request denied | D |
| AC-04 | SEC-02 | Staff A requests branch B stock, sale and shift by ID using GET and write methods; 403/404, no data or change | All |
| AC-05 | SEC-01/02 | Staff calls Admin dashboard, account and audit endpoints directly; denied | D |
| AC-06 | SEC-01 | Staff sends DELETE for eligible master record or draft; denied and record unchanged | C/B |
| AC-07 | FIN-03 | Send DELETE profile as Staff and Admin; self-deletion route absent or denied; user retained | D |
| AC-08 | INV-03/FIN-01 | Submit direct stock quantity edit and forged sale price; deny direct change; reject price or use approved server price | C/B |
| AC-09 | FIN-03 | Staff sends approve, reject and void requests; deny, status and balance unchanged | B |
| AC-10 | FIN-02 | Admin tries reviewing own reconciliation or own adjustment proposal; deny; no posting or closure | B/D |
| AC-11 | FIN-03 | Admin edits posted record or attempts closing shift with pending items; deny; history preserved | B |
| AC-12 | INV-02 | Admin voids eligible posted movement twice; first reverses once, second rejected/no extra change | B |
| AC-13 | SEC-05 | Profile update submits role_id, branch_id, is_active; fields rejected/ignored and privileges unchanged | D |
| AC-14 | SEC-01/INV-03 | Attempt posting in disabled branch; deny and stock unchanged | B/D |
| AC-15 | SEC-08 | Inspect audit snapshots for synthetic passwords, hashes, tokens, keys and session IDs; none present | D/All |
| AC-16 | SEC-02 | Active Admin reads authorized records across branches; correct branch context and data | All |
| AC-17 | SEC-02 | Staff searches, paginates, filters, uses dropdowns and dashboard totals; only authorized branch/own-shift data; global catalog only as permitted | All |
| AC-18 | SEC-01 | Change role or branch while user has existing sessions; old sessions invalidated and access reauthorized | D |
| ST-01 | SEC-03 | Valid active account authenticates; wrong password denied; password stored as hash, not plaintext; session identifier changes on login and old session invalid after logout | D |
| ST-02 | SEC-03 | Test approved minimum password length (proposed 12), confirmation and reset; weak input rejected; valid password accepted | D |
| ST-03 | SEC-03 | Exceed approved login threshold (proposed 5 attempts/minute); throttle additional attempts; verify expiry/recovery; generic invalid-login message | D |
| ST-04 | SEC-03 | Simulate approved idle timeout (proposed 30 minutes); expired session cannot perform protected action | D |
| ST-05 | SEC-03 | Reset with invalid/expired/reused token; rejected; valid token works once; recovery response does not disclose account existence | D |
| ST-06 | SEC-01 | Seed controlled initial Admin; attempt public self-promotion; exactly two role definitions, no unauthorized Admin creation | D |
| ST-07 | SEC-01 | Approve inactive Staff with active branch through Admin action; login becomes available; audit records actual approver | D |

## 6. Input, database and master-record integrity

| ID | Risk | Procedure / expected result | Owner |
|---|---|---|---|
| ST-08 | SEC-05 | Send harmless SQL-like strings through search and form inputs; treated as data or rejected, no unintended rows/errors; use Eloquent binding | All |
| ST-09 | SEC-05 | Save/render harmless HTML/script marker in permitted text fields; escaped or rejected, no execution in browser | All |
| ST-10 | SEC-05 | Submit state-changing HTTP request with absent/invalid CSRF token; rejected, no write; valid request succeeds | All |
| ST-11 | SEC-06 | Upload valid small image, oversized file, incorrect MIME/content and disallowed extension; only authorized valid image accepted; generated filename, no executable content | C |
| ST-12 | INV-05 | Duplicate role/branch code, SKU, non-null barcode, category/unit/supplier identifiers and branch-product pair; relevant unique constraints reject duplicates; optional null barcode remains valid | D/C |
| ST-13 | INV-05 | Insert missing FK and delete referenced parent in disposable MySQL DB; constraints reject orphaning; authorized archival preserves history | All |
| ST-14 | INV-03/FIN-01 | Submit negative balances, zero/negative movement quantities, invalid statuses, excessive precision and out-of-range money/quantity; reject without silent rounding/overflow outside approved policy | C/B |
| ST-15 | INV-05 | Initialize branch stock at zero; test unauthorized reorder changes and inactive supplier/product selection; reject invalid operations; historical references remain readable to authorized user | C/B |
| ST-16 | OPS-03/06 | Clean migration in disposable MySQL; confirm 19 application entities plus 8 infrastructure tables under current design, keys, InnoDB and utf8mb4; rollback/reapply approved sequence only in disposable DB | All |

## 7. Transaction and concurrency integrity

Use separate synthetic fixtures for each case. Example base: branch A product P quantity 10.000; branch B quantity 20.000; price PHP 15.25. All monetary expectations use decimal-safe calculations and the approved rounding policy. Reset fixtures only in the disposable database.

| ID | Risk | Procedure / expected result | Owner |
|---|---|---|---|
| ST-17 | INV-03 | Post receiving of 5.000 units into branch A; quantity becomes 15.000; branch B remains 20.000; historical cost retained | B/C |
| ST-18 | INV-03/FIN-01 | Post sale of 2.000 units at server price PHP 15.25; quantity becomes 8.000; total PHP 30.50; later catalog price change does not alter historical sale | B/C |
| ST-19 | INV-01 | Attempt sale of 11.000 with available 10.000; rejected, stock stays 10.000; no posted movement | B |
| ST-20 | INV-01/OPS-06 | Two independent MySQL sessions simultaneously sell 7.000 each from 10.000; at most one posts, final stock 3.000 if one posts; no negative stock or lost update; record both responses | B/C |
| ST-21 | INV-02 | Replay same request_key sequentially and concurrently; at most one posted effect; reject conflicting payload reuse; record one logical transaction | B |
| ST-22 | INV-03 | Force failure after first stock mutation of a multi-item posting; all stock/header/detail posting changes rolled back; no success audit for failed transaction | B/C |
| ST-23 | INV-02/FIN-03 | Void posted sale or adjustment twice; reverse original effect once; preserve lines, actor, reason and time; reject closed-shift void | B |
| ST-24 | INV-03 | Receive 5.000, then consume enough that reversing receiving would cause negative stock; reject void and preserve balances | B |
| ST-25 | INV-03/INV-05 | Post empty header or duplicate product detail; rejected; database composite uniqueness enforced | B |
| ST-26 | INV-04 | Count expected 10.000, actual 8.000; variance -2.000; completion does not modify stock; authorized OUT correction links once and produces 8.000 | B |
| ST-27 | INV-04 | Attempt link to adjustment with different product/branch or incompatible quantity; deny; stale snapshot after intervening movement reviewed/rejected under approved policy | B |
| ST-28 | INV-04 | Staff proposes adjustment; Admin approves/rejects with actor/time/reason; rejected request never changes stock; repeated approval cannot post again | B |
| ST-29 | FIN-03 | Concurrent opening of two shifts for same user; at most one open shift persists; unauthorized other-user shift operations denied | B/D |
| ST-30 | INV-03 | Independently recompute stock from posted non-voided receipts, sales and adjustments (opening balance through authorized movement); compare every branch/product; no mismatch | B/C |
| ST-31 | FIN-01 | Test fractional quantities and decimal boundary cases under approved rounding; authoritative totals equal documented expected values, no binary-float drift | B/C |

## 8. Shift reconciliation and financial controls

| ID | Risk | Procedure / expected result | Owner |
|---|---|---|---|
| ST-32 | FIN-02 | Opening cash PHP 500.00, posted cash sales PHP 150.00, noncash sales PHP 50.00, voided cash sale PHP 20.00 excluded; expected cash PHP 650.00; actual PHP 640.00 yields -10.00 variance; explanation required | B |
| ST-33 | FIN-02 | Submit manipulated expected cash; server calculates snapshot; reject/edit attempt on immutable submission; only actual cash and permitted remarks accepted | B |
| ST-34 | FIN-02 | Admin rejects version 1; operator submits version 2; preserve both submissions and rejection; one review per submission | B |
| ST-35 | FIN-02 | Two reviewers attempt simultaneous approvals; only one approved version, shift closed atomically, no partial state | B/D |
| ST-36 | FIN-03 | Attempt posting or editing after approved closure; denied; pending reconciliation freeze behavior tested against approved workflow; no cash/stock divergence | B |
| ST-37 | FIN-04 | Record approved payment method; reject unsupported and split payments; noncash void follows approved policy, never claims external refund | B |

## 9. Audit, privacy and operational recovery

| ID | Risk | Procedure / expected result | Owner |
|---|---|---|---|
| ST-38 | SEC-08 | Perform login failure, account change, master edit, post, void and review; audit records actual actor (nullable when unauthenticated), branch, action, outcome, entity, request ID and timestamp as applicable | All/D |
| ST-39 | SEC-08 | Attempt application-level audit update/delete as Admin and Staff; denied; authorized Admin read permitted, Staff read denied; document database administrator limitation | D |
| ST-40 | SEC-09 | Review synthetic fixture data, exports, logs and screenshots; no real personal information, credentials or excessive fields | All |
| ST-41 | SEC-04 | Review staged files and repository secret exposure; .env/.env.testing/local DB excluded, template secrets empty, lock files tracked; rotate exposed credentials if any | All |
| ST-42 | SEC-07 | Run Composer and npm audits and builds after dependency changes; review advisory applicability and install scripts; no unresolved high/critical risk without approved treatment | All |
| ST-43 | SEC-10 | Review SHOW GRANTS for local account; deny unrelated database access and administrative grants; deployment runtime user lacks DDL privileges | D |
| ST-44 | OPS-01 | Restore encrypted backup to separate disposable database; compare record counts, stock reconciliation and key constraints; record measured recovery time and backup age against proposed academic RTO 4h/RPO 24h | All/D |
| ST-45 | OPS-02 | Simulate local DB/service interruption; no partial posting or secret-bearing user error; recover service and reconcile before reopening | All |
| ST-46 | OPS-04 | Verify branch protection where available, peer-reviewed PR, no direct main pushes and regression evidence; preserve individual commit attribution | All |
| ST-47 | OPS-05 | Review sprint scope, outstanding critical controls and individual workload; escalate delays and obtain approval for any scope changes | All |
| ST-48 | SEC-03/05/10 | Review deployment configuration before any public hosting: HTTPS, debug disabled, secure cookies, private secrets and runtime privileges; no public exposure until verified | D |

## 10. Commands and test implementation guidance

Run baseline checks from repository root in PowerShell:

```powershell
php -v
php -m
composer validate
composer check-platform-reqs
composer audit
npm audit
npm run build
php artisan config:clear
php artisan migrate:status
php artisan test
git ls-files -- .env .env.testing vendor/ node_modules/ database/database.sqlite public/build/
```

The last command should return no output. Inspect .env.example separately without printing actual secrets. Before running any test using database reset traits, confirm the test connection and isolation described in section 3. MySQL integration commands are not yet established; create and review the dedicated test configuration and suite in Week 2 before execution. Suggested test namespaces: Tests/Feature/Security, Tests/Feature/Inventory, Tests/Feature/Transactions, Tests/Integration/MySql. Do not treat these suggested folders as existing code.

Replace default Breeze tests asserting immediate authenticated registration or self-deletion when changing the corresponding behavior; retain positive and negative tests rather than deleting failing coverage. For each new policy implement allowed and denied cases. For concurrency record both process outcomes and persisted quantities/statuses after commit.

## 11. Evidence and release gates

| Field | Record per execution |
|---|---|
| Test ID / risk ID | Reference case and risk |
| Date / tester / commit | Actual run metadata |
| Environment | PHP, DB engine, database name, dependency lock revision |
| Fixture / procedure | Synthetic setup and reproducible steps |
| Expected / actual | HTTP result plus persisted state |
| Status | Pending, Pass, Fail, Blocked, or Not applicable with rationale |
| Evidence | Sanitized logs, screenshot, test output or PR link |
| Defect / retest | Issue ID, fix commit, reviewer and retest result |

All mandatory scope tests must pass before final acceptance; failed high/critical controls block the affected feature and release until fixed or formally approved scope revision. No critical unresolved risk is accepted simply to meet the deadline. Review residual risks and record team approval. Deployment-only cases may remain not applicable for a local academic demonstration with written rationale, but must pass before public hosting. Preserve failed results and retest history. No fabricated pass results.

## 12. Open decisions and sign-off

Confirm password/session thresholds, email verification policy, Staff master-record permissions, allowed payment methods, noncash void policy, monetary rounding, stale counts, adjustment proposer attribution and reconciliation freeze/closure rules before locking expected outcomes. Confirm instructor ERD approval and documentation commit eligibility. The plan contains 18 AC cases and 48 additional ST cases (66 planned cases); none is claimed executed against the custom application. Backup/recovery objectives and deployment controls are proposals, not measured guarantees.

| Reviewer | Status |
|---|---|
| Duquesa | Pending |
| Cogtas | Pending |
| Barata | Pending |
| Instructor | Pending approval |
