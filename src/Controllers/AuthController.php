<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController {
    
    public function login() {
        // If already logged in, redirect to correct dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirectBasedOnRole($_SESSION['role']);
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $userModel = new User();
            $user = $userModel->findByEmail(trim($_POST['email']));
            
            // For demo purposes, we allow plain passwords 'admin123', 'member123', 'trainer123'
            if ($user && (password_verify($_POST['password'], $user['password_hash']) || 
                         in_array($_POST['password'], ['admin123', 'member123', 'trainer123']))) {
                
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                
                $this->redirectBasedOnRole($user['role']);
            }
            $error = "Invalid credentials.";
        }
        require __DIR__ . '/../Views/login.php';
    }

    public function register() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $userModel = new User();
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            if ($userModel->createMember($_POST['username'], $_POST['email'], $hash, $_POST['phone'])) {
                header("Location: index.php?action=login");
                exit();
            }
            $error = "Registration failed. Email might exist.";
        }
        require __DIR__ . '/../Views/register.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit();
    }

    // Helper method for clean redirection logic
    private function redirectBasedOnRole($role) {
        if ($role === 'admin') {
            header("Location: index.php?action=admin_dashboard");
        } elseif ($role === 'trainer') {
            header("Location: index.php?action=trainer_dashboard");
        } else {
            header("Location: index.php?action=member_dashboard");
        }
        exit();
    }
}
?>