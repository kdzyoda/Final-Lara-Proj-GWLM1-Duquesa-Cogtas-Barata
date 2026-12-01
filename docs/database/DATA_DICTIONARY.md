# MBISMS — Data Dictionary

**Project:** Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City

**Version:** 1.0 — proposed physical mapping of logical ERD v2.0 | December 1, 2026

**Status:** Pending team/instructor approval. Academic simulation; not an assertion of actual 7-Eleven operations.

## 1. Conventions

- Source: exported ERD v2.0 SVG and BUSINESS_RULES.md v1.0. The 19 logical entities below retain all exported field names. Physical nullability, defaults, checks and indexes not explicit in the ERD are proposals, not approved changes.
- PK = primary key; FK = foreign key; UK = unique key; NN = NOT NULL; NULL = nullable. All IDs and FK IDs are BIGINT UNSIGNED; PK IDs auto-increment. Use InnoDB and utf8mb4.
- Use Laravel timestamps() (nullable created_at/updated_at) for ordinary entities, softDeletes() where deleted_at exists. Immutable records have created_at only, explicitly populated. Store operational timestamps in UTC; display Asia/Manila.
- All FK delete/update actions default to RESTRICT/NO ACTION; retain historical records. No cascade deletion of posted history. Nullable FK does not imply SET NULL.
- Money DECIMAL(12,2), quantity DECIMAL(12,3); validate scale/range and nonnegative values except derived variances. Movement quantities strictly positive. Use decimal-safe arithmetic and approved rounding.
- MySQL unique constraints permit multiple NULL values; nullable barcode and correction references use this behavior. Status strings use server-side allowlists and database checks where supported. Index FKs and frequently queried status/date combinations after reviewing query patterns.
- Proposed master is_active defaults true except users false. No secret defaults for passwords. Transaction status defaults draft (shift open); actors/times are written server-side. All other required fields supplied explicitly.

## 2. Entity specifications

### Duquesa — 4 entities

#### `roles`

Only Admin and Staff; seed canonical names.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `name` | `VARCHAR(30)` | NN | UK | Name |
| `description` | `VARCHAR(255)` | NULL | — | Description |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

#### `branches`

Unique code; inactive branches cannot accept operational postings.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `code` | `VARCHAR(20)` | NN | UK | Code |
| `name` | `VARCHAR(100)` | NN | — | Name |
| `address` | `VARCHAR(255)` | NN | — | Address |
| `is_active` | `BOOLEAN` | NN | — | Default true |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |
| `deleted_at` | `TIMESTAMP` | NULL | — | Nullable |

#### `users`

Extend existing Laravel users table. Backfill role_id before enforcing NOT NULL; inactive Staff may temporarily lack branch_id pending assignment. Active Staff require active branch. Preserve password reset/session infrastructure. Default is_active=false.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `role_id` | `BIGINT UNSIGNED` | NN | FK → roles.id | Role id |
| `branch_id` | `BIGINT UNSIGNED` | NULL | FK → branches.id | Nullable for Admin or inactive pending Staff; active Staff require branch |
| `name` | `VARCHAR(150)` | NN | — | Name |
| `email` | `VARCHAR(255)` | NN | UK | Email |
| `password` | `VARCHAR(255)` | NN | — | Hashed password only |
| `is_active` | `BOOLEAN` | NN | — | Default false |
| `email_verified_at` | `TIMESTAMP` | NULL | — | Nullable |
| `last_login_at` | `TIMESTAMP` | NULL | — | Nullable |
| `remember_token` | `VARCHAR(100)` | NULL | — | Nullable |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |
| `deleted_at` | `TIMESTAMP` | NULL | — | Nullable |

#### `audit_logs`

Append-only application writes; sanitized snapshots only. Index request_id and (entity_type, entity_id); entity_id is not a physical FK.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `user_id` | `BIGINT UNSIGNED` | NULL | FK → users.id | Nullable |
| `branch_id` | `BIGINT UNSIGNED` | NULL | FK → branches.id | Nullable |
| `action` | `VARCHAR(50)` | NN | — | Action |
| `entity_type` | `VARCHAR(100)` | NULL | — | Nullable |
| `entity_id` | `BIGINT UNSIGNED` | NULL | — | Polymorphic reference |
| `old_values` | `JSON` | NULL | — | Sanitized snapshot |
| `new_values` | `JSON` | NULL | — | Sanitized snapshot |
| `ip_address` | `VARCHAR(45)` | NULL | — | Nullable |
| `user_agent` | `TEXT` | NULL | — | Nullable |
| `request_id` | `CHAR(36)` | NN | — | Correlation UUID; indexed, not unique |
| `outcome` | `VARCHAR(20)` | NN | — | Proposed success / failure / denied |
| `created_at` | `TIMESTAMP` | NN | — | Append-only record |

### Cogtas — 5 entities

#### `categories`

Unique name, soft deletion; restrict referenced hard deletes.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `name` | `VARCHAR(100)` | NN | UK | Name |
| `description` | `VARCHAR(255)` | NULL | — | Description |
| `is_active` | `BOOLEAN` | NN | — | Default true |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |
| `deleted_at` | `TIMESTAMP` | NULL | — | Nullable |

#### `measurement_units`

Unique name and abbreviation; referenced units cannot be hard-deleted.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `name` | `VARCHAR(50)` | NN | UK | Name |
| `abbreviation` | `VARCHAR(15)` | NN | UK | Abbreviation |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

#### `suppliers`

Unique code; active suppliers for new receiving.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `code` | `VARCHAR(30)` | NN | UK | Code |
| `name` | `VARCHAR(150)` | NN | — | Name |
| `contact_person` | `VARCHAR(100)` | NULL | — | Contact person |
| `phone` | `VARCHAR(30)` | NULL | — | Phone |
| `email` | `VARCHAR(150)` | NULL | — | Email |
| `address` | `VARCHAR(255)` | NULL | — | Address |
| `is_active` | `BOOLEAN` | NN | — | Default true |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |
| `deleted_at` | `TIMESTAMP` | NULL | — | Nullable |

#### `products`

Global SKU and optional unique barcode; nonnegative reference cost and selling price. Image path is generated and validated.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `category_id` | `BIGINT UNSIGNED` | NN | FK → categories.id | Category id |
| `unit_id` | `BIGINT UNSIGNED` | NN | FK → measurement_units.id | Unit id |
| `sku` | `VARCHAR(50)` | NN | UK | Sku |
| `barcode` | `VARCHAR(100)` | NULL | UK | Nullable |
| `name` | `VARCHAR(150)` | NN | — | Name |
| `description` | `TEXT` | NULL | — | Description |
| `image_path` | `VARCHAR(255)` | NULL | — | Nullable |
| `unit_cost` | `DECIMAL(12,2)` | NN | — | Reference cost; >= 0 |
| `selling_price` | `DECIMAL(12,2)` | NN | — | Selling price; >= 0 |
| `is_active` | `BOOLEAN` | NN | — | Default true |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |
| `deleted_at` | `TIMESTAMP` | NULL | — | Nullable |

#### `branch_stocks`

Initialize quantity and reorder_level to zero; never directly edit quantity; lock on posting; reconcile with movement history.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `branch_id` | `BIGINT UNSIGNED` | NN | FK → branches.id | Composite unique with product_id |
| `product_id` | `BIGINT UNSIGNED` | NN | FK → products.id | Composite unique with branch_id |
| `quantity` | `DECIMAL(12,3)` | NN | — | Nonnegative; default 0 |
| `reorder_level` | `DECIMAL(12,3)` | NN | — | Nonnegative; default 0; >= 0 |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

Composite UNIQUE (`branch_id`, `product_id`).

### Barata — 10 entities

#### `shifts`

One open shift per operator, enforced by locking user row; closed_at >= opened_at; opening_cash >= 0.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `branch_id` | `BIGINT UNSIGNED` | NN | FK → branches.id | Branch id |
| `user_id` | `BIGINT UNSIGNED` | NN | FK → users.id | User id |
| `shift_number` | `VARCHAR(50)` | NN | UK | Shift number |
| `opened_at` | `TIMESTAMP` | NN | — | Opened at |
| `closed_at` | `TIMESTAMP` | NULL | — | Nullable |
| `opening_cash` | `DECIMAL(12,2)` | NN | — | Opening cash; >= 0 |
| `status` | `VARCHAR(20)` | NN | — | Proposed values: open, closed |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

#### `stock_receivings`

Posted headers need lines; request_key unique; posting increases stock; void reverses once.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `supplier_id` | `BIGINT UNSIGNED` | NN | FK → suppliers.id | Supplier id |
| `shift_id` | `BIGINT UNSIGNED` | NN | FK → shifts.id | Shift id |
| `posted_by` | `BIGINT UNSIGNED` | NULL | FK → users.id | Nullable |
| `voided_by` | `BIGINT UNSIGNED` | NULL | FK → users.id | Nullable |
| `receiving_number` | `VARCHAR(50)` | NN | UK | Receiving number |
| `reference_number` | `VARCHAR(100)` | NN | — | Reference number |
| `request_key` | `CHAR(36)` | NN | UK | UUID; unique within entity; reject conflicting replay |
| `received_at` | `TIMESTAMP` | NN | — | Received at |
| `status` | `VARCHAR(20)` | NN | — | Proposed values: draft, posted, voided |
| `posted_at` | `TIMESTAMP` | NULL | — | Nullable |
| `voided_at` | `TIMESTAMP` | NULL | — | Nullable |
| `void_reason` | `TEXT` | NULL | — | Nullable |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

#### `stock_receiving_items`

Positive quantity; nonnegative historical cost.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `stock_receiving_id` | `BIGINT UNSIGNED` | NN | FK → stock_receivings.id | Composite unique with product_id |
| `product_id` | `BIGINT UNSIGNED` | NN | FK → products.id | Product id |
| `quantity` | `DECIMAL(12,3)` | NN | — | Greater than zero |
| `unit_cost` | `DECIMAL(12,2)` | NN | — | Historical receiving cost; >= 0 |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

Composite UNIQUE (`stock_receiving_id`, `product_id`).

#### `sales`

Posted headers need lines; server-side price, atomic stock decrease; request_key unique.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `shift_id` | `BIGINT UNSIGNED` | NN | FK → shifts.id | Shift id |
| `posted_by` | `BIGINT UNSIGNED` | NULL | FK → users.id | Nullable |
| `voided_by` | `BIGINT UNSIGNED` | NULL | FK → users.id | Nullable |
| `transaction_number` | `VARCHAR(50)` | NN | UK | Transaction number |
| `request_key` | `CHAR(36)` | NN | UK | UUID; unique within entity; reject conflicting replay |
| `payment_method` | `VARCHAR(20)` | NN | — | Proposed cash / non_cash; confirm enum before coding |
| `status` | `VARCHAR(20)` | NN | — | Proposed values: draft, posted, voided |
| `sold_at` | `TIMESTAMP` | NN | — | Sold at |
| `posted_at` | `TIMESTAMP` | NULL | — | Nullable |
| `voided_at` | `TIMESTAMP` | NULL | — | Nullable |
| `void_reason` | `TEXT` | NULL | — | Nullable |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

#### `sale_items`

Positive quantity; nonnegative historical price; calculate totals, do not persist derived subtotal.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `sale_id` | `BIGINT UNSIGNED` | NN | FK → sales.id | Composite unique with product_id |
| `product_id` | `BIGINT UNSIGNED` | NN | FK → products.id | Product id |
| `quantity` | `DECIMAL(12,3)` | NN | — | Greater than zero |
| `unit_price` | `DECIMAL(12,2)` | NN | — | Historical selling price; >= 0 |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

Composite UNIQUE (`sale_id`, `product_id`).

#### `stock_adjustments`

Positive quantity; direction in/out; Admin approval, rejection and void metadata; no self-approval.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `shift_id` | `BIGINT UNSIGNED` | NN | FK → shifts.id | Shift id |
| `product_id` | `BIGINT UNSIGNED` | NN | FK → products.id | Product id |
| `posted_by` | `BIGINT UNSIGNED` | NULL | FK → users.id | Approving Admin nullable |
| `rejected_by` | `BIGINT UNSIGNED` | NULL | FK → users.id | Nullable |
| `voided_by` | `BIGINT UNSIGNED` | NULL | FK → users.id | Nullable |
| `adjustment_number` | `VARCHAR(50)` | NN | UK | Adjustment number |
| `request_key` | `CHAR(36)` | NN | UK | UUID; unique within entity; reject conflicting replay |
| `adjustment_type` | `VARCHAR(10)` | NN | — | in or out; canonical lowercase proposed |
| `quantity` | `DECIMAL(12,3)` | NN | — | Greater than zero |
| `reason` | `TEXT` | NN | — | Reason |
| `status` | `VARCHAR(20)` | NN | — | Proposed values: draft, pending, posted, rejected, voided |
| `posted_at` | `TIMESTAMP` | NULL | — | Nullable |
| `rejected_at` | `TIMESTAMP` | NULL | — | Nullable |
| `rejection_reason` | `TEXT` | NULL | — | Nullable |
| `voided_at` | `TIMESTAMP` | NULL | — | Nullable |
| `void_reason` | `TEXT` | NULL | — | Nullable |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

#### `inventory_counts`

Snapshot expected stock consistently; completed count immutable except controlled correction linkage.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `shift_id` | `BIGINT UNSIGNED` | NN | FK → shifts.id | Shift id |
| `count_number` | `VARCHAR(50)` | NN | UK | Count number |
| `counted_at` | `TIMESTAMP` | NN | — | Counted at |
| `status` | `VARCHAR(20)` | NN | — | Proposed values: draft, completed |
| `remarks` | `TEXT` | NULL | — | Nullable |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

#### `inventory_count_items`

Expected and actual quantity nonnegative; optional unique adjustment reference must match product, branch and correction.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `inventory_count_id` | `BIGINT UNSIGNED` | NN | FK → inventory_counts.id | Composite unique with product_id |
| `product_id` | `BIGINT UNSIGNED` | NN | FK → products.id | Product id |
| `stock_adjustment_id` | `BIGINT UNSIGNED` | NULL | FK → stock_adjustments.id,UK | Nullable correction reference |
| `expected_quantity` | `DECIMAL(12,3)` | NN | — | Historical stock snapshot; >= 0 |
| `actual_quantity` | `DECIMAL(12,3)` | NN | — | Actual quantity; >= 0 |
| `created_at` | `TIMESTAMP` | NULL | — | Created at |
| `updated_at` | `TIMESTAMP` | NULL | — | Updated at |

Composite UNIQUE (`inventory_count_id`, `product_id`).

#### `shift_reconciliations`

Version >= 1; expected/actual cash nonnegative; require remarks for variance; immutable; serialize versions under shift lock.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `shift_id` | `BIGINT UNSIGNED` | NN | FK → shifts.id | Composite unique with version_number |
| `version_number` | `INT UNSIGNED` | NN | — | Immutable submission version |
| `expected_cash` | `DECIMAL(12,2)` | NN | — | System-generated closing snapshot; >= 0 |
| `actual_cash` | `DECIMAL(12,2)` | NN | — | Actual cash; >= 0 |
| `remarks` | `TEXT` | NULL | — | Variance explanation |
| `submitted_at` | `TIMESTAMP` | NN | — | Submitted at |
| `created_at` | `TIMESTAMP` | NN | — | Created at |

Composite UNIQUE (`shift_id`, `version_number`).

#### `reconciliation_reviews`

One review per submission; no self-review; approval and shift closure atomic; at most one approved submission per shift.

| Column | MySQL type | Nullability | Key / constraint | Meaning / validation |
|---|---|---|---|---|
| `id` | `BIGINT UNSIGNED` | NN | PK | Auto-increment identifier |
| `shift_reconciliation_id` | `BIGINT UNSIGNED` | NN | FK → shift_reconciliations.id,UK | Shift reconciliation id |
| `reviewed_by` | `BIGINT UNSIGNED` | NN | FK → users.id | Reviewed by |
| `decision` | `VARCHAR(20)` | NN | — | approved or rejected |
| `remarks` | `TEXT` | NULL | — | Remarks |
| `reviewed_at` | `TIMESTAMP` | NN | — | Reviewed at |
| `created_at` | `TIMESTAMP` | NN | — | Created at |

## 3. Migration dependency order

| Stage | Entities | Owner |
|---|---|---|
| 0 | Existing Laravel users and infrastructure migrations | Foundation |
| 1 | roles, branches | Duquesa |
| 2 | extend users; audit_logs | Duquesa |
| 3 | categories, measurement_units, suppliers | Cogtas |
| 4 | products | Cogtas |
| 5 | branch_stocks; shifts | Cogtas / Barata |
| 6 | stock_receivings, sales, stock_adjustments, inventory_counts | Barata |
| 7 | stock_receiving_items, sale_items, inventory_count_items | Barata |
| 8 | shift_reconciliations | Barata |
| 9 | reconciliation_reviews | Barata |

Coordinate globally ordered migration filenames before branching. Roll back in reverse order. The existing users table is not recreated. Test clean installs and rollbacks on a disposable database only.

## 4. Cross-table integrity and normalization

- Each branch/product pair has one materialized balance; update stock and transaction status in one database transaction with deterministic locks. Enforce nonnegative stock, positive movement quantities, valid status transitions and exactly-once reversals.
- A posted sale/receiving requires at least one detail. Header actor and timestamps are required when posted/voided; reject inconsistent state. Adjustment rejection requires actor, time and explanation.
- Count correction FK is unique and optional; validate product and branch match, variance and staleness atomically. The current ERD allows only one linked correction; replacement after void requires an approved workflow.
- Shift and actor authorization is checked on each endpoint. Review approval and closure must be atomic; serialize submissions and review under the shift lock. No self-review.
- No persisted derived sale totals, line subtotals or variances. Branch and shift operator derive from shift; historical prices/costs and expected stock/cash are time-specific facts.
- The design targets 3NF under the stated functional dependencies. Materialized stock is deliberate controlled redundancy; audit JSON is historical evidence. The linked count correction introduces a cross-table product consistency requirement; reassess formal dependencies before claiming verified 3NF.

## 5. Infrastructure tables (not counted in 19)

`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`. Expected total: 27 tables including the 19 application entities. Preserve Laravel defaults unless a documented change is approved.

## 6. Open decisions before migrations

- Approve proposed nullable descriptions/contact fields, timestamp conventions, defaults, canonical status values, payment methods and monetary rounding.
- Confirm pending Staff branch assignment rule (clarifies the ERD annotation), master-record permissions, reconciliation freeze/stale submission workflow and correction replacement after void.
- Confirm indexes, constraint names and migration order; determine how to seed/backfill existing users without granting unintended Admin privileges.
- Confirm database-level checks vs service-level enforcement and test MySQL behavior separately from SQLite-based Breeze tests.
- Confirm how draft creation versus posting idempotency is represented by a single request_key; no silent replay of different payloads.

**Approval:** Duquesa / Cogtas / Barata / Instructor — pending. No migrations or constraints are claimed implemented by this document.
