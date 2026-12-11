<?php
require_once __DIR__ . '/../../config/database.php';

class Service {
    private $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function getAll() {
        return $this->db->query("SELECT * FROM services")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE service_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($name, $desc, $icon) {
        $stmt = $this->db->prepare("INSERT INTO services (service_name, description, icon) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $desc, $icon]);
    }

    public function update($id, $name, $desc, $icon) {
        $stmt = $this->db->prepare("UPDATE services SET service_name = ?, description = ?, icon = ? WHERE service_id = ?");
        return $stmt->execute([$name, $desc, $icon, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM services WHERE service_id = ?");
        return $stmt->execute([$id]);
    }
}
?>