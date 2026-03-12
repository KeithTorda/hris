HRPRO – Government Human Resource & Leave Management System
Complete Master Build Prompt for Anti-Gravity AI
Version: Production Ready
------------------------------------------------------------
1. SYSTEM OVERVIEW
Build a full-stack Government Human Resource Management System named 'HR Pro' that complies with CSC Form 212 (Revised 2025) and Government Leave Rules.
2. USER ROLES
ADMIN:
- Full system control
- Approve/disapprove leave
- Override leave credits with reason
- Manage offices, divisions, positions
- Generate reports
- View audit logs

SECRETARY:
- Review Personal Data Sheet
- Review Leave Applications
- Recommend approval/disapproval
- Encode service records
- Cannot override Admin decisions

CLIENT (EMPLOYEE):
- Register account
- Fill CSC Personal Data Sheet
- View leave credits
- Apply for leave
- Receive notifications

3. OFFICE STRUCTURE MODULE
Implement hierarchical structure:
Office → Division → Position

Offices must be managed by Admin.
Divisions must belong to Offices.
Positions must include salary grade.
Employees must be assigned to Office, Division, and Position.
No free-text office input allowed.
4. PERSONAL DATA SHEET (CSC FORM 212)
Digitize all sections:
- Personal Information
- Family Background
- Educational Background
- Work Experience
- Eligibility
- Training
- Other Information

Status flow: Draft → Submitted → Verified → Approved → Locked

5. LEAVE CREDIT ENGINE
Government Rule:
1 day Vacation Leave and 1 day Sick Leave per 24 days of actual service.

Formula:
Leave Earned = Days Present ÷ 24

If full month service:
Vacation Leave += 1.25
Sick Leave += 1.25

Decimal precision up to 3 digits.
No negative leave balances allowed.
6. LEAVE APPLICATION FLOW
Employee submits leave → System validates balance → Secretary review → Admin approval → Leave Ledger update → Notification sent

Statuses:
Pending
Reviewed
Approved
Disapproved
Cancelled
7. NOTIFICATION SYSTEM
Triggers:
- PDS approved/rejected
- Leave submitted
- Leave approved/disapproved
- Leave balance updated

Channels:
- In-app notification
- Optional email

Notifications must include Employee Name, Office, Division, Leave Type, Days Requested.
8. DATABASE SCHEMA (CORE TABLES)
USERS
EMPLOYEES
OFFICES
DIVISIONS
POSITIONS
PERSONAL_DATA_SHEET
LEAVE_CREDITS
SERVICE_RECORD
LEAVE_APPLICATION
LEAVE_LEDGER
NOTIFICATIONS
AUDIT_LOG

9. SECURITY REQUIREMENTS
- Role-based middleware
- Prevent ledger deletion
- Admin override requires reason
- Audit log immutable
- Login rate limiter

10. REPORTS
- Employee Leave Record
- Monthly Leave Summary
- Leave Utilization Report
- Terminal Leave Computation
- Printable CSC Leave Form

END OF MASTER BUILD PROMPT
This document is ready to be used inside Anti-Gravity AI for full system generation.



CREATE DATABASE IF NOT EXISTS govhr_pro;
USE govhr_pro;

-- =====================================
-- USERS
-- =====================================
CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('admin','secretary','client') NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================
-- OFFICES
-- =====================================
CREATE TABLE offices (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    office_name VARCHAR(150) NOT NULL,
    office_code VARCHAR(50),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- DIVISIONS
-- =====================================
CREATE TABLE divisions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    office_id BIGINT NOT NULL,
    division_name VARCHAR(150) NOT NULL,
    division_code VARCHAR(50),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE CASCADE
);

-- =====================================
-- POSITIONS
-- =====================================
CREATE TABLE positions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    position_title VARCHAR(150) NOT NULL,
    salary_grade INT,
    employment_type ENUM('permanent','contractual','job_order','casual') NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active'
);

-- =====================================
-- SECRETARY OFFICE ASSIGNMENT
-- =====================================
CREATE TABLE secretary_office_assignment (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    office_id BIGINT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE CASCADE
);

-- =====================================
-- EMPLOYEES
-- =====================================
CREATE TABLE employees (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    employee_no VARCHAR(50) UNIQUE,
    office_id BIGINT NOT NULL,
    division_id BIGINT NOT NULL,
    position_id BIGINT NOT NULL,
    date_hired DATE NOT NULL,
    employment_status ENUM('active','resigned','retired','terminated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (office_id) REFERENCES offices(id),
    FOREIGN KEY (division_id) REFERENCES divisions(id),
    FOREIGN KEY (position_id) REFERENCES positions(id)
);

-- =====================================
-- PERSONAL DATA SHEET (CSC FORM 212)
-- =====================================
CREATE TABLE personal_data_sheet (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT NOT NULL,
    surname VARCHAR(100),
    first_name VARCHAR(100),
    middle_name VARCHAR(100),
    name_extension VARCHAR(20),
    date_of_birth DATE,
    place_of_birth VARCHAR(255),
    sex ENUM('Male','Female'),
    civil_status ENUM('Single','Married','Widowed','Separated','Others'),
    citizenship VARCHAR(100),
    height DECIMAL(5,2),
    weight DECIMAL(5,2),
    blood_type ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-'),
    tin VARCHAR(50),
    philhealth VARCHAR(50),
    pagibig VARCHAR(50),
    philsys VARCHAR(50),
    residential_address TEXT,
    permanent_address TEXT,
    status ENUM('draft','submitted','verified','approved') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================
-- LEAVE CREDITS
-- =====================================
CREATE TABLE leave_credits (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT NOT NULL UNIQUE,
    vacation_leave_balance DECIMAL(10,3) DEFAULT 0.000,
    sick_leave_balance DECIMAL(10,3) DEFAULT 0.000,
    last_computed_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================
-- SERVICE RECORD (FOR LEAVE COMPUTATION)
-- =====================================
CREATE TABLE service_record (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    days_present DECIMAL(5,2) DEFAULT 0.00,
    leave_without_pay DECIMAL(5,2) DEFAULT 0.00,
    computed_leave_earned DECIMAL(5,3) DEFAULT 0.000,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================
-- LEAVE APPLICATION
-- =====================================
CREATE TABLE leave_application (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT NOT NULL,
    leave_type ENUM(
        'vacation',
        'sick',
        'special_privilege',
        'mandatory',
        'maternity',
        'paternity',
        'solo_parent',
        'study',
        'emergency',
        'terminal',
        'monetization'
    ) NOT NULL,
    from_date DATE NOT NULL,
    to_date DATE NOT NULL,
    days_requested DECIMAL(5,2),
    with_pay BOOLEAN DEFAULT TRUE,
    status ENUM('pending','reviewed','approved','disapproved','cancelled') DEFAULT 'pending',
    secretary_remark TEXT,
    admin_remark TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================
-- LEAVE LEDGER (IMMUTABLE HISTORY)
-- =====================================
CREATE TABLE leave_ledger (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    employee_id BIGINT NOT NULL,
    transaction_type ENUM('earn','deduct','adjust') NOT NULL,
    leave_type ENUM('vacation','sick') NOT NULL,
    days DECIMAL(5,3) NOT NULL,
    reference_id BIGINT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);

-- =====================================
-- NOTIFICATIONS
-- =====================================
CREATE TABLE notifications (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    title VARCHAR(255),
    message TEXT,
    type VARCHAR(100),
    reference_id BIGINT,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================================
-- AUDIT LOG (NO DELETE POLICY)
-- =====================================
CREATE TABLE audit_log (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT,
    action VARCHAR(255),
    table_name VARCHAR(100),
    record_id BIGINT,
    old_value TEXT,
    new_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);