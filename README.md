## Final-Lara-Proj-GWLM1-Duquesa-Cogtas-Barata
# Multi-Branch Inventory and Sales Management System
IT 110 - GWLM1 - Final Project: Laravel Information Management System

Member 1: DUQUESA — Authentication, Dashboard and Administration

Member 2: COGTAS — Main Records Module

Member 3: BARATA — Transaction Module

==============================================================
## Multi-Branch Inventory and Sales Management System for 7-Eleven Convenience Store in Ampayon, Butuan City

## Project Description

The Multi-Branch Inventory and Sales Management System is a centralized, web-based application designed to streamline product management, supplier records, inventory monitoring, and sales transactions in a 24-hour convenience store environment.

Inspired by 7-Eleven Ampayon, Butuan City, the system adopts the **Perpetual Inventory Methodology**, enabling automatic stock updates whenever sales, stock receiving, and inventory adjustments are recorded. It maintains a centralized product catalog while supporting independent inventory balances and transaction records for multiple branches.

The application incorporates functional CRUD operations, role-based access control (Admin and Staff), operational dashboard analytics, and shift-based inventory and sales reconciliation to promote efficient, transparent, and accountable retail operations.

## Project Rationale

Convenience stores operating 24 hours a day require continuous inventory monitoring, accurate sales recording, and organized shift turnover. Manual recordkeeping and reconciliation, particularly during night shifts, may result in additional workload, recording discrepancies, delayed reporting, and difficulties in verifying inventory balances and sales collections.

To address these potential operational challenges, the proponents aim to develop a centralized information management system that digitalizes inventory and sales processes, reduces repetitive manual tasks, and facilitates transaction-based inventory monitoring. The system also seeks to improve operational transparency, sales liquidation, record traceability, data integrity, and employee accountability through authenticated and systematically recorded transactions.

Developed using Laravel, MySQL, Laravel Breeze, Blade, Eloquent ORM, JavaScript, and Chart.js, the project demonstrates the practical application of modern web development and relational database management in a realistic retail business environment.

## Security and Risk Management

The Multi-Branch Inventory and Sales Management System adopts a Security-by-Design approach to protect sensitive operational records, employee information, inventory balances, sales transactions, and shift-based financial reconciliation.

The system is designed around the principles of confidentiality, integrity, availability, accountability, least privilege, and separation of duties. Laravel Breeze authentication, secure password hashing, role-based authorization, branch-specific access restrictions, server-side validation, and protected application routes will be implemented to prevent unauthorized system access.

To maintain financial and inventory integrity, the application will utilize normalized relational database structures, foreign key constraints, atomic database transactions, row locking, transaction validation, and controlled record voiding. Posted transactions and approved reconciliation records will be protected against unauthorized modification, while significant operational activities will be recorded through an append-only audit trail.

The system will incorporate risk identification, assessment, mitigation, security testing, backup and recovery procedures, and incident response planning. Security considerations will be guided by OWASP application security recommendations and the applicable principles of Republic Act No. 10173, otherwise known as the Data Privacy Act of 2012.

These safeguards aim to support accurate inventory monitoring, transparent sales liquidation, operational accountability, reliable recordkeeping, and the protection of sensitive information within the proposed academic convenience store environment.

## Project Disclaimer

This system is an independent academic prototype developed in partial fulfillment of the requirements for IT 110 GWLM1. It draws business inspiration from 7-Eleven convenience store operations and functional inspiration from CHEUJUTECH. It is not officially affiliated with, commissioned by, or endorsed by either organization. Demonstration records are simulated unless otherwise authorized.

## Setup

Requirements: PHP 8.2 or higher, Composer, Node.js, and MySQL (XAMPP works).

1. Clone the repository and open the folder:
   ```
   git clone https://github.com/kdzyoda/Final-Lara-Proj-GWLM1-Duquesa-Cogtas-Barata.git
   cd Final-Lara-Proj-GWLM1-Duquesa-Cogtas-Barata
   ```
2. Install PHP packages:
   ```
   composer install
   ```
3. Copy the environment file (on Mac or Linux, use `cp`):
   ```
   copy .env.example .env
   ```
4. Create a MySQL database named `mbisms_db`. In `.env`, set `DB_USERNAME` and `DB_PASSWORD` to your MySQL account. The XAMPP default is username `root` with an empty password.
5. Generate the app key, then create and fill the tables:
   ```
   php artisan key:generate
   php artisan migrate --seed
   ```
6. Install and start the front end. Keep this terminal open:
   ```
   npm install
   npm run dev
   ```
7. In a second terminal, start the server:
   ```
   php artisan serve --port=8001
   ```
8. Open http://127.0.0.1:8001

## Default Login Accounts

These are demo accounts created by the seeder.

| Role | Email | Password |
|---|---|---|
| Admin | admin@inventorysales.test | password |
| Staff (Manager) | manager@inventorysales.test | password |
| Staff (Cashier) | cashier@inventorysales.test | password |

## Entity Relationship Diagram

![ERD](docs/database/ERD_v2.0.svg)

## Screenshots

### Login and Dashboard
![Login](docs/screenshots/01-login.png)
![Dashboard](docs/screenshots/02-dashboard.png)

### Main Records Module
![Products](docs/screenshots/03-products.png)
![Add product](docs/screenshots/04-add-product.png)
![Product details](docs/screenshots/05-product-details.png)
![Delete confirmation](docs/screenshots/06-delete-product.png)
![Categories](docs/screenshots/10-categories.png)
![Units](docs/screenshots/11-units.png)
![Suppliers](docs/screenshots/12-suppliers.png)
![Branch stock](docs/screenshots/13-branch-stock.png)

### Transaction Module
![Transactions](docs/screenshots/07-transactions.png)
![New transaction](docs/screenshots/08-new-transaction.png)
![Shifts](docs/screenshots/09-shifts.png)
