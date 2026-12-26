# MBISMS — Business Rules

**Project:** Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City

**Version:** 1.0 — Proposed implementation baseline | December 1, 2026

**Status:** For team and instructor review. This is an academic simulation, not a verified description of 7-Eleven's internal operations or an authorized production deployment.

## 1. Scope and ownership

The system uses a centralized, multi-branch perpetual inventory model. Ampayon is the primary reference location; other branches may be simulated. The application tracks master records, stock movements, sales, employee shifts and reconciliation. Loyalty, payroll, accounting, payment gateways, interbranch transfers, batch/expiry tracking, split payments and cash withdrawals/refunds are outside the initial scope.

| Member | Entities owned |
|---|---|
| Duquesa | roles, branches, users, audit_logs |
| Cogtas | categories, measurement_units, suppliers, products, branch_stocks |
| Barata | shifts, stock_receivings, stock_receiving_items, sales, sale_items, stock_adjustments, inventory_counts, inventory_count_items, shift_reconciliations, reconciliation_reviews |

The 19 application entities exclude eight Laravel infrastructure tables. The existing users table is extended by migration, not recreated manually. Each member owns migrations, models and implementation of their module. Cross-module changes require coordination.

## 2. Authentication and authorization (AUTH)

- AUTH-01: The only application roles are Admin and Staff. Role names are unique; every user has exactly one role.
- AUTH-02: Registration creates an inactive Staff account. Role, activation and branch assignment are controlled server-side; submitted privilege fields are ignored or rejected.
- AUTH-03: Staff must be active and assigned to an active branch before operational access. Admin may have a null branch assignment and may administer all branches. No public registration can create an Admin.
- AUTH-04: Apply authentication, active-account checks and resource-level authorization to every protected endpoint. Staff may access only their assigned branch; UI filtering is not authorization.
- AUTH-05: Use Laravel password hashing, CSRF protection, login rate limiting, session regeneration and logout invalidation. Revoke existing sessions when an account is disabled or its privileges change.
- AUTH-06: Ordinary users may update permitted profile fields but cannot change their role, branch or activation state. Remove Breeze self-deletion routes, actions and UI; replace corresponding tests.
- AUTH-07: Only Admin may authorize deletion of eligible application records. Historical records must be preserved; referenced records are deactivated or soft-deleted where applicable. No hard deletion of posted transactions or audit history.
- AUTH-08: Proposed local security settings: minimum 12-character password, five login attempts per minute and 30-minute inactivity timeout. Confirm implementation and test these controls; they are not currently established by the default Breeze installation.
- AUTH-09: Seed the initial Admin through a controlled local setup process using privately supplied credentials; never commit real credentials or allow self-promotion.

## 3. Branches and master records (MASTER)

- MASTER-01: Each branch has a unique code. Deactivated branches cannot accept new operational transactions. Preserve historical branch references.
- MASTER-02: Each product belongs to exactly one category and one measurement unit. Category names and unit names/abbreviations are unique according to the ERD.
- MASTER-03: Product SKU is unique globally. A barcode is optional and unique when present. Product catalog, reference cost and selling price are shared across branches in the initial scope.
- MASTER-04: Suppliers have unique codes. Only active suppliers may be selected for new receiving transactions. Historical supplier references remain valid.
- MASTER-05: Each branch/product pair has at most one branch_stocks record, enforced by a composite unique constraint. Quantity and reorder level cannot be negative.
- MASTER-06: Stock is managed by posted movements, never arbitrary edits to branch_stocks.quantity. Initialize new stock records at zero; opening balances enter through authorized stock movements.
- MASTER-07: Store monetary fields as DECIMAL(12,2) and quantities as DECIMAL(12,3), with positive quantities for movement lines. Validate precision and range; use decimal-safe calculations and a consistent rounding policy.
- MASTER-08: Admin manages global master records. Staff may view relevant catalog and branch stock; proposed permissions for any Staff master-record creation/editing require team approval and must not allow global privilege bypass.
- MASTER-09: Validate image uploads by type, size and content; use generated filenames and non-executable storage. Do not trust client-supplied filenames or paths.

## 4. Shifts (SHIFT)

- SHIFT-01: A shift belongs to one branch and one operating user; the branch is a historical snapshot of the assignment at opening.
- SHIFT-02: A user may have at most one open shift. Opening and closing must be enforced transactionally, including concurrent requests.
- SHIFT-03: Opening cash is nonnegative. Open and close times are recorded server-side; the close time cannot precede opening.
- SHIFT-04: Operational transactions must reference an open shift and a valid branch. Staff cannot operate another user's shift. Authorized Admin actions must record the actual approving actor.
- SHIFT-05: Close only after required drafts and pending adjustments are resolved and reconciliation approved. Closed shifts are immutable for ordinary operational changes. Closed-period corrections are outside initial scope.

## 5. Receiving (REC)

- REC-01: Each receiving header references one supplier and one shift. Each posted header must contain at least one item.
- REC-02: Each product appears at most once per receiving header; enforce the composite unique key. Quantities are positive and unit costs nonnegative.
- REC-03: Receiving lines retain the historical unit cost. Posting increases the corresponding branch stock quantities exactly once.
- REC-04: Drafts may be edited by authorized users. Posting validates the active supplier, product, shift, actor and branch. Posted data cannot be silently edited.
- REC-05: Admin may void a posted receiving only in an open shift, with a reason, actor and timestamp. Reverse stock exactly once; reject if reversal would create negative stock.

## 6. Sales (SALE)

- SALE-01: Each sale references one shift and has a unique transaction number. Posted sales require at least one line.
- SALE-02: Each product appears at most once per sale, enforced by a composite unique constraint. Quantity is positive; price is nonnegative and determined server-side at posting or according to an approved draft-price policy.
- SALE-03: Sale items retain the historical unit price. Line and transaction totals are calculated from detail records, not duplicated in the operational schema.
- SALE-04: Posting decreases branch stock exactly once. Reject insufficient stock; lock affected stock rows and perform changes atomically.
- SALE-05: Record one approved payment method per sale. Cash and other approved non-cash payment types are recorded only; no gateway processing or split payments in initial scope.
- SALE-06: Posted sales cannot be edited or hard-deleted. An authorized Admin may void an eligible open-shift sale with a reason and reverse stock exactly once. Real payment refunds are outside scope; document the distinction before enabling non-cash voids.

## 7. Inventory counts and adjustments (INV)

- INV-01: Each count belongs to a shift. Each count/product pair is unique. Record expected stock as a consistent historical snapshot and actual stock as a nonnegative quantity.
- INV-02: Variance equals actual minus expected. A completed count does not directly modify stock; corrections require authorized adjustments.
- INV-03: Each adjustment references one shift and one product, with direction IN or OUT, positive quantity and mandatory reason.
- INV-04: Staff may propose adjustments; Admin approves/posts or rejects them. Record the actual approving/rejecting user, timestamp and reason where appropriate. Prevent self-approval of Staff proposals by enforcing separation of duties.
- INV-05: A count item may reference at most one corrective adjustment; the link must be unique and match the same product, branch and intended correction. Validate the quantity against the recorded variance and current stock; stale counts require review.
- INV-06: Post adjustments atomically, ensuring nonnegative stock. Admin-only voids in an open shift must reverse the original adjustment once and preserve audit history.
- INV-07: Completed counts are immutable except for controlled linkage of a corrective adjustment. Count-link updates and posting must be coordinated transactionally.

## 8. Shift reconciliation (RECON)

- RECON-01: A shift may have multiple immutable reconciliation submissions, each with a unique version number within the shift.
- RECON-02: Expected cash is calculated server-side from opening cash plus eligible posted cash sales (voided sales excluded), under the initial assumption of no other cash movements. Actual cash is entered by the operator.
- RECON-03: Cash variance is actual minus expected. Require an explanation when variance is nonzero. Expected cash is saved as a historical submission snapshot.
- RECON-04: Each submission has at most one review. Only an authorized Admin who is not the submitting shift operator may approve or reject it.
- RECON-05: Rejection preserves the original submission and review; the operator submits a new version rather than overwriting the old one.
- RECON-06: At most one approved submission per shift. Approval and shift closure occur atomically, after checking that no pending operational transactions remain and the expected cash snapshot is still valid.
- RECON-07: Prevent stock/sales postings while final reconciliation is being reviewed, or invalidate stale submissions and require resubmission. Select and test a consistent locking workflow before implementation.

## 9. Transaction integrity (TX)

- TX-01: Use Eloquent and database transactions for header/detail writes, posting, stock changes, voids and approval transitions. Never accept client-calculated balances as authoritative.
- TX-02: Lock shift and relevant branch-stock records in a consistent order; handle concurrent stock creation using composite uniqueness and retry logic.
- TX-03: Use unique request keys on sales, receiving and adjustments to prevent duplicate posting. Repeated keys must not silently accept a different payload or actor.
- TX-04: Allowed status transitions must be validated server-side. A transaction cannot be posted or voided twice. Record posting/void actors and timestamps.
- TX-05: Preserve historical detail records and restrict deletion of referenced parents. Use explicit foreign keys, unique indexes and suitable database checks; cross-table invariants also require application-level enforcement.
- TX-06: Materialized branch stock is a controlled balance that must reconcile with posted, non-voided inventory movements. Provide periodic integrity checks.
- TX-07: Use deterministic monetary rounding and document currency as PHP. Do not use binary floating-point arithmetic for authoritative financial amounts.

## 10. Audit and security (SEC)

- SEC-01: Log security-relevant events, master-record changes, account changes, posting, voiding and reconciliation decisions with actor, action, entity, outcome, timestamp and request identifier where applicable.
- SEC-02: Audit entries are append-only at the application layer. Never log passwords, hashes, session IDs, tokens, application keys or database credentials. Sanitize old/new snapshots and minimize personal information.
- SEC-03: Use policies, validation, explicit mass-assignment allowlists, escaped Blade output and CSRF protection. Scope queries to authorized branches.
- SEC-04: Keep .env, real credentials and local database files out of Git. Commit lock files and blank-secret environment templates. Run Composer and NPM audits after dependency changes.
- SEC-05: Use a database-scoped development account. For deployment, separate migration and runtime privileges; enable HTTPS and disable debug mode. Application append-only logging is not equivalent to tamper-proof database storage.
- SEC-06: Proposed academic backup targets: daily backups, 30-day retention, RPO 24 hours, RTO 4 hours; encrypt and store backups separately and test restoration. Production requirements require independent assessment.
- SEC-07: Use synthetic employee and transaction data for demonstrations. Follow applicable Philippine data privacy principles; no claim of legal or production compliance is made by this document.

## 11. Database normalization and migration coordination

- Preserve the ERD v2.0 entities and foreign keys. Avoid duplicated category names, supplier names, sale totals, calculated variances and branch/user fields already derivable from shift.
- Historical unit prices, costs and expected quantities/cash are snapshots, not copies of current master data. Audit JSON is historical evidence, not an operational source of truth.
- Materialized branch stock is intentional controlled redundancy. The proposed 3NF design must be checked against actual functional dependencies and migration constraints.
- Migration order: roles and branches; extend users; audit logs; categories, units, suppliers and products; branch stocks and shifts; transaction headers and details; adjustments and counts; reconciliation and reviews. Ensure stock_adjustments exists before adding the count-item correction FK.
- Test migration order on a clean disposable database. Use a separate test database for destructive migration/transaction tests; never run fresh/reset against a shared or valuable database.

## 12. Acceptance gates and open decisions

Before Week 2 implementation, confirm ERD approval, precise field definitions, role permission matrix, payment-method enumeration, rounding rules, status transitions, and migration filenames/order. The group must also confirm whether Staff may create/edit master records, how final reconciliation freezes postings, and the correction workflow for stale counts.

Before final demonstration, test role escalation, inactive-account access, cross-branch access, duplicate posting, insufficient stock, concurrent sales, rollback, exactly-once voids, count correction consistency, no self-review, immutable reconciliation history, sanitized logs and backup restoration. Default Breeze tests and clean dependency audits are necessary but insufficient for these controls.

**Approval:** Duquesa / Cogtas / Barata / Instructor — pending confirmation.
