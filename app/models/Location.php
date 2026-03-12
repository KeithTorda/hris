<?php

class Location {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getRegions() {
        $this->db->query("SELECT * FROM table_region ORDER BY region_id ASC");
        return $this->db->resultSet();
    }

    public function getProvinces($regionId) {
        $this->db->query("SELECT * FROM table_province WHERE region_id = :region_id ORDER BY province_name ASC");
        $this->db->bind(':region_id', $regionId);
        return $this->db->resultSet();
    }

    public function getMunicipalities($provinceId) {
        $this->db->query("SELECT * FROM table_municipality WHERE province_id = :province_id ORDER BY municipality_name ASC");
        $this->db->bind(':province_id', $provinceId);
        return $this->db->resultSet();
    }

    public function getBarangays($municipalityId) {
        $this->db->query("SELECT * FROM table_barangay WHERE municipality_id = :municipality_id ORDER BY barangay_name ASC");
        $this->db->bind(':municipality_id', $municipalityId);
        return $this->db->resultSet();
    }

    public function getRegionName($id) {
        if (!$id) return '';
        $this->db->query("SELECT region_name FROM table_region WHERE region_id = :id");
        $this->db->bind(':id', $id);
        $res = $this->db->single();
        return $res->region_name ?? '';
    }

    public function getProvinceName($id) {
        if (!$id) return '';
        $this->db->query("SELECT province_name FROM table_province WHERE province_id = :id");
        $this->db->bind(':id', $id);
        $res = $this->db->single();
        return $res->province_name ?? '';
    }

    public function getMunicipalityName($id) {
        if (!$id) return '';
        $this->db->query("SELECT municipality_name FROM table_municipality WHERE municipality_id = :id");
        $this->db->bind(':id', $id);
        $res = $this->db->single();
        return $res->municipality_name ?? '';
    }

    public function getBarangayName($id) {
        if (!$id) return '';
        $this->db->query("SELECT barangay_name FROM table_barangay WHERE barangay_id = :id");
        $this->db->bind(':id', $id);
        $res = $this->db->single();
        return $res->barangay_name ?? '';
    }
}
