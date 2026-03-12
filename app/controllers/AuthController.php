<?php

class AuthController extends Controller {
    private $userModel;
    private $auditLogModel;

    public function __construct() {
        $this->userModel = $this->model('User');
        $this->auditLogModel = $this->model('AuditLog');
    }

    /**
     * Show the login page
     */
    public function login() {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        }

        // Render the login view using the 'auth' layout
        $this->view('auth/login', ['title' => 'Sign In'], 'auth');
    }

    /**
     * Show the registration page
     */
    public function register() {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        }

        // Render the register view using the 'auth' layout
        $this->view('auth/register', ['title' => 'Register'], 'auth');
    }

    /**
     * Process registration
     */
    public function store_registration() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';

            // Basic validation
            if (empty($email) || empty($password) || empty($password_confirm)) {
                $this->view('auth/register', [
                    'title' => 'Register',
                    'error' => 'Please fill in all fields.'
                ], 'auth');
                return;
            }

            if ($password !== $password_confirm) {
                $this->view('auth/register', [
                    'title' => 'Register',
                    'error' => 'Passwords do not match.'
                ], 'auth');
                return;
            }

            // Check if user already exists
            $existingUser = $this->userModel->findByEmail($email);
            if ($existingUser) {
                $this->view('auth/register', [
                    'title' => 'Register',
                    'error' => 'An account with this email already exists.'
                ], 'auth');
                return;
            }

            // Hash password and save new client user
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $db = Database::getInstance();
            $sql = "INSERT INTO users (email, password, role, status) VALUES (:email, :password, 'client', 'pending')";
            $db->query($sql);
            $db->bind(':email', $email);
            $db->bind(':password', $hashedPassword);
            
            if ($db->execute()) {
                // Registration successful, but account is pending approval
                $user = $this->userModel->findByEmail($email);
                $this->auditLogModel->log($user->id, 'User self-registered (Pending)', 'users', $user->id, null, json_encode(['email' => $user->email, 'role' => $user->role]));
                
                // Show success view instead of redirecting to login
                $this->view('auth/login', [
                    'title' => 'Registration Successful',
                    'success' => 'Your account has been created and is pending administrator approval. You will receive an email once approved.'
                ], 'auth');
            } else {
                $this->view('auth/register', [
                    'title' => 'Register',
                    'error' => 'Something went wrong. Please try again.'
                ], 'auth');
            }
        } else {
            $this->redirect('register');
        }
    }

    /**
     * Process authentication
     */
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            if ($this->isRateLimited($email)) {
                $this->view('auth/login', [
                    'title' => 'Sign In',
                    'error' => 'Too many failed login attempts. Please try again later.'
                ], 'auth');
                return;
            }

            // Basic validation
            if (empty($email) || empty($password)) {
                $this->view('auth/login', [
                    'title' => 'Sign In',
                    'error' => 'Please enter both email and password.'
                ], 'auth');
                return;
            }

            // Look up the user by email
            $user = $this->userModel->findByEmail($email);

            // Verify password using password_verify()
            if ($user && password_verify($password, $user->password)) {
                
                // Account status check
                if ($user->status === 'pending') {
                    $this->registerFailedAttempt($email);
                    $this->view('auth/login', [
                        'title' => 'Sign In',
                        'error' => 'Your account is pending administrator approval. Please wait for the confirmation email.'
                    ], 'auth');
                    return;
                }

                if ($user->status !== 'active') {
                    $this->registerFailedAttempt($email);
                    $this->view('auth/login', [
                        'title' => 'Sign In',
                        'error' => 'Your account is inactive. Please contact the administrator.'
                    ], 'auth');
                    return;
                }

                // Authentication passed. Set session variables.
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_role'] = $user->role;
                $_SESSION['user_email'] = $user->email;
                $_SESSION['user_name'] = explode('@', $user->email)[0]; // Fallback to email prefix since 'name' is in PDS
                $this->clearRateLimit($email);
                $this->auditLogModel->log($user->id, 'User login', 'users', $user->id, null, null);

                // Redirect based on role
                $this->redirect('dashboard');
            } else {
                // Authentication failed
                $this->registerFailedAttempt($email);
                $this->view('auth/login', [
                    'title' => 'Sign In',
                    'error' => 'Invalid email or password.'
                ], 'auth');
            }
        } else {
            // Not a POST request
            $this->redirect('login');
        }
    }

    /**
     * Process logout
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->auditLogModel->log($_SESSION['user_id'], 'User logout', 'users', $_SESSION['user_id'], null, null);
        }

        // Unset all session variables
        $_SESSION = array();

        // Destroy the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destroy the session
        session_destroy();

        // Redirect to login page
        $this->redirect('login');
    }

    // ============================================
    // PASSWORD RESET FLOW
    // ============================================

    public function forgot_password_form() {
        $this->view('auth/forgot_password', ['title' => 'Forgot Password'], 'auth');
    }

    public function send_reset_link() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('forgot-password');
            return;
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        if (empty($email)) {
            $this->view('auth/forgot_password', ['title' => 'Forgot Password', 'error' => 'Email is required.'], 'auth');
            return;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            // Security: Don't reveal if email exists or not. Just say sent.
            $this->view('auth/forgot_password', ['title' => 'Forgot Password', 'success' => 'If an account exists with that email, a reset link has been sent.'], 'auth');
            return;
        }

        // Generate Token
        $resetToken = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $resetToken); // Store hash, send plain

        // Save to DB
        $db = Database::getInstance();
        $db->query("INSERT INTO password_resets (email, token, created_at) VALUES (:email, :token, NOW())");
        $db->bind(':email', $email);
        $db->bind(':token', $hashedToken);
        $db->execute();

        // Send Email
        require_once __DIR__ . '/../helpers/MailService.php';
        $mailService = new MailService();
        $mailService->sendPasswordResetEmail($email, $resetToken);

        $this->view('auth/forgot_password', ['title' => 'Forgot Password', 'success' => 'If an account exists with that email, a reset link has been sent.'], 'auth');
    }

    public function reset_password_form() {
        $token = $_GET['token'] ?? '';
        $email = $_GET['email'] ?? '';

        if (empty($token) || empty($email)) {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'Invalid or missing password reset link.'], 'auth');
            return;
        }

        $this->view('auth/reset_password', ['title' => 'Reset Password'], 'auth');
    }

    public function process_reset_password() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
            return;
        }

        $token = $_POST['token'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if (empty($token) || empty($email) || empty($password) || empty($password_confirm)) {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'All fields are required.'], 'auth');
            return;
        }

        if ($password !== $password_confirm) {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'Passwords do not match.'], 'auth');
            return;
        }

        if (strlen($password) < 8) {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'Password must be at least 8 characters long.'], 'auth');
            return;
        }

        // Verify Token
        $db = Database::getInstance();
        $db->query("SELECT token, created_at FROM password_resets WHERE email = :email ORDER BY created_at DESC LIMIT 1");
        $db->bind(':email', $email);
        $record = $db->single();

        if (!$record) {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'Invalid or expired password reset link.'], 'auth');
            return;
        }

        // Check if token matches hash
        $hashedToken = hash('sha256', $token);
        if (!hash_equals($record->token, $hashedToken)) {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'Invalid password reset link.'], 'auth');
            return;
        }

        // Check expiration (1 hour limit)
        if (strtotime($record->created_at) < (time() - 3600)) {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'This password reset link has expired.'], 'auth');
            return;
        }

        // Token is valid. Update password.
        $newPasswordHash = password_hash($password, PASSWORD_BCRYPT);
        $db->query("UPDATE users SET password = :password WHERE email = :email");
        $db->bind(':password', $newPasswordHash);
        $db->bind(':email', $email);
        
        if ($db->execute()) {
            // Delete all reset tokens for this user
            $db->query("DELETE FROM password_resets WHERE email = :email");
            $db->bind(':email', $email);
            $db->execute();

            $user = $this->userModel->findByEmail($email);
            if ($user) {
                $this->auditLogModel->log($user->id, 'Password reset via email token', 'users', $user->id, null, null);
            }

            $this->view('auth/login', ['title' => 'Sign In', 'success' => 'Your password has been successfully reset. You may now log in.'], 'auth');
        } else {
            $this->view('auth/reset_password', ['title' => 'Reset Password', 'error' => 'Failed to update password. Please try again later.'], 'auth');
        }
    }

    // ============================================
    // RATE LIMITING HELPERS
    // ============================================

    private function isRateLimited($email) {
        if (!isset($_SESSION['auth_rate'])) {
            $_SESSION['auth_rate'] = [];
        }
        $key = strtolower((string)$email);
        $record = $_SESSION['auth_rate'][$key] ?? ['attempts' => 0, 'first_attempt_at' => time(), 'locked_until' => 0];

        if (($record['locked_until'] ?? 0) > time()) {
            return true;
        }

        // Reset window after 15 minutes.
        if (time() - ($record['first_attempt_at'] ?? time()) > 900) {
            $_SESSION['auth_rate'][$key] = ['attempts' => 0, 'first_attempt_at' => time(), 'locked_until' => 0];
            return false;
        }

        return false;
    }

    private function registerFailedAttempt($email) {
        if (!isset($_SESSION['auth_rate'])) {
            $_SESSION['auth_rate'] = [];
        }
        $key = strtolower((string)$email);
        $record = $_SESSION['auth_rate'][$key] ?? ['attempts' => 0, 'first_attempt_at' => time(), 'locked_until' => 0];

        // Reset window if older than 15 minutes.
        if (time() - ($record['first_attempt_at'] ?? time()) > 900) {
            $record = ['attempts' => 0, 'first_attempt_at' => time(), 'locked_until' => 0];
        }

        $record['attempts'] = (int)($record['attempts'] ?? 0) + 1;
        if ($record['attempts'] >= 5) {
            $record['locked_until'] = time() + 900;
        }

        $_SESSION['auth_rate'][$key] = $record;
    }

    private function clearRateLimit($email) {
        if (!isset($_SESSION['auth_rate'])) {
            return;
        }
        $key = strtolower((string)$email);
        unset($_SESSION['auth_rate'][$key]);
    }
}
