<?php
require_once __DIR__ . '/../Models/Booking.php';
require_once __DIR__ . '/../Models/Trainer.php';

class TrainerController {
    
    public function __construct() {
        // Security: Only logged in trainers can access
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'trainer') {
            header("Location: index.php?action=login");
            exit();
        }
    }

    public function dashboard() {
        $db = Database::getConnection();
        
        // 1. Get the trainer_id linked to this logged-in user
        $stmt = $db->prepare("SELECT trainer_id FROM trainers WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $trainer_id = $stmt->fetchColumn();

        if (!$trainer_id) {
            die("Error: No trainer profile found for this user.");
        }

        // 2. Fetch only bookings assigned to this trainer
        $sql = "SELECT b.*, m.full_name as member_name, m.phone 
                FROM bookings b 
                JOIN members m ON b.member_id = m.member_id 
                WHERE b.trainer_id = ? 
                ORDER BY b.session_date DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([$trainer_id]);
        $bookings = $stmt->fetchAll();

        require __DIR__ . '/../Views/trainer_dashboard.php';
    }

    public function updateBooking() {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
            $db = Database::getConnection();
            
            // Verify this booking actually belongs to this trainer
            $stmt = $db->prepare("SELECT trainer_id FROM trainers WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $trainer_id = $stmt->fetchColumn();

            $booking_id = $_POST['booking_id'];
            $status = $_POST['status'];

            $stmt = $db->prepare("UPDATE bookings SET status = ? WHERE booking_id = ? AND trainer_id = ?");
            $stmt->execute([$status, $booking_id, $trainer_id]);

            $_SESSION['flash_success'] = "Session marked as " . $status;
            header("Location: index.php?action=trainer_dashboard");
            exit();
        }
    }
}
?>