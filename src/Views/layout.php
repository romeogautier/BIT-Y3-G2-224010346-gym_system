<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Gym Trainer Booking System</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>

    <!-- HEADER & NAVIGATION -->
    <header class="main-header">
        <div class="header-container">
            <div class="logo">
                <a href="index.php">Online Gym Trainer Booking System</a>
            </div>
            
            <nav class="main-nav">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Logged in Navigation -->
                    
                    <!-- Dynamic Dashboard Link based on Role -->
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <a href="index.php?action=admin_dashboard">Admin Dashboard</a>
                    <?php elseif($_SESSION['role'] === 'trainer'): ?>
                        <a href="index.php?action=trainer_dashboard">My Sessions</a>
                    <?php else: ?>
                        <a href="index.php?action=member_dashboard">My Dashboard</a>
                    <?php endif; ?>
                    
                    <span class="user-badge">
                        <?= ucfirst($_SESSION['role']) ?>: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                    </span>
                    <a href="index.php?action=logout" class="btn-logout">Logout</a>
                <?php else: ?>
                    <!-- Guest Navigation -->
                    <a href="index.php?action=home">Home</a>
                    <a href="index.php?action=trainers">Trainers</a>
                    <a href="index.php?action=services">Services</a>
                    <a href="index.php?action=login">Login</a>
                    <a href="index.php?action=register" class="btn-register">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- MAIN CONTENT AREA -->
    <main class="main-content">
        <?php echo $content; ?>
    </main>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-info">
                <h4>Online Gym Trainer Booking System</h4>
                <p>Your partner in fitness and health.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="index.php?action=home">Home</a>
                <a href="index.php?action=trainers">Our Trainers</a>
                <a href="index.php?action=services">Our Services</a>
            </div>
            <div class="footer-contact">
                <h4>Contact Us</h4>
                <p>Email: support@gymsystem.com</p>
                <p>Phone: +250 788 123 456</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Online Gym Trainer Booking System. All rights reserved.</p>
        </div>
    </footer>

    <script src="public/script.js"></script>
</body>
</html>