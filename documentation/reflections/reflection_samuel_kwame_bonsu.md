# Individual Reflection
## CampusFix – Campus Maintenance and IT Fault Reporting & Management System

**Student Name:** Samuel Kwame Bonsu  
**Student ID:** `[Insert Your Student ID]`  
**Project Role:** Project Lead — Architecture, Database, Security & Payment Integration (`Member 1`)  
**GitHub Account & Commits:** `@Kwamecheddar2004` (e.g., `91b30c1`, `6699c7e`, `c851d09`, `2e89621`)

---

### 1. My Contribution to CampusFix
As Project Lead, I designed the overall modular architecture of **CampusFix**, authored the foundational system specifications (`docs/SRS.md`, `docs/ERD.md`, `docs/PROJECT_PLAN_AND_SPRINTS.md`), and built the 11-table MySQL schema and seed script (`database/campusfix.sql`). On the backend, I implemented the PDO database connection wrapper (`config/database.php`), hardened session management, role-based access control (`includes/auth_guard.php`), CSRF token verification, and activity audit logging (`includes/functions.php`). I also integrated the Paystack surcharge workflow (`includes/PaymentService.php`, `api/payment.php`, `student/receipt.php`), wired multi-channel notifications (`includes/NotificationService.php`), added administrative CRUD modals and pagination, and expanded the automated test runner (`tests/test_runner.php`) to 15 passing assertions alongside live XAMPP verification.

### 2. Link to Course Unit 1: Software Engineering (`[Insert Unit Code]`)
This project directly applied core Software Engineering lifecycle practices from requirements elicitation through verification:
- **Requirements & Modeling:** Translating campus maintenance bottlenecks into an IEEE 830-compliant Software Requirements Specification (`docs/SRS.md`), Use Case/Sequence diagrams (`docs/USE_CASE_DIAGRAMS.md`), and an 8-week Agile sprint plan (`docs/PROJECT_PLAN_AND_SPRINTS.md`) prevented scope creep and kept ticket states (`Pending → Assigned → In Progress → Resolved → Closed / Reopened`) consistent across all three portals.
- **Quality Assurance & Risk Management:** Building an automated test suite (`tests/test_runner.php`), maintaining a formal Risk Register (`RSK-01` to `RSK-06`), and running live end-to-end integration tests against XAMPP uncovered real defects early—such as an `l.room_name` vs. `room_number` SQL mismatch in receipt generation and a PHP `Undefined array key` warning corrupting payment JSON responses.

### 3. Link to Course Unit 2: Database Systems & Web Application Security (`[Insert Unit Code]`)
CampusFix put relational database design and OWASP secure coding principles into practical production use:
- **Relational Normalization (3NF):** Designing `database/campusfix.sql` in Third Normal Form with InnoDB foreign-key constraints, cascading rules, and composite indexes eliminated redundant data across `users`, `tickets`, `ticket_assignments`, `ticket_status_history`, `payments`, and `notifications`.
- **Defense-in-Depth Security:** Enforcing `PASSWORD_BCRYPT` password hashing, 100% parameterized PDO prepared statements against SQL injection, 64-character per-session CSRF tokens on forms and JSON APIs, `htmlspecialchars()` XSS escaping, `finfo` MIME-type upload checks, and strict `require_role()` RBAC guards ensured every endpoint resists common web vulnerabilities.

### 4. Key Challenge & Lesson Learned
The biggest technical challenge was ensuring reliable cross-module integration as features evolved (such as migrating payment tables cleanly onto existing databases and syncing teammate contributions on GitHub). Implementing idempotent migration checks (`scripts/migrate.php`), a Mock Simulation Mode for offline SMTP/SMS grading, and disciplined `develop` → `main` Git workflows taught me how structured engineering practices turn a multi-user codebase into a maintainable, demo-ready system.
