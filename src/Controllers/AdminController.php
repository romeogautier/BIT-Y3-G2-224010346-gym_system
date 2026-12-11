<?php
require_once __DIR__ . '/../Models/Booking.php';
require_once __DIR__ . '/../Models/Trainer.php';
require_once __DIR__ . '/../Models/Service.php';

class AdminController {
    
    public function __construct() {
        // Strict security check for ALL methods in this controller
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
    }

    // 1. Main Dashboard
    public function dashboard() {
        $bookingModel = new Booking();
        $bookings = $bookingModel->getAllWithDetails();
        require __DIR__ . '/../Views/admin/admin_dashboard.php';
    }

    // 2. Manage & Confirm Bookings
    public function manageBookings() {
        $bookingModel = new Booking();
        
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
            $bookingModel->updateStatus($_POST['booking_id'], $_POST['status']);
            header("Location: index.php?action=admin_manage_bookings&msg=updated");
            exit();
        }

        $bookings = $bookingModel->getAllWithDetails();
        require __DIR__ . '/../Views/admin/admin_bookings.php';
    }

    // 3. Manage, Add & Edit Trainers
    public function manageTrainers() {
        $trainerModel = new Trainer();
        $editingTrainer = null;
        $uploadDir = 'public/uploads/';

        // Handle Add New Trainer
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_trainer'])) {
            $imagePath = 'public/uploads/default_trainer.png';
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = $targetFile;
                }
            }

            $db = Database::getConnection();
            try {
                $db->beginTransaction();

                // 1. Create a User account for the Trainer (Default password: trainer123)
                $defaultPassword = password_hash('trainer123', PASSWORD_DEFAULT);
                $stmtUser = $db->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'trainer')");
                $stmtUser->execute([$_POST['name'], $_POST['email'], $defaultPassword]);
                $userId = $db->lastInsertId();

                // 2. Create the Trainer profile and link to User ID
                $stmtTrainer = $db->prepare("INSERT INTO trainers (full_name, specialization, hourly_rate, image, user_id) VALUES (?, ?, ?, ?, ?)");
                $stmtTrainer->execute([$_POST['name'], $_POST['spec'], $_POST['rate'], $imagePath, $userId]);

                $db->commit();
                header("Location: index.php?action=admin_manage_trainers&msg=added");
                exit();
            } catch (Exception $e) {
                $db->rollBack();
                die("Error adding trainer: " . $e->getMessage());
            }
        }

        // Handle Update (Edit)
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_trainer'])) {
            $id = $_POST['trainer_id'];
            $currentTrainer = $trainerModel->getById($id);
            $imagePath = $currentTrainer['image'];

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = $targetFile;
                }
            }
            
            $trainerModel->update($id, $_POST['name'], $_POST['spec'], $_POST['rate'], $imagePath);
            header("Location: index.php?action=admin_manage_trainers&msg=updated");
            exit();
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            $trainerModel->delete($_GET['delete_id']);
            header("Location: index.php?action=admin_manage_trainers&msg=deleted");
            exit();
        }

        // Check if we are in "Edit Mode"
        if (isset($_GET['edit_id'])) {
            $editingTrainer = $trainerModel->getById($_GET['edit_id']);
        }

        $trainers = $trainerModel->getAll();
        require __DIR__ . '/../Views/admin/admin_trainers.php';
    }

    // 4. Manage, Add & Edit Services
    public function manageServices() {
        $serviceModel = new Service();
        $editingService = null;
        $uploadDir = 'public/uploads/';

        // Handle Add
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_service'])) {
            $imagePath = 'public/uploads/default.png';
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = $targetFile;
                }
            }
            
            $serviceModel->create($_POST['name'], $_POST['desc'], $imagePath);
            header("Location: index.php?action=admin_manage_services&msg=added");
            exit();
        }

        // Handle Update (Edit)
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_service'])) {
            $id = $_POST['service_id'];
            $currentService = $serviceModel->getById($id);
            $imagePath = $currentService['icon'];

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $imagePath = $targetFile;
                }
            }
            
            $serviceModel->update($id, $_POST['name'], $_POST['desc'], $imagePath);
            header("Location: index.php?action=admin_manage_services&msg=updated");
            exit();
        }

        // Handle Delete
        if (isset($_GET['delete_id'])) {
            $serviceModel->delete($_GET['delete_id']);
            header("Location: index.php?action=admin_manage_services&msg=deleted");
            exit();
        }

        if (isset($_GET['edit_id'])) {
            $editingService = $serviceModel->getById($_GET['edit_id']);
        }

        $services = $serviceModel->getAll();
        require __DIR__ . '/../Views/admin/admin_services.php';
    }

    // 5. AJAX Endpoint for Bookings
    public function updateBookingAjax() {
        header('Content-Type: application/json');
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $bookingModel = new Booking();
            $success = $bookingModel->updateStatus($_POST['booking_id'], $_POST['status']);
            echo json_encode(['success' => $success]);
            exit();
        }
    }
}
?>