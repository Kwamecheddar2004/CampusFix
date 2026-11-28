# 10-Minute Live Demo & Presentation Script
## CampusFix – Campus Maintenance and IT Fault Reporting & Management System

**Target Duration:** 10 Minutes (8 min Presentation + Live Demo | 2 min Q&A)  
**Environment Setup (Before Starting):**
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Confirm `campusfix` database is imported (`database/campusfix.sql`).
3. Open browser tabs in advance:
   - Tab 1: `http://localhost/Campusfix-Campus%20Maintenance%20and%20IT%20Fault%20rEPORTING%20&%20Management%20System/`
   - Tab 2: `http://localhost/Campusfix-Campus%20Maintenance%20and%20IT%20Fault%20rEPORTING%20&%20Management%20System/tests/test_runner.php`
4. Keep demo credentials handy (also available as 1-click pills on `auth/login.php`):
   - **Student:** `emmanuel.stu@campusfix.edu` / `Student@123`
   - **Admin:** `admin@campusfix.edu` / `Admin@123`
   - **Technician:** `samuel.it@campusfix.edu` / `Tech@123`

---

## Slide & Demo Breakdown (10 Minutes)

### Part 1: Problem Statement & Solution Overview (0:00 – 1:30 | Member 1)
- **Slides 1–2 (Title & Problem):**
  - University campuses rely on fragmented paper registers, phone calls, and informal messages to report Wi-Fi outages, broken projectors, electrical hazards, and plumbing leaks.
  - Result: Lost complaints, slow turnaround, zero accountability, and no data on recurring building trouble spots.
- **Slide 3 (CampusFix Solution):**
  - Centralized 3-role web helpdesk (**Student/Reporter**, **Field Technician**, **System Administrator**) built with PHP 8.2, PDO/MySQL (3NF, 11 tables), and Bootstrap 5.3.

### Part 2: Architecture, Database & Security Design (1:30 – 3:00 | Member 2)
- **Slide 4 (System Architecture & ERD):**
  - Show 3-tier architecture (Presentation, PHP Application + Services, MySQL InnoDB).
  - Highlight key normalized tables: `users`, `tickets`, `ticket_images`, `ticket_assignments`, `ticket_status_history`, `ticket_comments`, `notifications`, `payments`, `activity_logs`.
- **Slide 5 (Security Guardrails):**
  - Bcrypt password hashing (`PASSWORD_BCRYPT`), 100% PDO prepared statements, per-session 64-char CSRF tokens, `htmlspecialchars()` XSS output encoding, MIME-sniffed image uploads, and RBAC (`require_role()` returning HTTP 403).

### Part 3: Live System Walkthrough (3:00 – 7:30)

#### Step A — Student Fault Reporting (3:00 – 4:15 | Member 3)
1. On Tab 1 (`index.php`), click **Sign In** and use the **Student** quick-login pill (`emmanuel.stu@campusfix.edu`).
2. Click **Report New Fault** (`student/report-fault.php`).
3. Demonstrate:
   - Selecting a **Category** (e.g., *Wi-Fi & Internet Connectivity*),
   - Cascading **Campus Building → Floor & Room** dropdown (`api/locations.php`),
   - **Severity** (`High`), title, description, and attaching a photo (`UploadService`).
4. Submit → Show generated unique tracking ID (`CF-2026-XXXX`), `Pending` status stepper, and Admin alert generated.

#### Step B — Admin Triage, Dispatch & Surcharge (4:15 – 5:30 | Member 5)
1. Sign out and log in as **Admin** (`admin@campusfix.edu`).
2. Open **Master Triage Desk** (`admin/all-tickets.php`), filter/locate the new `Pending` ticket, and click **Assign Tech** (`admin/assign-ticket.php`).
3. Assign to **Samuel Osei**, set priority to **High**, enter dispatch instructions, and submit → triggers in-app, email (`logs/mail_mock.log`), and SMS mock alert (`logs/sms_mock.log`).
4. Open `admin/ticket-details.php` and optionally demonstrate **Attach Material Surcharge** or **Paystack Payment** on `CF-2026-0003`.

#### Step C — Technician Field Execution & Resolution (5:30 – 6:30 | Member 4)
1. Log in as **Technician** (`samuel.it@campusfix.edu`).
2. Open the assigned work order (`technician/ticket-details.php`).
3. Click **Start Work (Mark In Progress)**, add an **Internal Staff Note** (hidden from student), then click **Mark as Resolved**, entering repair details (≥ 20 characters) and optional proof photo.

#### Step D — Student Confirmation, Payment Receipt & Analytics (6:30 – 7:30 | Member 3 & 5)
1. Log back in as **Student** (`emmanuel.stu@campusfix.edu`):
   - Show the **Notification Bell** unread alert in the navbar and click into the ticket.
   - Show **Confirm Fix & Close** with a 5-star satisfaction rating (and mention the 7-day **Reopen Ticket** option if unresolved).
   - Briefly show a printable **Paystack Official Receipt** (`student/receipt.php?ref=RCP-2026-0001`).
2. Switch to **Admin Analytics** (`admin/analytics.php`):
   - Highlight live Chart.js visualizations (Category Doughnut, Building Trouble Spots, Technician Workload, 7-Day Velocity), MTTR, SLA Breaches, and Recurring Problem Hotspots.

### Part 4: Quality Assurance, Automated Testing & Risk Register (7:30 – 8:30 | Member 1/2)
1. Switch to Tab 2 (`tests/test_runner.php`) and click **Re-run Test Suite** to show **15/15 Automated Assertions Passing** live in ~220 ms.
2. Summarize key mitigated risks from `documentation/11_RISK_REGISTER_AND_FUTURE_ROADMAP.md` (malicious uploads, RBAC escalation, SMTP/SMS downtime via Mock Mode).

### Part 5: Q&A (8:30 – 10:00 | Full Team)
- Prepared answers for common examiner questions:
  - *Why vanilla PHP + PDO?* Zero external runtime bloat, full control over prepared statements, runs natively on any university XAMPP/LAMP intranet.
  - *How do Email/SMS work without paid API keys?* `PHPMailerLite` and `SmsService` support live SMTP/API credentials via `admin/notification-settings.php` and fall back transparently to documented Mock Mode (`logs/mail_mock.log`, `logs/sms_mock.log`, `mock_delivered` DB status).
  - *How is security enforced?* Every state-changing POST/JSON call checks CSRF tokens; every portal checks `require_role()`; every query uses parameterized PDO statements.
