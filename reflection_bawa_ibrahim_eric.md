# Individual Project Reflection — CampusFix

* **Student Name:** Bawa Ibrahim Eric
* **Index / Student ID:** 5240100408
* **Project Title:** CampusFix — Campus Maintenance and IT Fault Reporting & Management System
* **Repository:** `Kwamecheddar2004/CampusFix`
* **Date:** December 2, 2026

---

## 1. Summary of My Contributions
During the development and finalization of **CampusFix**, I contributed to database schema design, system workflow verification, and documentation quality assurance:
* **Database Schema & Data Modeling:** Created the relational SQL schema (`database/schema.sql`) covering core tables (`users`, `locations`, `issues`, and `issue_logs`) with primary keys, foreign key constraints, status/priority enumerations, and seed records to support multi-role fault tracking.
* **System Requirements & Workflow Review:** Verified the end-to-end ticket lifecycle across Student/Reporter, Technician, and Administrator roles (`Pending` → `In Progress` → `Resolved` → `Closed`) to confirm alignment with the Software Requirements Specification (`docs/SRS.md`).
* **Testing & Version Control Hygiene:** Reviewed functional workflows and maintained clean, traceable GitHub commits on the main repository branch.

---

## 2. Linkage to Course Units

### Course Unit 1: ICT241 — Database Systems & Management
* **Third Normal Form (3NF) & Schema Design:** Separating user accounts, campus buildings/rooms, maintenance tickets, and status logs into normalized relational tables prevented data redundancy and update anomalies across the system.
* **Referential Integrity & Constraints:** Applying `FOREIGN KEY` rules (`ON DELETE CASCADE`, `ON DELETE SET NULL`, and `ON DELETE RESTRICT`) alongside `ENUM` domain constraints ensured consistent data relationships whenever tickets are assigned, updated, or audited.

### Course Unit 2: ICT353 — Web Technologies & Systems Analysis and Design
* **Multi-Tier Web Architecture & RBAC:** Structuring workflows around distinct user roles (Student, Field Technician, and System Administrator) demonstrated how session management, server-side validation, and role-based access control (RBAC) protect sensitive actions such as ticket dispatch and surcharge waivers.
* **Requirements Traceability & Verification:** Translating unstructured campus maintenance tracking into structured Entity-Relationship Diagrams (`docs/ERD.md`), Use Case Diagrams (`docs/USE_CASE_DIAGRAMS.md`), and repeatable test cases reinforced how formal systems analysis directly improves software reliability.

---

## 3. Challenges Faced & Key Takeaways
* **Challenge — Synchronizing Parallel Group Changes:** Coordinating database definitions, documentation updates, and commits across a five-member team required pulling the latest `main` branch before pushing changes so no teammate's work was overwritten.
* **Key Takeaway:** Building **CampusFix** demonstrated that dependable software relies equally on a well-normalized database foundation, layered security controls (prepared statements, password hashing, CSRF/XSS protection, and file MIME validation), and disciplined Git version control.
