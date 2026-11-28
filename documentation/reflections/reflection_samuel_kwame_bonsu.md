# Individual Reflection
## CampusFix – Campus Maintenance and IT Fault Reporting & Management System

**Student Name:** Samuel Kwame Bonsu  
**Student ID:** 5240100412  
**Project Role:** Project Lead — Architecture, Database, Security & Payment Integration (`Member 1`)  
**GitHub Account & Commits:** `@Kwamecheddar2004` (e.g., `91b30c1`, `6699c7e`, `c851d09`, `2e89621`)

---

### 1. My Contribution to CampusFix
As Project Lead, I designed the overall modular architecture of **CampusFix**, authored the foundational system specifications (`docs/SRS.md`, `docs/ERD.md`, `docs/PROJECT_PLAN_AND_SPRINTS.md`), and built the 11-table MySQL schema and seed script (`database/campusfix.sql`). On the backend, I implemented the PDO database connection wrapper (`config/database.php`), hardened session management, role-based access control (`includes/auth_guard.php`), CSRF token verification, and activity audit logging (`includes/functions.php`). I also integrated the Paystack surcharge workflow (`includes/PaymentService.php`, `api/payment.php`, `student/receipt.php`), wired multi-channel notifications (`includes/NotificationService.php`), added administrative CRUD modals and pagination, and expanded the automated test runner (`tests/test_runner.php`) to 15 passing assertions alongside live XAMPP verification.

### 2. Link to Course Unit 1: Software Engineering (`ICT353`)
This project directly applied core **Software Engineering** lifecycle practices from requirements engineering through verification and release:
- **Requirements, Architecture & Agile Delivery:** Translating campus maintenance bottlenecks into an IEEE 830-compliant Software Requirements Specification (`docs/SRS.md`), UML Use Case & Sequence diagrams (`docs/USE_CASE_DIAGRAMS.md`), Class/Activity models (`documentation/03_SYSTEM_ARCHITECTURE.md`), and an 8-week Agile sprint plan (`docs/PROJECT_PLAN_AND_SPRINTS.md`) kept all three user roles and ticket state transitions (`Pending → Assigned → In Progress → Resolved → Closed / Reopened`) consistent across `develop` and `main` branches.
- **Quality Assurance & Risk Management:** Designing structured test cases (`documentation/08_TEST_PLAN_AND_TEST_CASES.md`), building automated verification (`tests/test_runner.php`, 15 assertions), and maintaining a Risk Register (`RSK-01` to `RSK-06`) caught integration defects early—including an `l.room_name` vs. `room_number` SQL mismatch in receipt generation and a PHP warning corrupting payment JSON responses.

### 3. Link to Course Unit 2: Database Development and Implementation (`ICT241`)
CampusFix put relational **Database Development and Implementation** concepts directly into production practice:
- **Schema Design & Normalization (3NF):** Designing `database/campusfix.sql` in Third Normal Form across 11 InnoDB tables (`users`, `categories`, `campus_locations`, `tickets`, `ticket_images`, `ticket_assignments`, `ticket_status_history`, `ticket_comments`, `notifications`, `payments`, `activity_logs`, plus `system_settings`) with foreign-key constraints, cascading rules, and indexes eliminated data redundancy and maintained referential integrity.
- **Secure Data Access & Transactions:** Implementing PDO connections (`config/database.php`), 100% parameterized prepared statements against SQL injection, atomic database transactions (`beginTransaction()` / `commit()` / `rollBack()`) during fault submission and technician assignment, and idempotent schema migrations (`scripts/migrate.php`) ensured reliable multi-user data integrity.

### 4. Key Challenge & Lesson Learned
The biggest technical challenge was ensuring reliable cross-module integration as features evolved (such as migrating payment tables cleanly onto existing databases and syncing teammate contributions on GitHub). Implementing idempotent migration checks (`scripts/migrate.php`), a Mock Simulation Mode for offline SMTP/SMS grading, and disciplined `develop` → `main` Git workflows taught me how structured engineering practices turn a multi-user codebase into a maintainable, demo-ready system.
