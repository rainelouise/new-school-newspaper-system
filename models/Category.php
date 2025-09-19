<?php
require_once __DIR__ . '/Model.php';

class Category extends Model {
    protected $table = 'categories';

    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY name ASC";
        $stmt = $this->db->prepare($query); 
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($name) {
        $query = "INSERT INTO {$this->table} (name) VALUES (:name)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':name', $name);
        return $stmt->execute();
    }
}