# MBISMS — Module Assignments and Integration Contract

**Project:** Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City

**Version:** 1.0 | December 1, 2026 | Proposed team baseline, pending approval

This academic simulation uses BUSINESS_RULES.md v1.0 and DATA_DICTIONARY.md v1.0 as its design references. It does not represent verified corporate operating procedures.

## 1. Ownership

| Member | Branch | Primary responsibility | Entities |
|---|---|---|---:|
| Duquesa (leader) | `dev-member1-Duquesa` | Authentication, administration, dashboard, integration | 4 |
| Cogtas | `dev-member2-Cogtas` | Main records and inventory master data | 5 |
| Barata | `dev-member3-Barata` | Transactions and reconciliation | 10 |

Each member owns migrations, Eloquent models and relationships, validation, controllers/services, Blade views, tests and seeders for their module as applicable. Internal infrastructure and immutable records must not be exposed as unrestricted CRUD screens. Each member must demonstrate a working module, meaningful Git contributions (minimum ten per instructor), a JavaScript feature and appropriate seeded sample data (at least ten records for the assigned main dataset, not ten roles). Use only synthetic data.

## 2. Duquesa — administration and integration

| Entity | Responsibility |
|---|---|
| roles | Canonical Admin and Staff roles; no public role escalation |
| branches | Branch master records, activation and historical retention |
| users | Extend existing Laravel migration/schema; authentication and branch assignment |
| audit_logs | Sanitized append-only application logging and restricted viewing |

Deliverables:
- Maintain Breeze, shared layouts, navigation and dashboard cards/Chart.js; aggregate only authorized branch data from posted transactions.
- Implement account approval, inactive-account denial, role/branch policies, session revocation and Admin-only deletion/deactivation controls. Remove default self-deletion route and UI; update corresponding tests.
- Default registrations to inactive Staff; assign branch before operational access. Do not accept role, branch or activation flags from public registration.
- Provide shared authorization and audit services to the team; never log secrets or raw request bodies.
- Seed two roles, simulated branches and demo users using safe local credentials; no hard-coded real passwords.
- Coordinate pull requests, migration order, documentation and integration testing.
- Demonstrate login, registration/approval, access denial, administration CRUD and dashboard. Dashboard figures depend on Barata's posted transaction contract and Cogtas's branch stock contract.

## 3. Cogtas — main records

| Entity | Responsibility |
|---|---|
| categories | Product classification CRUD |
| measurement_units | Unit master records |
| suppliers | Supplier master records |
| products | Global catalog, SKU/barcode, category/unit references, reference cost and selling price |
| branch_stocks | Unique branch/product balance and reorder level |

Deliverables:
- Primary product CRUD with server-side validation, search, pagination, category/unit dropdowns, flash messages and a JavaScript enhancement (e.g., image preview or dependent filters).
- Supporting master forms and Eloquent relationships. Enforce unique keys and safe deactivation; referenced records must not be hard-deleted.
- Branch-scoped inventory views; stock quantity is not an editable CRUD field. Only authorized transaction services may alter it. Reorder levels may be maintained by authorized roles.
- Validate image uploads by type, size and storage location if enabled; never execute uploads.
- Seed at least ten synthetic products with valid categories, units and suppliers; initialize zero balances or coordinate posted opening movements with Barata.
- Publish product/stock service interfaces and composite uniqueness contract before transaction integration.
- Test duplicates, invalid foreign keys, branch isolation, search/pagination and deletion restrictions.

## 4. Barata — transactions and reconciliation

| Entity | Responsibility |
|---|---|
| shifts | Opening/closing and operator attribution |
| stock_receivings | Receiving headers and lifecycle |
| stock_receiving_items | Product quantities and historical costs |
| sales | Sale headers, payment method and lifecycle |
| sale_items | Product quantities and historical selling prices |
| stock_adjustments | Controlled corrections, approval/rejection/void |
| inventory_counts | Count session and completion |
| inventory_count_items | Expected/actual quantities and correction linkage |
| shift_reconciliations | Immutable versioned closing cash submissions |
| reconciliation_reviews | Independent Admin review decisions |

Deliverables:
- Primary sales transaction module with draft CRUD, product dropdowns, line-item JavaScript, server-side price/quantity validation, search/pagination and flash messages.
- Implement related receiving, shifts, adjustments, counts and reconciliation workflows; prioritize core sales/receiving and shift controls, then remaining workflows within agreed scope.
- Use atomic database transactions and consistent locking; ensure unique request keys, stock nonnegativity, exactly-once posting/voiding and rollback. Never trust browser totals.
- Preserve posted history; Admin-only authorized voids are reversals, not deletion. No edits to closed shifts; no self-review. Apply approved reconciliation locking workflow.
- Seed at least ten synthetic transaction records with valid dependencies using transaction services or consistent fixtures; keep balances and snapshots reconciled.
- Test duplicate submissions, insufficient stock, concurrent transactions, reversal, count correction linkage, independent review and branch authorization.

## 5. Migration integration order

Use ordered timestamps agreed by all members. Do not create duplicate migrations for another member's table. Existing Laravel infrastructure migrations remain intact.

| Order | Entities | Owner |
|---:|---|---|
| 1 | roles, branches | Duquesa |
| 2 | users extension, audit_logs | Duquesa |
| 3 | categories, measurement_units, suppliers, products | Cogtas |
| 4 | branch_stocks | Cogtas |
| 5 | shifts | Barata |
| 6 | stock_receivings, stock_receiving_items, sales, sale_items | Barata |
| 7 | stock_adjustments, inventory_counts, inventory_count_items | Barata |
| 8 | shift_reconciliations, reconciliation_reviews | Barata |

The count-item correction FK requires stock_adjustments to exist first. Backfill existing users safely before enforcing non-null role_id; coordinate canonical roles and registration/factory changes in the same integration milestone. Never run migrate:fresh against valuable databases. Verify forward and reverse dependency order on a disposable MySQL database.

## 6. Shared interfaces and ownership boundaries

- Duquesa: authentication middleware, role/branch policy rules, audit service, shared layout and dashboard. Each module owner must invoke these controls; the leader is not solely responsible for module security.
- Cogtas: product and branch stock models, product eligibility and stock row uniqueness. Barata owns atomic stock movements through agreed services; neither module should introduce competing balance writers.
- Barata: posted/non-voided transaction reporting queries, historical snapshots, shift state and reconciliation invariants. Dashboard consumes agreed read interfaces rather than inventing totals.
- All: agree on route prefixes/names, status values, payment methods, decimals and rounding, FK restrictions, seed order and shared service signatures before implementation. No unresolved business decision is implicitly approved by this document.

## 7. Git and integration workflow

1. Accept collaborator invitations. Review and merge the foundation PR into main before creating member branches from the updated main.
2. Keep work on assigned branches; use pull requests, review changes and resolve conflicts with the relevant owner. Never push directly to main. Enable branch protection if repository settings/plan permit it; otherwise enforce by team process.
3. Merge dependency PRs in the order above; downstream branches sync from main before using new migrations. Independent work may proceed on nondependent code in parallel.
4. Use small, genuine commits; commit both lock files when dependencies change. Never commit .env, keys, real credentials, local databases, vendor or node_modules.
5. Before each PR run migration checks in disposable environments, automated tests, frontend build and dependency audits. Review authorization, data integrity and staged files. Report failing checks instead of suppressing them.
6. Preserve individual commit attribution when merging (avoid squash if instructor counts individual commits). Confirm whether documentation commits qualify; do not substitute documentation for functional implementation.

## 8. Sprint and acceptance gates

| Phase | All members' target |
|---|---|
| Week 1 | Agree scope, ERD and rules; establish foundation, setup guide, repository access and branches |
| Week 2 | Ordered migrations, models, seeders and secure authentication baseline |
| Week 3 | Primary CRUD and relationships; transaction workflow integration and PRs |
| Week 4 | JS, dashboard, security/integrity testing, documentation and final integration |
| Week 5 | Demonstration and cross-examination preparation |

Each module is accepted only when its migrations and model relations work, validation and authorization are enforced server-side, primary CRUD/workflows function with appropriate search/pagination and messages, sample data is consistent, tests pass and a peer reviews its PR. Default Breeze tests do not establish MySQL-specific correctness or custom RBAC. Test destructive/concurrent scenarios against separate disposable MySQL databases, not development data.

## 9. Open decisions and approval

Confirm Staff master-record permissions, canonical payment methods, reconciliation freeze versus stale-submission invalidation, stale count handling and exact rounding policy. Approve workload and priorities: Barata has ten entities and a greater transactional integration burden; Duquesa and Cogtas should support shared testing and review without obscuring individual contributions. If schedule threatens core deliverables, seek explicit scope adjustment from the instructor rather than quietly omitting approved functions.

| Reviewer | Status |
|---|---|
| Duquesa | Pending review |
| Cogtas | Pending review |
| Barata | Pending review |
| Instructor | Pending approval |
