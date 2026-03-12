# HR Pro – Government Human Resource & Leave Management System

![PHP](https://img.shields.io/badge/PHP-8.x-blue?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.x-orange?logo=mysql)
![XAMPP](https://img.shields.io/badge/XAMPP-Compatible-red?logo=apache)
![License](https://img.shields.io/badge/License-MIT-green)

> A full-stack Government Human Resource Management System that complies with **CSC Form 212 (Revised 2025)** and **Government Leave Rules (Omnibus Rules on Leave)**.

---

## 📋 Table of Contents

- [Features](#-features)
- [User Roles](#-user-roles)
- [Tech Stack](#-tech-stack)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
- [Database Setup](#-database-setup)
- [Project Structure](#-project-structure)
- [Leave Credit Engine](#-leave-credit-engine)
- [Security](#-security)
- [Reports](#-reports)

---

## ✨ Features

- 📄 **Digital CSC Form 212 (Personal Data Sheet)** — Full multi-section PDS with status flow
- 🏖️ **Leave Credit Engine** — Automated earn/deduct computation following government rules
- 📬 **Leave Application Workflow** — Employee → Secretary → Admin multi-step approval
- 📊 **Leave Ledger** — Immutable, auditable leave transaction history
- 🔔 **Notification System** — In-app & optional email notifications
- 🏢 **Office Structure Management** — Hierarchical Office → Division → Position
- 🛡️ **Audit Log** — Immutable system-wide action trail
- 📑 **Reports** — Monthly summaries, leave utilization, terminal leave computation

---

## 👥 User Roles

| Role | Access |
|------|--------|
| **Admin** | Full control — approve/disapprove leave, override credits, manage org structure, view audit logs, generate reports |
| **Secretary** | Review PDS, recommend leave applications, encode service records |
| **Client (Employee)** | Register, fill PDS, view leave credits, apply for leave, receive notifications |

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.x (Custom MVC Framework) |
| Database | MySQL 8.x |
| Email | PHPMailer |
| Server | Apache (XAMPP) |
| Frontend | HTML, CSS, JavaScript, Bootstrap |

---

## ⚙️ System Requirements

- PHP >= 8.0
- MySQL >= 8.0
- Apache (XAMPP recommended)
- Composer

---

## 🚀 Installation

```bash
# 1. Clone the repository
git clone https://github.com/KeithTorda/hris.git
cd hris

# 2. Install dependencies
composer install

# 3. Copy config and set database credentials
# Edit config/database.php with your DB details

# 4. Import the database (see Database Setup below)

# 5. Serve via XAMPP
# Place project in: C:/xampp/htdocs/core
# Access at: http://localhost/core
```

---

## 🗄 Database Setup

Import the following SQL files in order:

```bash
# Core schema (run this first)
mysql -u root -p govhr_pro < systemstructure.sql

# Leave ledger schema
mysql -u root -p govhr_pro < leave_ledgers_schema.sql

# Location data (provinces, cities)
mysql -u root -p govhr_pro < location.sql

# PDS supporting tables
mysql -u root -p govhr_pro < pds.sql

# Settings table
mysql -u root -p govhr_pro < setup_settings_db.sql
```

> **Database Name:** `govhr_pro`

---

## 📁 Project Structure

```
core/
├── app/
│   ├── controllers/        # Business logic controllers
│   ├── models/             # Database models
│   ├── middleware/         # Auth & role-based access
│   └── routes.php          # Application routing
├── core/                   # MVC framework core (Router, Controller, Model)
├── views/
│   ├── auth/               # Login, register
│   ├── dashboard/          # Role-based dashboards
│   ├── employees/          # Employee management & PDS
│   ├── leaves/             # Leave applications & ledger
│   ├── offices/            # Office/Division/Position management
│   ├── reports/            # Report generation
│   ├── service_records/    # Service record encoding
│   └── system/             # Audit log, settings
├── public/                 # Assets (CSS, JS, images)
├── config/                 # App & database configuration
└── helpers/                # Utility functions
```

---

## 📐 Leave Credit Engine

Follows the **Omnibus Rules on Leave (CSC):**

```
Leave Earned = Days Present ÷ 24

Full Month Service:
  Vacation Leave += 1.25 days
  Sick Leave     += 1.25 days
```

- Decimal precision up to **3 digits**
- **No negative balances** allowed
- Leave types supported: Vacation, Sick, Special Privilege, Mandatory, Maternity, Paternity, Solo Parent, Study, Emergency, Terminal, Monetization

---

## 🔐 Security

- Role-based middleware on all routes
- Login rate limiting
- Leave ledger is **deletion-protected** (immutable)
- Admin override requires written reason
- Audit log entries are **append-only**

---

## 📑 Reports

- Employee Leave Record
- Monthly Leave Summary
- Leave Utilization Report
- Terminal Leave Computation
- Printable CSC Leave Form

---

## 📄 License

This project is for academic and government institutional use.

---

*Built with ❤️ using PHP MVC — HR Pro HRIS*