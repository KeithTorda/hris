<?php

class Position {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findAll() {
        $this->db->query("SELECT * FROM positions ORDER BY position_title ASC");
        return $this->db->resultSet();
    }

    public function findById($id) {
        $this->db->query("SELECT * FROM positions WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function create($data) {
        $sql = "INSERT INTO positions (position_title, item_number, salary_grade, employment_type)
                VALUES (:position_title, :item_number, :salary_grade, :employment_type)";
        $this->db->query($sql);
        $this->db->bind(':position_title', $data['position_title']);
        $this->db->bind(':item_number', $data['item_number'] ?? null);
        $this->db->bind(':salary_grade', $data['salary_grade']);
        $this->db->bind(':employment_type', $data['employment_type']);
        return $this->db->execute();
    }

    public function update($id, $data) {
        $sql = "UPDATE positions SET
                position_title = :position_title,
                item_number = :item_number,
                salary_grade = :salary_grade,
                employment_type = :employment_type
                WHERE id = :id";
        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':position_title', $data['position_title']);
        $this->db->bind(':item_number', $data['item_number'] ?? null);
        $this->db->bind(':salary_grade', $data['salary_grade']);
        $this->db->bind(':employment_type', $data['employment_type']);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM positions WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}

