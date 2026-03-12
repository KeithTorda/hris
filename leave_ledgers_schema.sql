CREATE TABLE IF NOT EXISTS leave_ledgers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    year INT NOT NULL,
    month INT NOT NULL,
    
    vl_earned DECIMAL(10,3) DEFAULT 0.000,
    vl_used_pay DECIMAL(10,3) DEFAULT 0.000,
    vl_used_nopay DECIMAL(10,3) DEFAULT 0.000,
    vl_balance DECIMAL(10,3) DEFAULT 0.000,
    
    sl_earned DECIMAL(10,3) DEFAULT 0.000,
    sl_used_pay DECIMAL(10,3) DEFAULT 0.000,
    sl_used_nopay DECIMAL(10,3) DEFAULT 0.000,
    sl_balance DECIMAL(10,3) DEFAULT 0.000,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    UNIQUE KEY uq_emp_year_month (employee_id, year, month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
