<?php
require_once __DIR__ . '/../Models/Trainer.php';
require_once __DIR__ . '/../Models/Service.php';

class HomeController {
    public function index() {
        if (isset($_SESSION['user_id'])) { header("Location: index.php?action=dashboard"); exit(); }
        $trainerModel = new Trainer();
        // wait, the previous version didn't pass $trainers to the view in index()? Let me check.
        // Ah, in the previous full index.php/HomeController updates I passed $trainers.
        // Let me ensure it's fully complete and functional for the home view.
        $trainers = $trainerModel->getAll();
        require __DIR__ . '/../Views/home.php';
    }
    public function trainers() {
        $trainerModel = new Trainer();
        $trainers = $trainerModel->getAll();
        require __DIR__ . '/../Views/trainers.php';
    }
    public function services() {
        $serviceModel = new Service();
        $services = $serviceModel->getAll();
        require __DIR__ . '/../Views/services.php';
    }
}
?>