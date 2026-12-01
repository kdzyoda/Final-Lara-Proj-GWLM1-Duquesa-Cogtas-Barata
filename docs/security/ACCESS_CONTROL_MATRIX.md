# MBISMS — Access Control Matrix

**Project:** Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City

**Version:** 1.0 — Proposed implementation baseline | December 1, 2026

**Status:** Pending team and instructor approval; academic simulation, not an assertion of actual 7-Eleven policies.

## 1. Authorization principles

This matrix implements the proposed AUTH, MASTER, SHIFT, REC, SALE, INV, RECON, TX and SEC rules in `../planning/BUSINESS_RULES.md`. Deny by default. Admin and Staff are the only application roles. Guest and Pending are access states, not additional roles. An active Admin may access all branches; active Staff must have an active assigned branch. An Admin is still subject to transaction state, separation of duties and historical integrity restrictions.

Legend: A = allowed subject to stated conditions; S = scoped to assigned branch and, for operational transactions, own shift; D = denied. Pending includes inactive users and Staff without an active assigned branch. Disabled accounts cannot regain access through password reset. Guest registration produces inactive Staff only.

## 2. Authentication and administration

| Action | Guest | Pending | Admin | Staff | Rule / condition |
|---|---|---|---|---|---|
| View login / submit credentials | A | A | A | A | Pending/disabled credentials do not grant operational sessions |
| Public registration | A | D | D | D | Server sets Staff and inactive; no privilege input |
| Password recovery | A | A | A | A | Generic response; token controls; never activates account |
| Dashboard | D | D | A | S | Branch-scoped aggregates for Staff |
| View/update own profile | D | D | A | A | Allowlisted fields only; no role/branch/status edits |
| Change own password | D | D | A | A | Current password required |
| Delete own account | D | D | D | D | Remove default Breeze self-deletion |
| List/view employee accounts | D | D | A | D | Minimize sensitive fields |
| Approve/activate/deactivate Staff | D | D | A | D | Revoke sessions on privilege or status change |
| Assign branch or role | D | D | A | D | No public privilege assignment; proposed guard against removing last active Admin |
| Create/update/deactivate branches | D | D | A | D | Preserve historical references |
| View branch details | D | D | A | S | Staff sees assigned branch only |
| Modify role definitions | D | D | D | D | Fixed roles seeded through controlled setup |
| Read audit logs | D | D | A | D | Sanitized, authorized read-only interface |
| Edit/delete audit logs | D | D | D | D | Append-only at application layer |

## 3. Master records and stock

| Action | Admin | Staff | Condition |
|---|---|---|---|
| View categories, measurement units, products | A | A | Relevant active catalog for Staff; historical references available in authorized transactions |
| View suppliers | A | A | Relevant supplier lookup for receiving; minimize contact data |
| Create/update categories, units, suppliers, products | A | D | Proposed conservative default pending team decision (MASTER-08) |
| Delete/deactivate eligible master records | A | D | Restrict referenced parents; prefer deactivation/soft deletion where supported |
| View branch stock and reorder levels | A | S | All branches for Admin; assigned branch for Staff |
| Initialize branch/product stock record | A | D | Zero quantity; unique branch/product pair |
| Update reorder level | A | D | Nonnegative, audited |
| Directly edit stock quantity or delete stock history | D | D | Only authorized posted movements change balances |
| Upload/update product image | A | D | Validated image, generated filename, safe storage |

## 4. Operational transactions

Every row below requires authentication, active account and valid resource authorization. Staff operations are limited to their own open shift in their assigned active branch. Admin oversight spans branches; Admin acting as an operator uses their own authorized shift. Admin approval/void actions on another user's eligible shift record the actual actor, not the shift owner.

| Action | Admin | Staff | Condition |
|---|---|---|---|
| Open own shift | A | S | One open shift per operator; Admin selects an active branch |
| View shifts/history | A | S | Staff own shifts only (proposed conservative scope) |
| Create/edit receiving draft | A | S | Own open shift; active supplier and products |
| Post receiving | A | S | Valid header/details; atomic stock increment |
| Delete eligible receiving draft | A | D | Never posted; audit deletion |
| Void posted receiving | A | D | Open shift; reason; reverse exactly once; no negative stock |
| Create/edit sale draft | A | S | Own open shift |
| Post sale | A | S | Server-authoritative prices, sufficient stock, atomic decrement |
| Delete eligible sale draft | A | D | Never posted; audit deletion |
| Void posted sale | A | D | Open shift; reason; reverse once; external refunds excluded |
| Create/edit inventory count draft | A | S | Own open shift; consistent expected stock snapshot |
| Complete count | A | S | No direct balance mutation; immutable completed count |
| Delete eligible count draft | A | D | No completed counts deleted |
| Propose adjustment | A | S | Positive quantity, direction and mandatory reason |
| Approve/post adjustment | A | D | Different actor from proposing operator; valid open shift and quantity |
| Reject adjustment | A | D | Reason recorded; preserve record |
| Void posted adjustment | A | D | Eligible open shift; reverse exactly once |
| Link corrective adjustment to count item | A | D | Atomic correction; unique link; matching product/branch and reviewed variance |
| Delete posted/voided/rejected movements | D | D | Preserve historical evidence |
| Modify closed shift or posted detail | D | D | Closed-period corrections outside initial scope |

## 5. Shift reconciliation

| Action | Admin | Staff | Condition |
|---|---|---|---|
| Submit reconciliation | A | S | Own shift only; server computes expected cash; explain nonzero variance |
| View reconciliation submissions/reviews | A | S | Own shift only for Staff |
| Review/approve/reject submission | A | D | Reviewer cannot be shift operator; one review per submission |
| Resubmit after rejection | A | S | Own shift; new immutable version |
| Close shift | A | D | Atomic consequence of approval; no unresolved drafts or adjustments; current snapshot valid |
| Edit/delete submitted reconciliation or review | D | D | Immutable history |

Proposed workflow: freeze operational posting while a final reconciliation is awaiting review; reject/unfreeze if changes are necessary; resubmit after correction. This choice needs team approval under RECON-07. Reviewers must not approve their own shift. For adjustment approval, the current ERD identifies the proposer through the shift operator only under the own-shift proposal rule; if delegated proposals are needed, revise the ERD before coding. An Admin operator needs another authorized Admin for reconciliation and adjustment approval; plan synthetic seed accounts accordingly.

## 6. Laravel enforcement contract

| Layer | Requirement | Owner |
|---|---|---|
| Authentication | Hash passwords, throttle login, regenerate sessions, invalidate logout | Duquesa |
| Account middleware | Reject inactive users and Staff without active branch; revoke stale sessions | Duquesa |
| Policies and scoped queries | Explicit action permissions and resource ownership; scope lists, searches, dropdowns, exports and dashboard aggregates | All members |
| Form requests | Validate input and authorize action; reject or ignore privilege fields | All members |
| Master records | Validate master data; prevent direct stock edits; protect image uploads | Cogtas |
| Transaction services | Recheck actor, branch, ownership and status inside transaction; lock rows consistently; idempotency and reversal checks | Barata |
| Audit service | Record actual actor, outcome, branch and request ID; sanitize sensitive values | Duquesa with all members |
| UI | Hide unauthorized actions for usability only; never substitute for server checks | All members |

Protected endpoints require auth plus active-account checks and appropriate resource policy. Guest endpoints retain CSRF and rate limiting where applicable. Use 403 for forbidden actions or consistent 404 for inaccessible resource identifiers; no cross-branch disclosure. Never trust hidden inputs, URL parameters, posted user IDs, prices or branch IDs. Resolve branch and actor on the server. Database constraints complement policies and do not replace authorization.

## 7. Acceptance tests

| ID | Scenario | Expected outcome |
|---|---|---|
| AC-01 | Guest requests protected endpoint directly | Redirect to login or 401 for JSON; no data |
| AC-02 | Registration sends Admin role, active flag or branch override | Inactive Staff only, or validation rejection |
| AC-03 | Pending/disabled Staff attempts login or uses prior session | Operational access denied |
| AC-04 | Staff guesses another branch's sale, stock or shift ID | 403/404; no disclosure or mutation |
| AC-05 | Staff requests Admin dashboard, account management or audit endpoint | Denied |
| AC-06 | Staff sends DELETE request for a master record or draft | Denied; record unchanged |
| AC-07 | User sends DELETE profile request | Denied or route absent; account preserved |
| AC-08 | Staff attempts direct stock edit or tampered sale price | Rejected or server price used; no unauthorized mutation |
| AC-09 | Staff tries to approve, reject or void restricted transaction | Denied; balance unchanged |
| AC-10 | Admin attempts to approve own reconciliation/adjustment | Denied |
| AC-11 | Admin attempts to edit posted record or close shift with pending items | Denied; history unchanged |
| AC-12 | Authorized Admin voids eligible movement twice | First succeeds; second cannot reverse again |
| AC-13 | Staff changes role or branch through profile update | Denied or ignored; privileges unchanged |
| AC-14 | Disabled branch receives new operational transaction | Denied |
| AC-15 | Audit record contains password, token or secret | Test fails; sanitize payload |
| AC-16 | Admin authorized cross-branch read | Allowed; correct authorized branch context |
| AC-17 | Staff lists/searches records or dashboard totals | Only authorized branch/own shift data |
| AC-18 | Account role or branch changes during existing session | Session invalidated; reauthorization required |

Use synthetic accounts and isolated test databases. Current 25 Breeze tests are baseline only; replace the self-deletion and unrestricted registration expectations when implementing these controls. Test both allowed and denied actions, including direct HTTP requests. No tests in this matrix have yet been executed against the custom authorization implementation.

## 8. Approval and open decisions

- Confirm Staff master-record edit restrictions, supplier lookup visibility, own-shift history scope, and Admin account management safeguards.
- Confirm reconciliation freeze workflow and adjustment proposer attribution; revise schema if delegated proposals are required.
- Confirm payment method enumeration, non-cash void policy, and eligibility of draft deletions.
- Confirm email verification policy, proposed 12-character password minimum, five login attempts/minute and 30-minute inactivity timeout; implement and test separately.
- Confirm instructor acceptance and ERD approval before treating this as final.

Approval: Duquesa / Cogtas / Barata / Instructor — pending.
