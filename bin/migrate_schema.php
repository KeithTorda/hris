<?php
/**
 * Non-destructive schema migration for govhr_pro.
 * - Uses CREATE TABLE IF NOT EXISTS
 * - Uses conditional ALTER TABLE for missing columns/enum updates
 * - Does NOT drop database/tables
 */

$host = 'localhost';
$user = 'root';
$pass = '';
$dbName = 'govhr_pro';

function out($message) {
    echo $message . PHP_EOL;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    out("Connected to `$dbName`.");

    $dbNameQuoted = $pdo->quote($dbName);

    $tableExists = function ($table) use ($pdo, $dbNameQuoted) {
        $sql = "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = $dbNameQuoted AND TABLE_NAME = :table";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':table' => $table]);
        return (int)$stmt->fetchColumn() > 0;
    };

    $columnExists = function ($table, $column) use ($pdo, $dbNameQuoted) {
        $sql = "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = $dbNameQuoted AND TABLE_NAME = :table AND COLUMN_NAME = :column";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':table' => $table, ':column' => $column]);
        return (int)$stmt->fetchColumn() > 0;
    };

    $exec = function ($sql, $label = null) use ($pdo) {
        $pdo->exec($sql);
        if ($label) {
            out("OK: $label");
        }
    };

    // Base extension tables required by latest code/spec
    $exec("
        CREATE TABLE IF NOT EXISTS secretary_office_assignment (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            office_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ", "ensure `secretary_office_assignment`");

    $exec("
        CREATE TABLE IF NOT EXISTS leave_credits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL UNIQUE,
            vacation_leave_balance DECIMAL(10,3) DEFAULT 0.000,
            sick_leave_balance DECIMAL(10,3) DEFAULT 0.000,
            last_computed_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ", "ensure `leave_credits`");

    $exec("
        CREATE TABLE IF NOT EXISTS service_record (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            month INT NOT NULL,
            year INT NOT NULL,
            days_present DECIMAL(5,2) DEFAULT 0.00,
            leave_without_pay DECIMAL(5,2) DEFAULT 0.00,
            computed_leave_earned DECIMAL(5,3) DEFAULT 0.000,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ", "ensure `service_record`");

    $exec("
        CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255),
            message TEXT,
            type VARCHAR(100),
            reference_id INT NULL,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ", "ensure `notifications`");

    $exec("
        CREATE TABLE IF NOT EXISTS audit_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            action VARCHAR(255) NOT NULL,
            table_name VARCHAR(100) NULL,
            record_id INT NULL,
            old_value TEXT NULL,
            new_value TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ", "ensure `audit_log`");

    $exec("
        CREATE TABLE IF NOT EXISTS salary_schedules (
            id INT AUTO_INCREMENT PRIMARY KEY,
            year INT NOT NULL,
            salary_grade INT NOT NULL,
            step TINYINT NOT NULL,
            basic_salary DECIMAL(12,2) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_salary_schedule (year, salary_grade, step)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ", "ensure `salary_schedules`");

    // Ensure leave_applications has expected status values used by code.
    if ($tableExists('leave_applications') && $columnExists('leave_applications', 'status')) {
        $exec("
            ALTER TABLE leave_applications
            MODIFY COLUMN status ENUM('pending','reviewed','approved','disapproved','cancelled','rejected')
            DEFAULT 'pending'
        ", "extend `leave_applications.status` enum");
    }

    if ($tableExists('leave_applications') && $columnExists('leave_applications', 'leave_type')) {
        $exec("
            ALTER TABLE leave_applications
            MODIFY COLUMN leave_type ENUM(
                'vacation',
                'mandatory_forced',
                'sick',
                'maternity',
                'paternity',
                'special_privilege',
                'solo_parent',
                'study',
                'vawc',
                'rehabilitation',
                'special_leave_benefits_for_women',
                'special_emergency',
                'adoption',
                'monetization',
                'terminal'
            ) NOT NULL
        ", "extend `leave_applications.leave_type` enum");
    }

    if ($tableExists('employees') && !$columnExists('employees', 'salary_step')) {
        $exec("
            ALTER TABLE employees
            ADD COLUMN salary_step TINYINT NOT NULL DEFAULT 1 AFTER position_id
        ", "add `employees.salary_step`");
    }

    // Ensure personal_data_sheet has expected status values including locked.
    if ($tableExists('personal_data_sheet') && $columnExists('personal_data_sheet', 'status')) {
        $exec("
            ALTER TABLE personal_data_sheet
            MODIFY COLUMN status ENUM('draft','submitted','verified','approved','locked')
            DEFAULT 'draft'
        ", "extend `personal_data_sheet.status` enum");
    }

    // Ensure leave_applications has hr_remarks column
    if ($tableExists('leave_applications') && !$columnExists('leave_applications', 'hr_remarks')) {
        $exec("
            ALTER TABLE leave_applications
            ADD COLUMN hr_remarks TEXT NULL
        ", "add `leave_applications.hr_remarks`");
    }

    // Ensure leave_ledger has remarks/reference_type/reference_id if older schema differs
    if ($tableExists('leave_ledger')) {
        if (!$columnExists('leave_ledger', 'reference_type')) {
            $exec("
                ALTER TABLE leave_ledger
                ADD COLUMN reference_type ENUM('accrual','application_deduction','monetization','initial_balance','adjustment') NOT NULL DEFAULT 'accrual'
            ", "add `leave_ledger.reference_type`");
        }
        if (!$columnExists('leave_ledger', 'reference_id')) {
            $exec("
                ALTER TABLE leave_ledger
                ADD COLUMN reference_id INT NULL
            ", "add `leave_ledger.reference_id`");
        }
        if (!$columnExists('leave_ledger', 'remarks')) {
            $exec("
                ALTER TABLE leave_ledger
                ADD COLUMN remarks VARCHAR(255) NULL
            ", "add `leave_ledger.remarks`");
        }
    }

    out("Migration complete. No data was dropped.");
} catch (PDOException $e) {
    out("MIGRATION FAILED: " . $e->getMessage());
    exit(1);
}
