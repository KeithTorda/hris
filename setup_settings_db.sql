CREATE TABLE IF NOT EXISTS govhr_pro.settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS govhr_pro.password_resets (
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX(email)
);

-- Insert default SMTP placeholders so the UI isn't empty
INSERT IGNORE INTO govhr_pro.settings (setting_key, setting_value) VALUES 
('smtp_host', 'smtp.gmail.com'),
('smtp_port', '587'),
('smtp_username', 'your_email@gmail.com'),
('smtp_password', ''),
('smtp_encryption', 'tls'),
('smtp_from_email', 'noreply@govhr.com'),
('smtp_from_name', 'GovHR System Admin');
