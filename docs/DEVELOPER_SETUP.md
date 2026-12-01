# MBISMS — Developer Setup Guide

**Project:** Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City  
**Course:** IT 110 — GWLM1 Laravel Final Project  
**Status:** Academic development foundation; not a production deployment or an official 7-Eleven system.  
**Baseline:** December 1, 2026

## 1. Team and responsibilities

| Member | Branch | Responsibilities |
|---|---|---|
| DUQUESA (Member 1 / Leader) | `dev-member1-Duquesa` | Authentication, administration, dashboard, security and integration |
| COGTAS (Member 2) | `dev-member2-Cogtas` | Main records: categories, measurement units, suppliers, products and branch stocks |
| BARATA (Member 3) | `dev-member3-Barata` | Shifts, receiving, sales, inventory counts, adjustments and reconciliation |

Repository: https://github.com/kdzyoda/Final-Lara-Proj-GWLM1-Duquesa-Cogtas-Barata

## 2. Development environment

The following versions were successfully tested on the group leader's Windows machine. Other compatible, supported patch versions may be used after verification.

| Component | Tested baseline |
|---|---|
| PHP | 8.4.28, Windows x64 NTS |
| Composer | 2.8.12 |
| Laravel | 12.74.0 (from composer.lock) |
| Laravel Breeze | 2.4.2, Blade stack |
| Node.js | 26.13.0 |
| npm | 11.20.0 |
| Vite | 7.3.8 (from package-lock.json) |
| MySQL Server | 8.0.46 |
| MySQL Workbench | 8.0 |
| Git | 2.56.1 for Windows |
| Editor | Visual Studio Code |

Official installation sources: [PHP for Windows](https://windows.php.net/download/), [Composer](https://getcomposer.org/download/), [Node.js](https://nodejs.org/en/download), [MySQL](https://dev.mysql.com/downloads/), [Git](https://git-scm.com/downloads), [VS Code](https://code.visualstudio.com/).

MySQL Workbench is a client; a running MySQL Server is also required. Laravel Sail and Docker are not required for our native Windows setup. Do not reinstall working tools solely to match exact patch numbers.

### PHP setup (only if needed)

For a new native PHP installation, select a supported PHP 8.4 x64 Non Thread Safe ZIP from the official source. Verify its published SHA-256 checksum before extracting. Install the required Microsoft Visual C++ redistributable if PHP cannot start. An example location is `C:\php84`. Copy `php.ini-development` to `php.ini` if no configuration exists. Set `extension_dir = "C:\php84\ext"` and enable the following extensions once, without duplicate entries:

```ini
extension=curl
extension=fileinfo
extension=gd
extension=intl
extension=mbstring
extension=mysqli
extension=openssl
extension=pdo_mysql
extension=pdo_sqlite
extension=sqlite3
extension=zip
```

Adjust the extension directory to your actual installation. Add the PHP directory to Windows PATH, ahead of older PHP entries where possible, then reopen PowerShell and VS Code. Do not mix DLLs from incompatible PHP builds. Herd Lite can be retained as a fallback but its bundled CLI may lack `intl`.

```powershell
(Get-Command php).Source
php -v
php --ini
php -m
composer -V
node -v
npm -v
git --version
```

Confirm Composer uses the intended PHP executable. No PHP startup warnings should appear.

## 3. Accept invitations and clone the approved foundation

Accept the GitHub collaborator invitation first. **Wait until the foundation pull request has been reviewed and merged into `main` before branching for module development.** If you already cloned the repository, do not clone it again; fetch and update it instead.

```powershell
cd "$HOME\Desktop"
git clone https://github.com/kdzyoda/Final-Lara-Proj-GWLM1-Duquesa-Cogtas-Barata.git
cd Final-Lara-Proj-GWLM1-Duquesa-Cogtas-Barata
git switch main
git pull --ff-only origin main
code .
```

Configure your own Git identity if it is not already correct, using your own name and GitHub-verified email or GitHub no-reply email:

```powershell
git config user.name "YOUR_NAME"
git config user.email "YOUR_GITHUB_EMAIL"
```

Create only your assigned branch if it does not already exist locally or remotely.

COGTAS:

```powershell
git switch -c dev-member2-Cogtas
git push -u origin dev-member2-Cogtas
```

BARATA:

```powershell
git switch -c dev-member3-Barata
git push -u origin dev-member3-Barata
```

If your branch already exists remotely, fetch and switch to that branch rather than creating another one. Verify with `git branch -a` and `git status`.

## 4. Create an independent local MySQL database

Each member uses their own MySQL instance and password. Never share a real database or root credentials for routine development. In Workbench, connect as a local database administrator and execute the following once. Replace the password placeholder with your own unique strong password; do not commit this SQL with a real password. If the account already exists, verify its grants rather than blindly recreating it.

```sql
CREATE DATABASE IF NOT EXISTS mbisms_db
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER 'mbisms_app'@'localhost'
IDENTIFIED BY 'REPLACE_WITH_YOUR_PRIVATE_PASSWORD';

GRANT SELECT, INSERT, UPDATE, DELETE,
CREATE, ALTER, DROP, INDEX, REFERENCES
ON mbisms_db.* TO 'mbisms_app'@'localhost';

SHOW GRANTS FOR 'mbisms_app'@'localhost';
```

These privileges are scoped to the local development database and include migration privileges. They are not a production runtime privilege policy. A production deployment would require separate migration and runtime accounts, secret management and additional controls.

## 5. Install the shared dependencies and configure Laravel

From the repository root, on your assigned branch:

```powershell
composer install
npm ci
```

Use the committed lock files. Do not run `composer create-project`, `breeze:install`, or uncoordinated dependency updates on the shared foundation. If dependency installation fails, report the exact error to the leader.

Create `.env` only if it is absent:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
code .env
```

Set the following values in your private `.env` file, retaining the other settings:

```dotenv
APP_NAME="MBISMS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8001
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mbisms_db
DB_USERNAME=mbisms_app
DB_PASSWORD="YOUR_PRIVATE_PASSWORD"
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
```

Use your actual password, with appropriate dotenv escaping if needed. Generate an application key only if `APP_KEY` is absent or empty. Never overwrite an existing working key.

```powershell
php artisan key:generate
```

Then run:

```powershell
php artisan config:clear
php artisan migrate
npm run build
php artisan db:show
php artisan migrate:status
```

At the original foundation baseline, three migrations should be marked `Ran` and nine tables should exist: `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, and `migrations`. Later approved migrations will add tables. Do not manually create the 19 application entities or run `migrate:fresh` against a database containing data you need.

## 6. Verify and run

Before running automated tests, inspect `phpunit.xml` and ensure the test environment uses isolated SQLite `:memory:` or a separately configured disposable test database, never your regular or production database. Laravel's `RefreshDatabase` tests can reset tables.

```powershell
composer check-platform-reqs
composer audit
npm audit
php artisan test
php artisan serve --host=127.0.0.1 --port=8001
```

Open http://127.0.0.1:8001/login and http://127.0.0.1:8001/register. An unauthenticated visit to `/dashboard` should redirect to login. The original baseline passed 25 tests with 61 assertions and reported zero known dependency advisories. Later tests and audits may differ; investigate failures before proceeding. Default tests are not proof of MySQL transaction integrity or custom authorization. Do not expose the default Breeze application to public traffic. Use only synthetic test accounts and data.

## 7. Git collaboration rules

- Work only on your assigned branch; never push directly to `main`.
- Coordinate changes to shared routes, layouts, migrations, factories, seeders and configuration.
- Before starting new work, fetch remote changes and integrate the current `main` into your clean development branch: `git fetch origin`, then `git merge origin/main`. Resolve conflicts with the relevant owner; do not force-push shared history.
- Make at least ten meaningful commits per member as required by the instructor. Commit genuine, tested changes with descriptive messages.
- Stage only relevant files. Inspect the staged changes before committing.

```powershell
git status --short
git add path/to/changed-file
git --no-pager diff --cached
git ls-files -- .env vendor/ node_modules/ database/database.sqlite public/build/
git commit -m "Describe the actual implemented change"
git push
```

The `git ls-files` command should return no output. Also check for other secret files and credentials in staged changes. Keep `composer.lock` and `package-lock.json` tracked; do not commit generated dependencies, builds, private environment files or local database contents.

Open a pull request from your development branch to `main`, describe the changes and test evidence, and request peer review. The leader coordinates merge order and integration. Prefer merge commits rather than squashing if the instructor needs individual commit history visible in `main`. Do not delete long-lived member branches automatically. The team should enforce PR review and branch protection where repository settings support them.

## 8. Week 2 implementation dependencies

The proposed ERD v2.0 has 19 application entities, subject to instructor and team approval. The existing `users` table is one of them. No business migration should begin until the team agrees on table names, foreign keys, column types and migration order.

| Owner | Entities |
|---|---|
| DUQUESA (4) | roles, branches, users, audit_logs |
| COGTAS (5) | categories, measurement_units, suppliers, products, branch_stocks |
| BARATA (10) | shifts, stock_receivings, stock_receiving_items, sales, sale_items, stock_adjustments, inventory_counts, inventory_count_items, shift_reconciliations, reconciliation_reviews |

Implementation order: administration base (roles, branches, user changes); independent master tables; products and branch stocks; shifts; transaction headers and items; adjustments and counts; reconciliation and reviews. Audit logs may follow the administration base. Coordinate timestamped migrations so referenced tables exist before foreign keys are created. Link inventory count items to adjustments only after both dependencies are available. Do not edit already-shared migrations without team agreement; use corrective migrations as needed. Use Eloquent, server-side validation, seeders with synthetic data, and database constraints consistent with the approved design.

## 9. Security requirements and troubleshooting

- `.env.example` must contain blank `APP_KEY` and `DB_PASSWORD`; `.env` stays local. Never share passwords, keys, real employee records or transaction data in Git or screenshots.
- Default Breeze registration and account self-deletion are scaffolding, not our final rules. Staff registration must default to inactive pending Admin approval; no self-assigned Admin roles; enforce branch authorization and Admin-only deletion/deactivation policies on the server.
- Use transactional posting, safe reversal, immutable historical records, validated quantities and audit events as defined in the approved business rules. These controls are still pending implementation.
- Missing application key: check private `.env`, restore the original key if available, or generate once for a fresh local setup; clear configuration cache.
- Missing `intl`: check `php --ini`, `php -m`, extension directory and compatible DLL availability. Use a complete supported PHP installation rather than unofficial DLLs.
- MySQL command not recognized: verify server connectivity through Workbench; CLI PATH is optional for Laravel. If Laravel cannot connect, check host, port, service, credentials and grants.
- Git output shows `(END)`: press `q`, or use `git --no-pager` for inspection commands.
- Dependency advisories: report and resolve them collaboratively; do not disable audits or run forced fixes blindly. The foundation removed unnecessary Laravel Sail after a vulnerable transitive dependency was reported.
- npm install-script warnings: inspect the package and warning; do not indiscriminately approve scripts. The leader's baseline compiled successfully despite an esbuild warning.
- Windows path contains spaces: quote paths in PowerShell.

## 10. Onboarding acceptance checklist

- [ ] GitHub invitation accepted and personal identity configured.
- [ ] Reviewed foundation merged to main, then assigned development branch created.
- [ ] PHP and required extensions verified; Composer uses correct PHP.
- [ ] MySQL Server reachable; dedicated database and local user configured.
- [ ] Dependencies installed from lock files.
- [ ] Private environment file configured; application key generated once.
- [ ] Migrations and frontend build successful.
- [ ] Isolated automated tests and dependency audits checked.
- [ ] Login page accessible; guest dashboard redirect verified.
- [ ] No secrets or generated files tracked.
- [ ] Module ownership and migration order agreed with the team.
- [ ] Send the leader sanitized verification outputs; do not send `.env` contents.

**Release gate:** This guide establishes the local development foundation only. Custom RBAC, account approval, branch isolation, inventory and sales integrity, reconciliation, production security and instructor ERD approval remain separate deliverables.
