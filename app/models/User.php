<?php

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Get all users
    public function findAll() {
        $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    // Get a user by ID
    public function findById($id) {
        $this->db->query("SELECT * FROM users WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get a user by Email
    public function findByEmail($email) {
        $this->db->query("SELECT * FROM users WHERE email = :email");
        $this->db->bind(':email', $email);
        return $this->db->single();
    }

    // Count all users
    public function countAll() {
        $this->db->query("SELECT id FROM users");
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Create new user
    public function create($data) {
        $this->db->query("INSERT INTO users (role, email, password, status) VALUES (:role, :email, :password, :status)");
        
        $this->db->bind(':role', $data['role']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind(':status', $data['status'] ?? 'active');

        if ($this->db->execute()) {
            return true;
        }
        return false;
    }
}
