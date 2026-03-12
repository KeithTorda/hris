<?php

class ServiceRecord {
    private $db;
    private $available = null;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll() {
        if (!$this->isAvailable()) {
            return [];
        }

        $sql = "SELECT sr.*, e.employee_no, pds.first_name, pds.surname
                FROM service_record sr
                JOIN employees e ON sr.employee_id = e.id
                LEFT JOIN personal_data_sheet pds ON pds.employee_id = e.id
                ORDER BY sr.year DESC, sr.month DESC, sr.id DESC";
        try {
            $this->db->query($sql);
            return $this->db->resultSet();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function create($data) {
        if (!$this->isAvailable()) {
            return false;
        }

        $daysPresent = (float)$data['days_present'];
        $leaveWithoutPay = (float)($data['leave_without_pay'] ?? 0);
        $computed = max(0, ($daysPresent - $leaveWithoutPay) / 24);

        $sql = "INSERT INTO service_record (employee_id, month, year, days_present, leave_without_pay, computed_leave_earned)
                VALUES (:employee_id, :month, :year, :days_present, :leave_without_pay, :computed_leave_earned)";
        try {
            $this->db->query($sql);
            $this->db->bind(':employee_id', $data['employee_id']);
            $this->db->bind(':month', $data['month']);
            $this->db->bind(':year', $data['year']);
            $this->db->bind(':days_present', $daysPresent);
            $this->db->bind(':leave_without_pay', $leaveWithoutPay);
            $this->db->bind(':computed_leave_earned', number_format($computed, 3, '.', ''));
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function findById($id) {
        if (!$this->isAvailable()) {
            return null;
        }
        try {
            $this->db->query("SELECT * FROM service_record WHERE id = :id LIMIT 1");
            $this->db->bind(':id', $id);
            return $this->db->single();
        } catch (PDOException $e) {
            return null;
        }
    }

    public function update($id, $data) {
        if (!$this->isAvailable()) {
            return false;
        }

        $daysPresent = (float)$data['days_present'];
        $leaveWithoutPay = (float)($data['leave_without_pay'] ?? 0);
        $computed = max(0, ($daysPresent - $leaveWithoutPay) / 24);

        $sql = "UPDATE service_record SET
                employee_id = :employee_id,
                month = :month,
                year = :year,
                days_present = :days_present,
                leave_without_pay = :leave_without_pay,
                computed_leave_earned = :computed_leave_earned
                WHERE id = :id";
        try {
            $this->db->query($sql);
            $this->db->bind(':id', $id);
            $this->db->bind(':employee_id', $data['employee_id']);
            $this->db->bind(':month', $data['month']);
            $this->db->bind(':year', $data['year']);
            $this->db->bind(':days_present', $daysPresent);
            $this->db->bind(':leave_without_pay', $leaveWithoutPay);
            $this->db->bind(':computed_leave_earned', number_format($computed, 3, '.', ''));
            return $this->db->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id) {
        if (!$this->isAvailable()) {
            return false;
        }
        try {
            $this->db->query("DELETE FROM service_record WHERE id = :id");
            $this->db->bind(':id', $id);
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
            $this->db->query("SHOW TABLES LIKE 'service_record'");
            $row = $this->db->single();
            $this->available = (bool)$row;
        } catch (PDOException $e) {
            $this->available = false;
        }
        return $this->available;
    }
}
