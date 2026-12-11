<?php
require_once __DIR__ . '/../Models/Trainer.php';
require_once __DIR__ . '/../Models/Booking.php';

class MemberController {
    public function dashboard() {
        // SECURITY: Ensure user is logged in AND is a member
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') { 
            header("Location: index.php?action=login"); 
            exit(); 
        }

        $trainerModel = new Trainer();
        $bookingModel = new Booking();
        $db = Database::getConnection();
        
        // Get the member_id for the logged-in user
        $stmt = $db->prepare("SELECT member_id FROM members WHERE email = (SELECT email FROM users WHERE user_id = ?)");
        $stmt->execute([$_SESSION['user_id']]);
        $member_id = $stmt->fetchColumn();

        // 1. Handle Booking Submission (POST)
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book'])) {
            $rate = $db->query("SELECT hourly_rate FROM trainers WHERE trainer_id = {$_POST['trainer_id']}")->fetchColumn();
            $amount = $_POST['duration'] * $rate; // Duration (hours) * Rate
            
            $bookingModel->create($_POST['trainer_id'], $member_id, $_POST['session_date'], $_POST['duration'], $amount);
            
            // FLASH MESSAGE: Store success message in session
            $_SESSION['flash_success'] = "Booking requested successfully! Awaiting Admin approval.";
            
            // REDIRECT (PRG Pattern): This stops the duplicate insertion on refresh!
            header("Location: index.php?action=member_dashboard");
            exit();
        }

        // 2. Check for Flash Message (Runs on normal GET request)
        $success = null;
        if (isset($_SESSION['flash_success'])) {
            $success = $_SESSION['flash_success'];
            unset($_SESSION['flash_success']); // Delete it so it only shows once
        }

        // 3. Fetch Data for the View
        $trainers = $trainerModel->getAll();
        $bookings = $bookingModel->getByMemberId($member_id);
        
        require __DIR__ . '/../Views/member_dashboard.php';
    }
}
?>