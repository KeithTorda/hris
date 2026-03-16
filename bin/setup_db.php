<?php
/**
 * Database Setup Script
 * Creates the `govhr_pro` database and all required tables
 * based on the systemstructure.md definitions.
 */

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // 1. Connect without DB selected to create it
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server successfully.\n";

    // 2. Refresh the Database cleanly
    $dbName = 'govhr_pro';
    $pdo->exec("DROP DATABASE IF EXISTS `$dbName`");
    $pdo->exec("CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database `$dbName` recreated freshly.\n";
    
    // 3. Select the Database
    $pdo->exec("USE `$dbName`");

    // 4. Create Tables
    $queries = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('superadmin', 'admin', 'secretary', 'client') NOT NULL DEFAULT 'client',
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",

        "CREATE TABLE IF NOT EXISTS offices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            office_name VARCHAR(150) NOT NULL,
            office_code VARCHAR(50) UNIQUE NOT NULL,
            office_head_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",

        "CREATE TABLE IF NOT EXISTS divisions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            office_id INT NOT NULL,
            division_name VARCHAR(150) NOT NULL,
            division_code VARCHAR(50) NOT NULL,
            division_chief_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS positions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            position_title VARCHAR(150) NOT NULL,
            item_number VARCHAR(100) UNIQUE,
            salary_grade INT NOT NULL,
            employment_type ENUM('permanent', 'contractual', 'casual', 'job_order') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",

        "CREATE TABLE IF NOT EXISTS secretary_office_assignment (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            office_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS employees (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNIQUE NOT NULL,
            employee_no VARCHAR(50) UNIQUE NOT NULL,
            office_id INT,
            division_id INT,
            position_id INT,
            salary_step TINYINT NOT NULL DEFAULT 1,
            employment_status ENUM('active', 'resigned', 'retired', 'terminated') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE SET NULL,
            FOREIGN KEY (division_id) REFERENCES divisions(id) ON DELETE SET NULL,
            FOREIGN KEY (position_id) REFERENCES positions(id) ON DELETE SET NULL
        )",

        "CREATE TABLE IF NOT EXISTS personal_data_sheet (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT UNIQUE NOT NULL,
            -- I. Personal Information
            surname VARCHAR(100) NOT NULL,
            first_name VARCHAR(100) NOT NULL,
            middle_name VARCHAR(100),
            name_extension VARCHAR(20),
            date_of_birth DATE NOT NULL,
            place_of_birth VARCHAR(255),
            sex ENUM('Male', 'Female') NOT NULL,
            civil_status ENUM('Single', 'Married', 'Widowed', 'Separated', 'Others') NOT NULL,
            height VARCHAR(50),
            weight VARCHAR(50),
            blood_type VARCHAR(10),
            gsis VARCHAR(50),
            pagibig VARCHAR(50),
            philsys VARCHAR(50),
            philhealth VARCHAR(50),
            sss VARCHAR(50),
            tin VARCHAR(50),
            agency_employee_no VARCHAR(50),
            citizenship VARCHAR(50),
            residential_address TEXT,
            permanent_address TEXT,
            telephone_no VARCHAR(50),
            mobile_no VARCHAR(50),
            email_address VARCHAR(150),
            -- II. Family Background
            spouse_surname VARCHAR(100),
            spouse_first_name VARCHAR(100),
            spouse_middle_name VARCHAR(100),
            father_surname VARCHAR(100),
            father_first_name VARCHAR(100),
            father_middle_name VARCHAR(100),
            mother_maiden_name VARCHAR(100),
            mother_first_name VARCHAR(100),
            mother_middle_name VARCHAR(100),
            -- Step 3: Educational Background
            elem_school_name VARCHAR(255),
            elem_degree_course VARCHAR(255),
            elem_year_graduated VARCHAR(4),
            sec_school_name VARCHAR(255),
            sec_degree_course VARCHAR(255),
            sec_year_graduated VARCHAR(4),
            coll_school_name VARCHAR(255),
            coll_degree_course VARCHAR(255),
            coll_year_graduated VARCHAR(4),
            -- Step 6: Questionnaire Answers
            q34_a ENUM('Yes', 'No'), q34_b ENUM('Yes', 'No'), q34_b_details TEXT,
            q35_a ENUM('Yes', 'No'), q35_a_details TEXT, q35_b ENUM('Yes', 'No'), q35_b_details TEXT,
            q36 ENUM('Yes', 'No'), q36_details TEXT,
            q37 ENUM('Yes', 'No'), q37_details TEXT,
            q38_a ENUM('Yes', 'No'), q38_a_details TEXT, q38_b ENUM('Yes', 'No'), q38_b_details TEXT,
            q39 ENUM('Yes', 'No'), q39_details TEXT,
            q40_a ENUM('Yes', 'No'), q40_a_details TEXT, q40_b ENUM('Yes', 'No'), q40_b_details TEXT, q40_c ENUM('Yes', 'No'), q40_c_details TEXT,
            -- Step 6: References & ID Info
            gov_id_type VARCHAR(100),
            gov_id_no VARCHAR(100),
            gov_id_issuance DATE,
            -- Workflow Status
            status ENUM('draft', 'submitted', 'verified', 'approved', 'locked') DEFAULT 'draft',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS leave_applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            leave_type ENUM('vacation', 'mandatory_forced', 'sick', 'maternity', 'paternity', 'special_privilege', 'solo_parent', 'study', 'vawc', 'rehabilitation', 'special_leave_benefits_for_women', 'special_emergency', 'adoption', 'monetization', 'terminal') NOT NULL,
            specific_details TEXT, -- To distinguish 'within ph' vs 'abroad' or 'in hospital' vs 'out patient'
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            working_days_applied DECIMAL(5,2) NOT NULL,
            commutation ENUM('not_requested', 'requested') DEFAULT 'not_requested',
            status ENUM('pending', 'reviewed', 'approved', 'disapproved', 'cancelled') DEFAULT 'pending',
            hr_remarks TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS leave_ledger (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            transaction_date DATE NOT NULL,
            reference_type ENUM('accrual', 'application_deduction', 'monetization', 'initial_balance', 'adjustment') NOT NULL,
            reference_id INT NULL, -- E.g., The leave_application id
            leave_type ENUM('vacation', 'sick', 'special_privilege', 'forced') NOT NULL,
            earned DECIMAL(8,3) DEFAULT 0,
            deducted DECIMAL(8,3) DEFAULT 0,
            balance DECIMAL(8,3) NOT NULL,
            remarks VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS pds_civil_service (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            career_service VARCHAR(200) NOT NULL,
            rating DECIMAL(5,2),
            date_of_examination DATE,
            place_of_examination VARCHAR(200),
            license_number VARCHAR(100),
            license_date DATE,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS pds_work_experience (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            date_from DATE NOT NULL,
            date_to DATE,
            position_title VARCHAR(200) NOT NULL,
            department_agency VARCHAR(200) NOT NULL,
            monthly_salary DECIMAL(10,2),
            salary_grade VARCHAR(20),
            appointment_status VARCHAR(100),
            gov_service ENUM('Yes', 'No'),
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS pds_voluntary_work (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            organization_name VARCHAR(200) NOT NULL,
            organization_address TEXT,
            date_from DATE NOT NULL,
            date_to DATE,
            hours INT,
            position VARCHAR(200),
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS pds_learning_development (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            date_from DATE NOT NULL,
            date_to DATE,
            hours INT,
            type_of_ld VARCHAR(100),
            conducted_by VARCHAR(200),
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS leave_credits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL UNIQUE,
            vacation_leave_balance DECIMAL(10,3) DEFAULT 0.000,
            sick_leave_balance DECIMAL(10,3) DEFAULT 0.000,
            last_computed_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS salary_schedules (
            id INT AUTO_INCREMENT PRIMARY KEY,
            year INT NOT NULL,
            salary_grade INT NOT NULL,
            step TINYINT NOT NULL,
            basic_salary DECIMAL(12,2) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_salary_schedule (year, salary_grade, step)
        )",

        "CREATE TABLE IF NOT EXISTS service_record (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            month INT NOT NULL,
            year INT NOT NULL,
            days_present DECIMAL(5,2) DEFAULT 0.00,
            leave_without_pay DECIMAL(5,2) DEFAULT 0.00,
            computed_leave_earned DECIMAL(5,3) DEFAULT 0.000,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255),
            message TEXT,
            type VARCHAR(100),
            reference_id INT NULL,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )",

        "CREATE TABLE IF NOT EXISTS audit_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            action VARCHAR(255) NOT NULL,
            table_name VARCHAR(100) NULL,
            record_id INT NULL,
            old_value TEXT NULL,
            new_value TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )"
    ];

    foreach ($queries as $query) {
        $pdo->exec($query);
        echo "Table executed successfully.\n";
    }

    echo "\nAll database structures created successfully!\n";

    // 5. Seed a default Admin User
    $adminEmail = 'admin@hrpro.gov.ph';
    $password = password_hash('password123', PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    $userRow = $stmt->fetch();
    
    if (!$userRow) {
        $pdo->exec("INSERT INTO users (email, password, role) VALUES ('$adminEmail', '$password', 'admin')");
        echo "Default admin user created: admin@hrpro.gov.ph / password123\n";
    } else {
        echo "Default admin already exists.\n";
    }

} catch (PDOException $e) {
    die("DB SETUP FAILED: " . $e->getMessage() . "\n");
}
