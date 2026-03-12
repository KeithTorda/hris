<?php

class NotificationController extends Controller {
    private $notificationModel;

    public function __construct() {
        $this->notificationModel = $this->model('Notification');
    }

    public function mark_all_read() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $this->notificationModel->markAllAsRead($_SESSION['user_id']);
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? 'dashboard');
    }

    public function read($id) {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
        }

        $notification = $this->notificationModel->findByIdAndUser($id, $_SESSION['user_id']);
        if (!$notification) {
            $_SESSION['error'] = "Notification not found or access denied.";
            $this->redirect('dashboard');
        }

        // Mark this specific notification as read
        if (!(int)$notification->is_read) {
            $this->notificationModel->markAsRead($id, $_SESSION['user_id']);
        }

        // Route to the appropriate page based on type
        $refId = $notification->reference_id ?? null;
        
        switch ($notification->type) {
            case 'leave':
                if ($refId) {
                    $this->redirect('leave-applications#leave-' . $refId);
                } else {
                    $this->redirect('leave-applications');
                }
                break;
                
            case 'pds':
                if ($refId) {
                    // We need to know if the refId (Employee ID) belongs to the currently logged in user
                    $employeeModel = $this->model('Employee');
                    $loggedInEmployee = $employeeModel->findByUserId($_SESSION['user_id']);
                    
                    if ($loggedInEmployee && (int)$loggedInEmployee->id === (int)$refId) {
                        // User is clicking a notification about their own PDS
                        $this->redirect('my-pds');
                    } else {
                        // User is clicking a notification about someone else's PDS (must be admin/secretary)
                        if (in_array($_SESSION['user_role'] ?? '', ['admin', 'secretary'])) {
                            $this->redirect('employees/pds-summary/' . $refId);
                        } else {
                            $this->redirect('dashboard'); // Fallback mapunta sa dashboard
                        }
                    }
                } else {
                    if (($_SESSION['user_role'] ?? 'client') === 'client') {
                        $this->redirect('my-pds');
                    } else {
                        $this->redirect('employees');
                    }
                }
                break;
                
            default:
                $this->redirect('dashboard');
        }
    }

    public function mark_unread($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $this->notificationModel->markAsUnread($id, $_SESSION['user_id']);
            echo json_encode(['success' => true]);
            exit;
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? 'dashboard');
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $this->notificationModel->delete($id, $_SESSION['user_id']);
            echo json_encode(['success' => true]);
            exit;
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? 'dashboard');
    }

    public function clear_all() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
            $this->notificationModel->deleteAll($_SESSION['user_id']);
        }
        $this->redirect($_SERVER['HTTP_REFERER'] ?? 'dashboard');
    }
}

