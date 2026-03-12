<?php

class Office {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all offices
     */
    public function findAll() {
        $this->db->query("SELECT * FROM offices ORDER BY office_name ASC");
        return $this->db->resultSet();
    }

    /**
     * Find specific office by ID
     */
    public function findById($id) {
        $this->db->query("SELECT * FROM offices WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    /**
     * Find multiples offices by an array of IDs
     */
    public function findByIds($ids) {
        if (empty($ids)) return [];
        
        $placeholders = [];
        foreach ($ids as $i => $id) {
            $placeholders[] = ":id_$i";
        }
        $inQuery = implode(',', $placeholders);
        
        $this->db->query("SELECT * FROM offices WHERE id IN ($inQuery)");
        foreach ($ids as $i => $id) {
            $this->db->bind(":id_$i", $id);
        }
        
        return $this->db->resultSet();
    }

    /**
     * Create a new office
     */
    public function create($data) {
        $this->db->query("INSERT INTO offices (office_name, office_code) VALUES (:name, :code)");
        $this->db->bind(':name', $data['office_name']);
        $this->db->bind(':code', $data['office_code']);
        return $this->db->execute();
    }

    /**
     * Update an existing office
     */
    public function update($id, $data) {
        $this->db->query("UPDATE offices SET office_name = :name, office_code = :code WHERE id = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['office_name']);
        $this->db->bind(':code', $data['office_code']);
        return $this->db->execute();
    }

    /**
     * Delete an office
     */
    public function delete($id) {
        $this->db->query("DELETE FROM offices WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
