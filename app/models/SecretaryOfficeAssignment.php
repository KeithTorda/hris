<?php

class SecretaryOfficeAssignment {
    private $db;
    private $available = null;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getOfficeIdsByUser($userId) {
        if (!$this->isAvailable()) {
            return [];
        }
        try {
            $this->db->query("SELECT office_id FROM secretary_office_assignment WHERE user_id = :user_id");
            $this->db->bind(':user_id', $userId);
            $rows = $this->db->resultSet();
            return array_map(function ($r) { return (int)$r->office_id; }, $rows);
        } catch (PDOException $e) {
            return [];
        }
    }

    private function isAvailable() {
        if ($this->available !== null) {
            return $this->available;
        }
        try {
            $this->db->query("SHOW TABLES LIKE 'secretary_office_assignment'");
            $row = $this->db->single();
            $this->available = (bool)$row;
        } catch (PDOException $e) {
            $this->available = false;
        }
        return $this->available;
    }
}

