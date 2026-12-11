<?php
session_start();

// Include Database configuration
require_once 'config/database.php';

// Include all Controllers
require_once 'src/Controllers/AuthController.php';
require_once 'src/Controllers/HomeController.php';
require_once 'src/Controllers/MemberController.php';
require_once 'src/Controllers/AdminController.php';
require_once 'src/Controllers/TrainerController.php'; // NEW

// Get the requested action (Default to 'home')
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

// Route the request to the appropriate Controller method
switch ($action) {
    // Public Routes
    case 'home':
        (new HomeController())->index();
        break;
    case 'trainers':
        (new HomeController())->trainers();
        break;
    case 'services':
        (new HomeController())->services();
        break;
    case 'login':
        (new AuthController())->login();
        break;
    case 'register':
        (new AuthController())->register();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;

    // Member Routes
    case 'member_dashboard':
        (new MemberController())->dashboard();
        break;

    // Trainer Routes (NEW)
    case 'trainer_dashboard':
        (new TrainerController())->dashboard();
        break;
    case 'trainer_update_booking':
        (new TrainerController())->updateBooking();
        break;

    // Admin Routes
    case 'admin_dashboard':
        (new AdminController())->dashboard();
        break;
    case 'admin_manage_bookings':
        (new AdminController())->manageBookings();
        break;
    case 'admin_manage_trainers':
        (new AdminController())->manageTrainers();
        break;
    case 'admin_manage_services':
        (new AdminController())->manageServices();
        break;
    case 'update_booking_ajax':
        (new AdminController())->updateBookingAjax();
        break;

    // 404 Fallback
    default:
        http_response_code(404);
        echo "<h1 style='text-align:center; margin-top:50px;'>404 - Page Not Found</h1>";
        break;
}
?>