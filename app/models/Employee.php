<?php

class Employee {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all active employees with their office, division, and position names
     */
    public function findAllActive() {
        $sql = "
            SELECT e.*, 
                   u.email,
                   o.office_name,
                   d.division_name,
                   p.position_title, p.salary_grade, p.employment_type,
                   pds.first_name, pds.surname, pds.middle_name, pds.status as pds_status
            FROM employees e
            JOIN users u ON e.user_id = u.id
            LEFT JOIN offices o ON e.office_id = o.id
            LEFT JOIN divisions d ON e.division_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.employment_status = 'active'
            ORDER BY e.created_at DESC
        ";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    public function searchActive($term, $limit = 25) {
        $term = trim((string)$term);
        if ($term === '') {
            return [];
        }

        $limit = (int)$limit;
        if ($limit < 1) {
            $limit = 25;
        }

        $like = '%' . $term . '%';
        $sql = "
            SELECT e.*, 
                   u.email,
                   o.office_name,
                   d.division_name,
                   p.position_title, p.salary_grade, p.employment_type,
                   pds.first_name, pds.surname, pds.middle_name, pds.status as pds_status
            FROM employees e
            JOIN users u ON e.user_id = u.id
            LEFT JOIN offices o ON e.office_id = o.id
            LEFT JOIN divisions d ON e.division_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.employment_status = 'active'
              AND (
                    e.employee_no LIKE :term
                 OR COALESCE(pds.first_name, '') LIKE :term
                 OR COALESCE(pds.surname, '') LIKE :term
                 OR CONCAT(COALESCE(pds.first_name, ''), ' ', COALESCE(pds.surname, '')) LIKE :term
                 OR CONCAT(COALESCE(pds.surname, ''), ' ', COALESCE(pds.first_name, '')) LIKE :term
              )
            ORDER BY
                CASE
                    WHEN e.employee_no = :exact_term THEN 0
                    WHEN CONCAT(COALESCE(pds.surname, ''), ' ', COALESCE(pds.first_name, '')) LIKE :prefix_term THEN 1
                    WHEN CONCAT(COALESCE(pds.first_name, ''), ' ', COALESCE(pds.surname, '')) LIKE :prefix_term THEN 2
                    ELSE 3
                END,
                pds.surname ASC,
                pds.first_name ASC,
                e.employee_no ASC
            LIMIT {$limit}
        ";
        $this->db->query($sql);
        $this->db->bind(':term', $like);
        $this->db->bind(':exact_term', $term);
        $this->db->bind(':prefix_term', $term . '%');
        return $this->db->resultSet();
    }

    public function findAllActiveByOfficeIds($officeIds) {
        if (empty($officeIds)) {
            return [];
        }
        $placeholders = [];
        foreach (array_values($officeIds) as $idx => $officeId) {
            $placeholders[] = ':office_' . $idx;
        }
        $inClause = implode(', ', $placeholders);

        $sql = "
            SELECT e.*, 
                   u.email,
                   o.office_name,
                   d.division_name,
                   p.position_title, p.salary_grade, p.employment_type,
                   pds.first_name, pds.surname, pds.middle_name, pds.status as pds_status
            FROM employees e
            JOIN users u ON e.user_id = u.id
            LEFT JOIN offices o ON e.office_id = o.id
            LEFT JOIN divisions d ON e.division_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.employment_status = 'active'
              AND e.office_id IN ({$inClause})
            ORDER BY e.created_at DESC
        ";
        $this->db->query($sql);
        foreach (array_values($officeIds) as $idx => $officeId) {
            $this->db->bind(':office_' . $idx, (int)$officeId);
        }
        return $this->db->resultSet();
    }

    /**
     * Get all pending user registrations (users with status 'pending' that don't have an active employee record yet)
     */
    public function getPendingUsers() {
        $sql = "
            SELECT u.id as user_id, u.email, u.created_at, u.status
            FROM users u
            WHERE u.status = 'pending'
            ORDER BY u.created_at DESC
        ";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    /**
     * Approve a pending user
     */
    public function approvePendingUser($userId) {
        $sql = "UPDATE users SET status = 'active' WHERE id = :user_id";
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        return $this->db->execute();
    }

    /**
     * Find a single employee by ID
     */
    public function findById($id) {
        $sql = "
            SELECT e.*, 
                   u.email,
                   o.office_name,
                   d.division_name,
                   p.position_title, p.salary_grade, p.employment_type,
                   pds.first_name, pds.surname, pds.middle_name
            FROM employees e
            JOIN users u ON e.user_id = u.id
            LEFT JOIN offices o ON e.office_id = o.id
            LEFT JOIN divisions d ON e.division_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.id = :id
        ";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Find a single employee by User ID
     */
    public function findByUserId($userId) {
        $sql = "SELECT * FROM employees WHERE user_id = :user_id LIMIT 1";
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        return $this->db->single();
    }

    /**
     * Get complete employee profile by User ID (including names, office, and PDS status)
     */
    public function getProfileByUserId($userId) {
        $sql = "
            SELECT e.*, 
                   o.office_name,
                   d.division_name,
                   p.position_title, p.salary_grade, p.employment_type,
                   pds.first_name, pds.surname, pds.middle_name, pds.status as pds_status
            FROM employees e
            LEFT JOIN offices o ON e.office_id = o.id
            LEFT JOIN divisions d ON e.division_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.user_id = :user_id
            LIMIT 1
        ";
        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        return $this->db->single();
    }

    /**
     * Get all separated (non-active) employees
     */
    public function findAllSeparated() {
        $sql = "
            SELECT e.*, 
                   u.email,
                   o.office_name,
                   d.division_name,
                   p.position_title, p.salary_grade, p.employment_type,
                   pds.first_name, pds.surname, pds.middle_name, pds.status as pds_status
            FROM employees e
            JOIN users u ON e.user_id = u.id
            LEFT JOIN offices o ON e.office_id = o.id
            LEFT JOIN divisions d ON e.division_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.employment_status != 'active'
            ORDER BY e.date_separated DESC
        ";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    /**
     * Get all separated employees scoped to specific offices
     */
    public function findAllSeparatedByOfficeIds($officeIds) {
        if (empty($officeIds)) {
            return [];
        }
        $placeholders = [];
        foreach (array_values($officeIds) as $idx => $officeId) {
            $placeholders[] = ':office_' . $idx;
        }
        $inClause = implode(', ', $placeholders);

        $sql = "
            SELECT e.*, 
                   u.email,
                   o.office_name,
                   d.division_name,
                   p.position_title, p.salary_grade, p.employment_type,
                   pds.first_name, pds.surname, pds.middle_name, pds.status as pds_status
            FROM employees e
            JOIN users u ON e.user_id = u.id
            LEFT JOIN offices o ON e.office_id = o.id
            LEFT JOIN divisions d ON e.division_id = d.id
            LEFT JOIN positions p ON e.position_id = p.id
            LEFT JOIN personal_data_sheet pds ON e.id = pds.employee_id
            WHERE e.employment_status != 'active'
              AND e.office_id IN ({$inClause})
            ORDER BY e.date_separated DESC
        ";
        $this->db->query($sql);
        foreach (array_values($officeIds) as $idx => $officeId) {
            $this->db->bind(':office_' . $idx, (int)$officeId);
        }
        return $this->db->resultSet();
    }

    /**
     * Deactivate an employee (set as resigned with separation date)
     */
    public function deactivate($id) {
        // Get the user_id first
        $this->db->query("SELECT user_id FROM employees WHERE id = :id LIMIT 1");
        $this->db->bind(':id', $id);
        $emp = $this->db->single();
        if (!$emp) return false;

        // Update employee status
        $this->db->query("UPDATE employees SET employment_status = 'resigned', date_separated = CURDATE() WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();

        // Deactivate the linked user account
        $this->db->query("UPDATE users SET status = 'inactive' WHERE id = :uid");
        $this->db->bind(':uid', $emp->user_id);
        return $this->db->execute();
    }

    /**
     * Reactivate a separated employee
     */
    public function reactivate($id) {
        // Get the user_id first
        $this->db->query("SELECT user_id FROM employees WHERE id = :id LIMIT 1");
        $this->db->bind(':id', $id);
        $emp = $this->db->single();
        if (!$emp) return false;

        // Restore employee to active
        $this->db->query("UPDATE employees SET employment_status = 'active', date_separated = NULL WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->execute();

        // Re-enable the linked user account
        $this->db->query("UPDATE users SET status = 'active' WHERE id = :uid");
        $this->db->bind(':uid', $emp->user_id);
        return $this->db->execute();
    }

    /**
     * Delete an employee record
     */
    public function delete($id) {
        // Warning: Usually we do soft deletes.
        $this->db->query("DELETE FROM employees WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
