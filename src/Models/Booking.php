<?php
require_once __DIR__ . '/../../config/database.php';

class Booking {
    private $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function create($trainer_id, $member_id, $date, $duration, $amount) {
        $stmt = $this->db->prepare("INSERT INTO bookings (trainer_id, member_id, session_date, duration, amount) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$trainer_id, $member_id, $date, $duration, $amount]);
    }

    public function getByMemberId($member_id) {
        $stmt = $this->db->prepare("SELECT b.*, t.full_name as trainer_name FROM bookings b JOIN trainers t ON b.trainer_id = t.trainer_id WHERE b.member_id = ? ORDER BY b.session_date DESC");
        $stmt->execute([$member_id]);
        return $stmt->fetchAll();
    }

    public function getAllWithDetails() {
        $sql = "SELECT b.*, t.full_name as trainer_name, m.full_name as member_name FROM bookings b JOIN trainers t ON b.trainer_id = t.trainer_id JOIN members m ON b.member_id = m.member_id ORDER BY b.session_date DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function updateStatus($booking_id, $status) {
        $stmt = $this->db->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
        return $stmt->execute([$status, $booking_id]);
    }
}
?>