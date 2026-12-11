<?php
require_once __DIR__ . '/../../config/database.php';

class Trainer {
    private $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function getAll() {
        return $this->db->query("SELECT * FROM trainers")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM trainers WHERE trainer_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($name, $spec, $rate, $image) {
        $stmt = $this->db->prepare("INSERT INTO trainers (full_name, specialization, hourly_rate, image) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $spec, $rate, $image]);
    }

    public function update($id, $name, $spec, $rate, $image) {
        $stmt = $this->db->prepare("UPDATE trainers SET full_name = ?, specialization = ?, hourly_rate = ?, image = ? WHERE trainer_id = ?");
        return $stmt->execute([$name, $spec, $rate, $image, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM trainers WHERE trainer_id = ?");
        return $stmt->execute([$id]);
    }
}
?>