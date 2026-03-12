<?php

class AuditLog {
    private $db;
    private $available = null;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function log($userId, $action, $tableName = null, $recordId = null, $oldValue = null, $newValue = null) {
        if (!$this->isAvailable()) {
            return false;
        }

        $sql = "INSERT INTO audit_log (user_id, action, table_name, record_id, old_value, new_value)
                VALUES (:user_id, :action, :table_name, :record_id, :old_value, :new_value)";
        try {
            $this->db->query($sql);
            $this->db->bind(':user_id', $userId);
            $this->db->bind(':action', $action);
            $this->db->bind(':table_name', $tableName);
            $this->db->bind(':record_id', $recordId);
            $this->db->bind(':old_value', $oldValue);
            $this->db->bind(':new_value', $newValue);
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function recent($limit = 100) {
        if (!$this->isAvailable()) {
            return [];
        }

        $limit = (int)$limit;
        if ($limit < 1) {
            $limit = 100;
        }

        $sql = "SELECT al.*, u.email
                FROM audit_log al
                LEFT JOIN users u ON al.user_id = u.id
                ORDER BY al.created_at DESC
                LIMIT {$limit}";
        try {
            $this->db->query($sql);
            return $this->db->resultSet();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function filterLogs($startDate, $endDate) {
        if (!$this->isAvailable()) {
            return [];
        }

        $sql = "SELECT al.*, u.email
                FROM audit_log al
                LEFT JOIN users u ON al.user_id = u.id
                WHERE DATE(al.created_at) >= :start_date 
                  AND DATE(al.created_at) <= :end_date
                ORDER BY al.created_at DESC";
        try {
            $this->db->query($sql);
            $this->db->bind(':start_date', $startDate);
            $this->db->bind(':end_date', $endDate);
            return $this->db->resultSet();
        } catch (PDOException $e) {
            return [];
        }
    }

    private function isAvailable() {
        if ($this->available !== null) {
            return $this->available;
        }

        try {
            $this->db->query("SHOW TABLES LIKE 'audit_log'");
            $row = $this->db->single();
            $this->available = (bool)$row;
        } catch (PDOException $e) {
            $this->available = false;
        }
        return $this->available;
    }
}
