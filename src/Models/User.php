<?php
require_once __DIR__ . '/../../config/database.php';

class User {
    private $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function createMember($username, $email, $password_hash, $phone) {
        try {
            $this->db->beginTransaction();
            $stmt1 = $this->db->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'member')");
            $stmt1->execute([$username, $email, $password_hash]);
            $stmt2 = $this->db->prepare("INSERT INTO members (full_name, email, phone) VALUES (?, ?, ?)");
            $stmt2->execute([$username, $email, $phone]);
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
?>