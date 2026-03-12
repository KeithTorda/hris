<?php

class Notification {
    private $db;
    private $available = null;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($userId, $title, $message, $type = 'system', $referenceId = null) {
        if (!$this->isAvailable()) {
            return false;
        }

        $sql = "INSERT INTO notifications (user_id, title, message, type, reference_id, is_read)
                VALUES (:user_id, :title, :message, :type, :reference_id, 0)";
        try {
            $this->db->query($sql);
            $this->db->bind(':user_id', $userId);
            $this->db->bind(':title', $title);
            $this->db->bind(':message', $message);
            $this->db->bind(':type', $type);
            $this->db->bind(':reference_id', $referenceId);
            $ok = $this->db->execute();
            if ($ok) {
                // Get the ID of the newly inserted notification to pass to the frontend
                $notificationId = $this->db->lastInsertId();

                // Real-time WebSocket dispatch
                try {
                    require_once __DIR__ . '/../helpers/SocketClient.php';
                    $socket = new \App\Helpers\SocketClient();
                    $socket->send($message, $userId, $title, $type, $referenceId, $notificationId);
                } catch (\Exception $e) {
                    error_log("Notification Error: Failed to dispatch socket alert: " . $e->getMessage());
                }

                $this->dispatchOptionalEmail($userId, $title, $message);
            }
            return $ok;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function recentByUser($userId, $limit = 8) {
        if (!$this->isAvailable()) {
            return [];
        }

        $limit = (int)$limit;
        if ($limit < 1) {
            $limit = 8;
        }
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT {$limit}";
        try {
            $this->db->query($sql);
            $this->db->bind(':user_id', $userId);
            return $this->db->resultSet();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function unreadCount($userId) {
        if (!$this->isAvailable()) {
            return 0;
        }
        try {
            $this->db->query("SELECT COUNT(*) as total FROM notifications WHERE user_id = :user_id AND is_read = 0");
            $this->db->bind(':user_id', $userId);
            $row = $this->db->single();
            return (int)($row->total ?? 0);
        } catch (PDOException $e) {
            return 0;
        }
    }

    public function markAllAsRead($userId) {
        if (!$this->isAvailable()) {
            return false;
        }
        try {
            $this->db->query("UPDATE notifications SET is_read = 1 WHERE user_id = :user_id AND is_read = 0");
            $this->db->bind(':user_id', $userId);
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function findByIdAndUser($id, $userId) {
        if (!$this->isAvailable()) {
            return null;
        }
        try {
            $this->db->query("SELECT * FROM notifications WHERE id = :id AND user_id = :user_id LIMIT 1");
            $this->db->bind(':id', $id);
            $this->db->bind(':user_id', $userId);
            return $this->db->single();
        } catch (PDOException $e) {
            return null;
        }
    }

    public function markAsRead($id, $userId) {
        if (!$this->isAvailable()) {
            return false;
        }
        try {
            $this->db->query("UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id");
            $this->db->bind(':id', $id);
            $this->db->bind(':user_id', $userId);
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function markAsUnread($id, $userId) {
        if (!$this->isAvailable()) {
            return false;
        }
        try {
            $this->db->query("UPDATE notifications SET is_read = 0 WHERE id = :id AND user_id = :user_id");
            $this->db->bind(':id', $id);
            $this->db->bind(':user_id', $userId);
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id, $userId) {
        if (!$this->isAvailable()) {
            return false;
        }
        try {
            $this->db->query("DELETE FROM notifications WHERE id = :id AND user_id = :user_id");
            $this->db->bind(':id', $id);
            $this->db->bind(':user_id', $userId);
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteAll($userId) {
        if (!$this->isAvailable()) {
            return false;
        }
        try {
            $this->db->query("DELETE FROM notifications WHERE user_id = :user_id");
            $this->db->bind(':user_id', $userId);
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    private function isAvailable() {
        if ($this->available !== null) {
            return $this->available;
        }

        try {
            $this->db->query("SHOW TABLES LIKE 'notifications'");
            $row = $this->db->single();
            $this->available = (bool)$row;
        } catch (PDOException $e) {
            $this->available = false;
        }
        return $this->available;
    }

    private function dispatchOptionalEmail($userId, $title, $message) {
        if (!defined('EMAIL_NOTIFICATIONS_ENABLED') || EMAIL_NOTIFICATIONS_ENABLED !== true) {
            return false;
        }

        try {
            $this->db->query("SELECT email FROM users WHERE id = :id LIMIT 1");
            $this->db->bind(':id', $userId);
            $row = $this->db->single();
            if (!$row || empty($row->email)) {
                return false;
            }

            $to = $row->email;
            $subject = $title;
            $body = $message;

            $fromName = defined('EMAIL_FROM_NAME') ? EMAIL_FROM_NAME : 'HR Pro';
            $fromAddress = defined('EMAIL_FROM_ADDRESS') ? EMAIL_FROM_ADDRESS : 'no-reply@localhost';
            $headers = [];
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-type: text/plain; charset=UTF-8';
            $headers[] = 'From: ' . $fromName . ' <' . $fromAddress . '>';

            @mail($to, $subject, $body, implode("\r\n", $headers));
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
