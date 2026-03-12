<?php

class LeaveApplication {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Fetch all leave applications with employee details
     */
    public function findAll($employeeId = null) {
        $sql = "
            SELECT la.*, e.employee_no, e.office_id, pds.first_name, pds.surname, p.position_title
            FROM leave_applications la
            JOIN employees e ON la.employee_id = e.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            LEFT JOIN positions p ON e.position_id = p.id
        ";
        if ($employeeId !== null) {
            $sql .= " WHERE la.employee_id = :employee_id";
        }
        $sql .= " ORDER BY la.created_at DESC";

        $this->db->query($sql);
        if ($employeeId !== null) {
            $this->db->bind(':employee_id', $employeeId);
        }
        return $this->db->resultSet();
    }

    public function findById($id) {
        $sql = "
            SELECT la.*, e.employee_no, e.office_id, pds.first_name, pds.surname, p.position_title
            FROM leave_applications la
            JOIN employees e ON la.employee_id = e.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            LEFT JOIN positions p ON e.position_id = p.id
            WHERE la.id = :id
            LIMIT 1
        ";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Submit a new CSC Form 6 Application
     */
    public function submit($data) {
        $sql = "INSERT INTO leave_applications 
                (employee_id, leave_type, specific_details, start_date, end_date, working_days_applied, commutation, status)
                VALUES 
                (:employee_id, :leave_type, :specific_details, :start_date, :end_date, :working_days_applied, :commutation, 'pending')";
        
        $this->db->query($sql);
        $this->db->bind(':employee_id', $data['employee_id']);
        $this->db->bind(':leave_type', $data['leave_type']);
        $this->db->bind(':specific_details', $data['specific_details']);
        $this->db->bind(':start_date', $data['start_date']);
        $this->db->bind(':end_date', $data['end_date']);
        $this->db->bind(':working_days_applied', $data['working_days_applied']);
        $this->db->bind(':commutation', $data['commutation']);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update application status (Approve/Reject)
     */
    public function updateStatus($id, $status, $remarks = '') {
        $sql = "UPDATE leave_applications SET status = :status, hr_remarks = :remarks WHERE id = :id";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        $this->db->bind(':remarks', $remarks);
        return $this->db->execute();
    }

    public function countByStatus($status = null) {
        if ($status === null) {
            $this->db->query("SELECT COUNT(*) as total FROM leave_applications");
            $row = $this->db->single();
            return (int)($row->total ?? 0);
        }

        $this->db->query("SELECT COUNT(*) as total FROM leave_applications WHERE status = :status");
        $this->db->bind(':status', $status);
        $row = $this->db->single();
        return (int)($row->total ?? 0);
    }

    public function findRecent($limit = 5) {
        $limit = (int)$limit;
        if ($limit < 1) {
            $limit = 5;
        }

        $sql = "
            SELECT la.*, pds.first_name, pds.surname
            FROM leave_applications la
            JOIN employees e ON la.employee_id = e.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            ORDER BY la.created_at DESC
            LIMIT {$limit}
        ";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function countByStatusAndOfficeIds($status, $officeIds) {
        if (empty($officeIds)) return 0;
        
        $placeholders = [];
        foreach (array_values($officeIds) as $idx => $id) {
            $placeholders[] = ':office_' . $idx;
        }
        $inClause = implode(', ', $placeholders);

        $sql = "
            SELECT COUNT(la.id) as total 
            FROM leave_applications la
            JOIN employees e ON la.employee_id = e.id
            WHERE la.status = :status AND e.office_id IN ({$inClause})
        ";
        
        $this->db->query($sql);
        $this->db->bind(':status', $status);
        foreach (array_values($officeIds) as $idx => $id) {
            $this->db->bind(':office_' . $idx, (int)$id);
        }
        
        $row = $this->db->single();
        return (int)($row->total ?? 0);
    }

    public function findRecentByOfficeIds($limit = 5, $officeIds = []) {
        if (empty($officeIds)) return [];
        $limit = (int)$limit;
        if ($limit < 1) $limit = 5;

        $placeholders = [];
        foreach (array_values($officeIds) as $idx => $id) {
            $placeholders[] = ':office_' . $idx;
        }
        $inClause = implode(', ', $placeholders);

        $sql = "
            SELECT la.*, pds.first_name, pds.surname
            FROM leave_applications la
            JOIN employees e ON la.employee_id = e.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.office_id IN ({$inClause})
            ORDER BY la.created_at DESC
            LIMIT {$limit}
        ";
        $this->db->query($sql);
        foreach (array_values($officeIds) as $idx => $id) {
            $this->db->bind(':office_' . $idx, (int)$id);
        }
        return $this->db->resultSet();
    }
}
