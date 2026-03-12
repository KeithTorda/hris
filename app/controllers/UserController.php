<?php

class UserController extends Controller {
    private $db;
    private $auditLogModel;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->auditLogModel = $this->model('AuditLog');
    }

    /**
     * Display the User Management Roster
     */
    public function index() {
        // Fetch all users except superadmin (or maybe include superadmin if they are one, but usually hide from regular admins to prevent lockout)
        $sql = "SELECT id, email, role, status, created_at FROM users ORDER BY created_at DESC";
        $this->db->query($sql);
        $users = $this->db->resultSet();

        $data = [
            'title' => 'User Management',
            'active_menu' => 'users',
            'users' => $users,
            'status' => $_GET['status'] ?? null,
            'message' => $_GET['message'] ?? null
        ];

        $this->view('users/index', $data);
    }

    /**
     * Create a new User
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $role = $_POST['role'] ?? '';
            $status = $_POST['status'] ?? '';
            $password = password_hash($_POST['password'] ?? 'password123', PASSWORD_BCRYPT);

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->redirect('users?status=error&message=Invalid+email+address');
            }
            if (!in_array($role, ['admin', 'secretary', 'client'], true)) {
                $this->redirect('users?status=error&message=Invalid+role+selected');
            }
            if (!in_array($status, ['active', 'inactive'], true)) {
                $this->redirect('users?status=error&message=Invalid+status+selected');
            }

            try {
                $checkSql = "SELECT id FROM users WHERE email = :email LIMIT 1";
                $this->db->query($checkSql);
                $this->db->bind(':email', $email);
                if ($this->db->single()) {
                    $this->redirect('users?status=error&message=Email+already+exists');
                }

                $sql = "INSERT INTO users (email, password, role, status) VALUES (:email, :password, :role, :status)";
                $this->db->query($sql);
                $this->db->bind(':email', $email);
                $this->db->bind(':password', $password);
                $this->db->bind(':role', $role);
                $this->db->bind(':status', $status);
                $this->db->execute();
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Created user', 'users', null, null, json_encode(['email' => $email, 'role' => $role, 'status' => $status]));
                $this->redirect('users?status=success&message=User+created+successfully');
            } catch (Exception $e) {
                $this->redirect('users?status=error&message=Unable+to+create+user');
            }
        }
        $this->redirect('users');
    }

    /**
     * Update a user's role and status
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $role = $_POST['role'] ?? '';
            $status = $_POST['status'] ?? '';

            if (!in_array($role, ['admin', 'secretary', 'client'], true)) {
                $this->redirect('users?status=error&message=Invalid+role+selected');
            }
            if (!in_array($status, ['active', 'inactive'], true)) {
                $this->redirect('users?status=error&message=Invalid+status+selected');
            }

            try {
                $sql = "UPDATE users SET role = :role, status = :status WHERE id = :id";
                $this->db->query($sql);
                $this->db->bind(':role', $role);
                $this->db->bind(':status', $status);
                $this->db->bind(':id', (int)$id);
                $this->db->execute();
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Updated user', 'users', $id, null, json_encode(['role' => $role, 'status' => $status]));
                $this->redirect('users?status=success&message=User+updated+successfully');
            } catch (Exception $e) {
                $this->redirect('users?status=error&message=Unable+to+update+user');
            }
        }
        $this->redirect('users');
    }

    /**
     * Reset a user's password to a default one (e.g., 'password123')
     */
    public function reset_password($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $newPassword = password_hash('password123', PASSWORD_BCRYPT);
                
                $sql = "UPDATE users SET password = :password WHERE id = :id";
                $this->db->query($sql);
                $this->db->bind(':password', $newPassword);
                $this->db->bind(':id', (int)$id);
                $this->db->execute();
                $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Reset user password', 'users', $id, null, null);
                $this->redirect('users?status=success&message=Password+reset+to+default');
            } catch (Exception $e) {
                $this->redirect('users?status=error&message=Unable+to+reset+password');
            }
        }
        $this->redirect('users');
    }

    /**
     * Permanently delete a user account (use with caution, foreign keys may constrain this)
     */
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                // Try hard delete first.
                $sql = "DELETE FROM users WHERE id = :id AND role != 'superadmin'";
                $this->db->query($sql);
                $this->db->bind(':id', (int)$id);
                $this->db->execute();

                if ($this->db->rowCount() > 0) {
                    $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Deleted user', 'users', $id, null, null);
                    $this->redirect('users?status=success&message=User+deleted+successfully');
                }

                // If not deleted (role blocked or FK blocked), fallback to deactivate.
                $sql = "UPDATE users SET status = 'inactive' WHERE id = :id AND role != 'superadmin'";
                $this->db->query($sql);
                $this->db->bind(':id', (int)$id);
                $this->db->execute();
                if ($this->db->rowCount() > 0) {
                    $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Deactivated user (delete fallback)', 'users', $id, null, json_encode(['status' => 'inactive']));
                    $this->redirect('users?status=success&message=User+cannot+be+deleted%2C+deactivated+instead');
                }
                $this->redirect('users?status=error&message=No+changes+applied');
            } catch (PDOException $e) {
                // FK constraint likely: fallback to deactivate.
                try {
                    $sql = "UPDATE users SET status = 'inactive' WHERE id = :id AND role != 'superadmin'";
                    $this->db->query($sql);
                    $this->db->bind(':id', (int)$id);
                    $this->db->execute();
                    if ($this->db->rowCount() > 0) {
                        $this->auditLogModel->log($_SESSION['user_id'] ?? null, 'Deactivated user (delete exception fallback)', 'users', $id, null, json_encode(['status' => 'inactive']));
                        $this->redirect('users?status=success&message=User+cannot+be+deleted%2C+deactivated+instead');
                    }
                } catch (Exception $inner) {}
                $this->redirect('users?status=error&message=Unable+to+delete+or+deactivate+user');
            }
        }
        $this->redirect('users');
    }
}
