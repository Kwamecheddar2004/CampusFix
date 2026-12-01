# Individual Reflection
## CampusFix – Campus Maintenance and IT Fault Reporting & Management System

**Student Name:** Jehoshaphat Mensah Polley  
**Student ID:** `[Student ID]`  
**Project Role:** `[Member # — e.g., Form Validation & Student/Frontend Support]`  
**GitHub Account & Commits:** `@[GitHubUsername]` (`jehoshaphatmensahpolley@gmail.com` — commit `006f316`)

---

### 1. My Contribution to CampusFix
As part of the **CampusFix** development team, I focused on strengthening input validation, data sanitization, and form reliability across user-submitted workflows:
- **Reusable Validation Library (`includes/validation.php`):** Implemented centralized PHP helper functions (`clean_input()`, `is_valid_email()`, `is_valid_phone()`, and `validate_fault_report()`) in commit `006f316` to standardize input handling before database operations.
- **Localized Format & Fault Rules:** Added strict Ghana phone number validation supporting `0XXXXXXXXX` and `+233XXXXXXXXX` formats, email format verification via `filter_var()`, minimum length checks for fault titles (5+ characters) and descriptions (10+ characters), and category allow-listing.
- **GitHub Collaboration & Integration:** Contributed via the shared GitHub repository workflow (`develop` / `main`), ensuring validation helpers integrated cleanly alongside the broader reporting and user-management modules.

### 2. Link to Course Unit 1: Software Engineering (`ICT353`)
Working on CampusFix reinforced core **Software Engineering** principles across specification, modular design, and verification:
- **Requirements-Driven Validation:** Translating functional requirements from `docs/SRS.md` into explicit server-side validation rules ensured malformed fault reports (such as empty titles, vague descriptions, or invalid categories) are rejected consistently with clear user-facing error messages.
- **Modularity & Maintainability:** Separating validation logic into `includes/validation.php` rather than duplicating checks inside individual views followed separation-of-concerns practices and aligned with the team's 8-week sprint structure (`docs/PROJECT_PLAN_AND_SPRINTS.md`) and QA verification (`documentation/08_TEST_PLAN_AND_TEST_CASES.md`).

### 3. Link to Course Unit 2: Database Development and Implementation (`ICT241`)
CampusFix also demonstrated how application-layer validation protects **Database Development and Implementation**:
- **Data Integrity Before Persistence:** Validating fields, lengths, and allowed categories before executing SQL queries complements the relational constraints, foreign keys, and Third Normal Form (3NF) schema defined in `database/campusfix.sql` and `docs/ERD.md`.
- **Defensive Input Handling:** Combining output encoding (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` in `clean_input()`) with strict input format validation helps prevent corrupt records, XSS payloads, and inconsistent contact details from entering the `users` and `tickets` tables.

### 4. Key Challenge & Lesson Learned
- **Challenge & Resolution:** One key challenge was keeping validation rules synchronized with evolving database schemas and categories (for example, aligning hardcoded validation category lists with dynamic categories stored in the `categories` table). Reviewing `database/campusfix.sql` and team commits showed the importance of keeping shared validation helpers aligned with database-driven lookup tables.
- **What I Would Improve Next:** Connecting `validate_fault_report()` directly to the `categories` table via PDO and adding automated assertions in `tests/test_runner.php` to verify every validation edge case automatically.
