<?php

class Division {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all divisions with their parent office name
     */
    public function findAllWithOffices() {
        $sql = "
            SELECT d.*, o.office_name, o.office_code 
            FROM divisions d
            JOIN offices o ON d.office_id = o.id
            ORDER BY o.office_name ASC, d.division_name ASC
        ";
        $this->db->query($sql);
        return $this->db->resultSet();
    }

    /**
     * Get all divisions with their parent office name, filtered by specific office IDs
     */
    public function findAllWithOfficesByIds($officeIds) {
        if (empty($officeIds)) {
            return [];
        }
        $placeholders = [];
        foreach (array_values($officeIds) as $idx => $id) {
            $placeholders[] = ':office_' . $idx;
        }
        $inClause = implode(', ', $placeholders);

        $sql = "
            SELECT d.*, o.office_name, o.office_code 
            FROM divisions d
            JOIN offices o ON d.office_id = o.id
            WHERE o.id IN ({$inClause})
            ORDER BY o.office_name ASC, d.division_name ASC
        ";
        $this->db->query($sql);
        foreach (array_values($officeIds) as $idx => $id) {
            $this->db->bind(':office_' . $idx, (int)$id);
        }
        return $this->db->resultSet();
    }

    /**
     * Get divisions belonging to a specific office
     */
    public function findByOfficeId($officeId) {
        $this->db->query("SELECT * FROM divisions WHERE office_id = :office_id ORDER BY division_name ASC");
        $this->db->bind(':office_id', $officeId);
        return $this->db->resultSet();
    }

    /**
     * Create a new division
     */
    public function create($data) {
        $this->db->query("INSERT INTO divisions (office_id, division_name, division_code) VALUES (:office_id, :name, :code)");
        $this->db->bind(':office_id', $data['office_id']);
        $this->db->bind(':name', $data['division_name']);
        $this->db->bind(':code', $data['division_code']);
        return $this->db->execute();
    }

    /**
     * Update an existing division
     */
    public function update($id, $data) {
        $this->db->query("UPDATE divisions SET office_id = :office_id, division_name = :name, division_code = :code WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':office_id', $data['office_id']);
        $this->db->bind(':name', $data['division_name']);
        $this->db->bind(':code', $data['division_code']);
        return $this->db->execute();
    }

    /**
     * Delete a division
     */
    public function delete($id) {
        $this->db->query("DELETE FROM divisions WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
