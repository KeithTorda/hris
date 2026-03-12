<?php

class SystemController extends Controller {
    private $auditLogModel;
    private $employeeModel;
    private $secretaryOfficeAssignmentModel;
    private $officeModel;
    
    public function __construct() {
        $this->auditLogModel = $this->model('AuditLog');
        $this->employeeModel = $this->model('Employee');
        $this->secretaryOfficeAssignmentModel = $this->model('SecretaryOfficeAssignment');
        $this->officeModel = $this->model('Office');
    }

    /**
     * Display the Audit Log Timeline
     */
    public function audit_log() {
        $logs = [];
        $startDate = $_GET['start_date'] ?? '';
        $endDate = $_GET['end_date'] ?? '';

        if (!empty($startDate) && !empty($endDate)) {
            try {
                $logs = $this->auditLogModel->filterLogs($startDate, $endDate);
            } catch (Exception $e) {}
        }

        $data = [
            'title' => 'System Audit Log',
            'active_menu' => 'audit-log',
            'logs' => $logs,
            'start_date' => $startDate,
            'end_date' => $endDate
        ];

        $this->view('system/audit_log', $data);
    }

    /**
     * Display Application Settings
     */
    public function settings() {
        $settings = $_SESSION['system_settings'] ?? [
            'agency' => 'GovHR PH',
            'acronym' => 'GOVHR',
            'head' => ($_SESSION['user_name'] ?? ''),
            'feature_websocket' => true,
            'feature_self_registration' => true,
            'maintenance_mode' => false
        ];

        // Fetch DB-driven settings like SMTP
        $db = Database::getInstance();
        $db->query("SELECT setting_key, setting_value FROM settings");
        $results = $db->resultSet();
        foreach ($results as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }

        $data = [
            'title' => 'System Settings',
            'active_menu' => 'settings',
            'settings' => $settings,
            'updated' => isset($_GET['updated'])
        ];

        $this->view('system/settings', $data);
    }

    /**
     * Display User Profile and Password Management
     */
    public function profile() {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $userRole = $_SESSION['user_role'] ?? '';
        
        $profileData = null;
        $assignedOffices = [];

        if ($userRole === 'client') {
            $profileData = $this->employeeModel->getProfileByUserId($userId);
        } elseif ($userRole === 'secretary') {
            $officeIds = $this->secretaryOfficeAssignmentModel->getOfficeIdsByUser($userId);
            if (!empty($officeIds)) {
                $assignedOffices = $this->officeModel->findByIds($officeIds);
            }
        }

        $data = [
            'title' => 'My Account Profile',
            'active_menu' => 'profile', // Not explicitly in sidebar, but good to have
            'updated' => isset($_GET['updated']),
            'error' => $_GET['error'] ?? null,
            'profile_data' => $profileData,
            'assigned_offices' => $assignedOffices
        ];

        $this->view('system/profile', $data);
    }

    public function update_settings() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('settings');
        }

        $settings = [
            'agency' => trim($_POST['agency'] ?? 'GovHR PH'),
            'acronym' => trim($_POST['acronym'] ?? 'GOVHR'),
            'head' => trim($_POST['head'] ?? ($_SESSION['user_name'] ?? '')),
            'feature_websocket' => isset($_POST['feature_websocket']),
            'feature_self_registration' => isset($_POST['feature_self_registration']),
            'maintenance_mode' => isset($_POST['maintenance_mode'])
        ];

        $_SESSION['system_settings'] = $settings;

        // Save DB-driven settings
        $dbSettings = [
            'smtp_host' => trim($_POST['smtp_host'] ?? ''),
            'smtp_port' => trim($_POST['smtp_port'] ?? ''),
            'smtp_username' => trim($_POST['smtp_username'] ?? ''),
            'smtp_password' => trim($_POST['smtp_password'] ?? ''),
            'smtp_encryption' => trim($_POST['smtp_encryption'] ?? ''),
            'smtp_from_email' => trim($_POST['smtp_from_email'] ?? ''),
            'smtp_from_name' => trim($_POST['smtp_from_name'] ?? '')
        ];

        $db = Database::getInstance();
        foreach ($dbSettings as $key => $value) {
            $db->query("INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value_update");
            $db->bind(':key', $key);
            $db->bind(':value', $value);
            $db->bind(':value_update', $value);
            $db->execute();
        }
        $this->auditLogModel->log(
            $_SESSION['user_id'] ?? null,
            'Updated system settings',
            'settings',
            null,
            null,
            json_encode($settings)
        );

        $this->redirect('settings?updated=1');
    }

    public function update_password() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('profile');
        }

        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect('login');
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $this->redirect('profile?error=missing_fields');
        }
        if ($newPassword !== $confirmPassword) {
            $this->redirect('profile?error=password_mismatch');
        }
        if (strlen($newPassword) < 8) {
            $this->redirect('profile?error=password_too_short');
        }

        $db = Database::getInstance();
        $db->query("SELECT password FROM users WHERE id = :id LIMIT 1");
        $db->bind(':id', $userId);
        $row = $db->single();

        if (!$row || !password_verify($currentPassword, $row->password)) {
            $this->redirect('profile?error=invalid_current_password');
        }

        $db->query("UPDATE users SET password = :password WHERE id = :id");
        $db->bind(':password', password_hash($newPassword, PASSWORD_BCRYPT));
        $db->bind(':id', $userId);
        $db->execute();

        $this->auditLogModel->log(
            $userId,
            'Updated own password',
            'users',
            $userId,
            null,
            null
        );

        $this->redirect('profile?updated=1');
    }
}
