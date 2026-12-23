# PeoplePulse — Employee Attendance and Performance Management System

A lightweight, role-based web application built with **PHP 8**, **SQLite (PDO)**, **HTML5**, **CSS3**, and **JavaScript** to manage employee directories, departments, daily attendance, leave workflows, performance appraisals, and goal tracking — with **zero external frameworks or database server setup required**.

Developed as an **MCA (3rd Semester) Mini Project** — Academic Session **2026–27**.

---

## Project Overview

Small organizations often manage daily attendance, leave applications, work targets, and employee appraisals across paper registers and disconnected spreadsheets. **PeoplePulse** consolidates these workflows into a single browser-based workspace with strict **Admin**, **Manager**, and **Employee** role separation, prepared SQL statements, CSRF protection on authenticated actions, and CSV attendance reporting.

---

## Key Features

| Role | Capabilities |
| :--- | :--- |
| **Administrator** | Manage departments & employees (with self-manager prevention), mark/edit attendance across the organization, approve/reject leaves, define performance criteria, create finalized 1–5 reviews, assign goals, export Attendance CSV reports, and view `/health.php` 9-table system diagnostics. |
| **Manager** | View direct reports (`WHERE manager_id = ?` enforced server-side), manage team attendance, review team leave requests, evaluate team performance, and monitor team goals. |
| **Employee** | View personal attendance & monthly attendance rate, submit leave requests with date-range validation, view finalized performance reviews, and update personal goal progress (auto-marks `Completed` at `100%`). |

### Security & Reliability
- Passwords hashed with `password_hash()` / verified with `password_verify()`
- Session fixation protection via `session_regenerate_id(true)`
- Constant-time CSRF validation (`hash_equals`) on authenticated POST forms
- Output escaping via `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`
- Parameterized PDO queries (`PRAGMA foreign_keys = ON`) with `UNIQUE`, `CHECK`, and cascade constraints
- Apache rules inside `Dockerfile` block direct HTTP access to `config/`, `database/`, `includes/`, `*.sqlite`, and `*.sql`

---

## Tech Stack

- **Backend:** PHP 8.2+ (tested on 8.5; containerized on `php:8.3-apache`)
- **Database:** Embedded SQLite (`pdo_sqlite`) — 9 normalized tables with 5 indexes
- **Frontend:** Responsive HTML5, CSS3, Vanilla JavaScript
- **Deployment:** Docker (`Dockerfile`) + Render Web Service (no Composer, Node.js, or MySQL required)

---

## Database Schema (9 Tables)

`departments` · `employees` · `users` · `attendance` · `leave_requests` · `performance_criteria` · `performance_reviews` · `performance_review_items` · `goals`

Schema (`database/schema.sql`) and initial demo data (`database/seed.php`) are applied **automatically** on first request by `config/database.php` whenever `database/database.sqlite` is missing or empty.

---

## Project Structure

```text
employee-attendance-system/
├── admin/              # Admin pages (employees, departments, attendance, leaves, criteria, performance, goals, reports)
├── manager/            # Manager pages (team, attendance, leaves, performance, goals)
├── employee/           # Employee pages (attendance, leaves, performance, goals)
├── config/
│   └── database.php    # Auto-initializing PDO SQLite connection + automatic seed trigger
├── database/
│   ├── schema.sql      # 9-table relational SQLite schema & indexes
│   └── seed.php        # Seeds departments, 3 employees, 3 users, 4 criteria & 2 sample goals
├── includes/
│   ├── auth.php        # Session, role guards (403), CSRF & escaping helpers
│   ├── header.php      # Role-aware sidebar navigation & flash alerts
│   └── footer.php
├── assets/             # Custom responsive CSS & JS
├── index.php           # Role-based dashboard KPIs
├── login.php           # Sign-in screen
├── logout.php          # Session termination
├── health.php          # Authenticated 9-table SQLite system check
├── Dockerfile          # php:8.3-apache container with internal-folder protection & dynamic $PORT
├── .dockerignore
├── render.yaml         # Render Blueprint configuration
├── .gitignore
└── README.md
```

---

## Demo Accounts

Automatically created on first run by `database/seed.php`:

| Role | Username | Password | Linked Employee / Scope |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@peoplepulse.local` | `Admin@123` | Organization-wide administration + `/health.php` |
| **Manager** | `manager@peoplepulse.local` | `Manager@123` | `EMP001 · Rahul Sharma` (direct reports `EMP002`, `EMP003`) |
| **Employee** | `employee@peoplepulse.local` | `Employee@123` | `EMP002 · Amit Verma` (self-service workspace) |

---

## Local Setup & Execution

### Prerequisites
- **PHP 8.2+** with `pdo_sqlite` extension enabled

### Run Locally
```bash
cd employee-attendance-system
php -S localhost:8000
```
Open `http://localhost:8000` in your browser and sign in using the demo accounts above.

---

## Cloud Deployment (Render — Single Service!)

Because PeoplePulse uses **embedded SQLite** with auto-initialization and zero external services, the entire app deploys as **one free Docker Web Service**:

1. Push this repository to GitHub (`database/*.sqlite` is gitignored and auto-created on first visit).
2. On [Render](https://render.com), click **New + → Web Service** and connect the repository.
3. Configure:
   - **Runtime / Language:** **`Docker`** *(auto-detects `Dockerfile`)*
   - **Root Directory:** *(leave blank)*
   - **Region:** Singapore
   - **Instance Type:** **Free**
4. Click **Deploy Web Service**. No environment variables or database provisioning required!

> **Free-Tier Note:** Render free tier sleeps after ~15 minutes of inactivity (30–60s wake-up) and uses ephemeral disk storage, so any records added during a demo reset on container restart and `seed.php` automatically restores the default accounts and sample dataset.

---

## Testing Summary

Verified end-to-end via an automated 16-case Python `unittest` suite against the live PHP + SQLite server (**16/16 passed in 1.938s**) covering admin login, wrong-password rejection, unauthenticated redirect (`302`), role-based `403` guards, tampered CSRF rejection, 9-table health check, department/employee CRUD, self-manager blocking, duplicate-date attendance upsert, leave date-range validation & approval workflow, transactional 1–5 review scoring, goal completion auto-sync, and attendance CSV export.

---

## Future Scope

- Automatic user login creation when adding a new employee in `/admin/employees.php`
- Half-day weighting (`0.5` credit) in monthly attendance rate calculation & CSRF token on `/login.php`
- Annual leave balance limits, holiday calendars, and email notifications
- Employee self check-in/check-out and downloadable PDF appraisal slips

---

## Academic Details

- **Student:** Anubhav Singh (Roll No. `2509960140018`)
- **Course:** Master of Computer Applications (MCA), 3rd Semester (`2025–2027` Batch)
- **Institution:** Techno Institute of Management Sciences, Lucknow (affiliated to AKTU, Lucknow)
- **Project Guide:** Er. Ashish Nigam, Associate Professor, Dept. of Computer Applications
- **Internship Organization:** ShiftPulse People Ops Pvt. Limited (`04-06-2026` to `16-07-2026`)
- **GitHub:** [@Anubhav4141](https://github.com/Anubhav4141)
