# Individual Reflection (One-Page Template)
## CampusFix – Campus Maintenance and IT Fault Reporting & Management System

> **Instructions for Each Team Member:** Copy this template into your own file (e.g., `documentation/reflections/reflection_<yourname>.md` or export as a 1-page PDF), keep it concise (~400–550 words to fit cleanly on one page), replace the bracketed placeholders, and commit it from **your own GitHub account**.

---

**Student Name:** `[Full Name]`  
**Student ID:** `[Student ID]`  
**Project Role:** `[e.g., Member 3 — Student Module & Media Upload Specialist]`  
**GitHub Username / Commit(s):** `[e.g., @username — commit hash / PR]`

---

### 1. My Contribution to CampusFix
Describe the specific modules, files, and deliverables you designed, implemented, or tested during the 8-week sprints:
- `[File / feature 1, e.g., Implemented cascading building-room selection and multi-image validation in student/report-fault.php and includes/UploadService.php]`
- `[File / feature 2, e.g., Built ticket status tracking stepper, 7-day reopen rule, and automated QA test assertions]`
- `[Teamwork / Git workflow contribution, e.g., Reviewed pull requests on develop and resolved merge conflicts]`

### 2. Connection to Course Unit 1: `[Unit Code & Name — e.g., Software Engineering / Systems Analysis & Design]`
Explain how concepts from this unit shaped your work on CampusFix:
- **Requirements & Modeling:** Applying IEEE 830 specification writing (`docs/SRS.md`), Use Case & Sequence diagrams (`docs/USE_CASE_DIAGRAMS.md`), and Agile sprint planning (`docs/PROJECT_PLAN_AND_SPRINTS.md`) helped convert vague campus maintenance complaints into testable functional requirements (`FR-REPORT`, `FR-TRACK`, `FR-ADMIN`) and clear state-machine transitions (`Pending → Assigned → In Progress → Resolved → Closed`).
- **Verification & Risk Management:** Designing structured test cases (`documentation/08_TEST_PLAN_AND_TEST_CASES.md`), automated regression checks (`tests/test_runner.php`), and a risk register (`RSK-01` to `RSK-06`) caught integration defects early (such as SQL schema mismatches and JSON warning leaks) before final deployment.

### 3. Connection to Course Unit 2: `[Unit Code & Name — e.g., Database Systems / Web Application Security]`
Explain how concepts from a second course unit were applied in practice:
- **Relational Modeling / Security Engineering:** Applying Third Normal Form (3NF) normalization (`docs/ERD.md`, 11 InnoDB tables with foreign-key constraints and indexes in `database/campusfix.sql`) prevented data anomalies across tickets, assignments, status history, and payments.
- **Security Controls:** Implementing OWASP defensive practices—`PASSWORD_BCRYPT` hashing, parameterized PDO queries against SQL injection, 64-character CSRF tokens, `htmlspecialchars()` XSS output escaping, MIME-type inspection via `finfo`, and role-based access control (`require_role()`)—reinforced the security principles studied in lectures.

### 4. Key Challenge, Lesson Learned & Future Improvement
- **Challenge & Resolution:** `[Describe one concrete technical or coordination challenge you encountered—e.g., aligning team database migrations or coordinating feature merges between develop and main—and how you resolved it.]`
- **What I Would Improve Next:** `[e.g., Adding unit-level CI automation via GitHub Actions or QR-code asset tagging for lecture-room hardware.]`
