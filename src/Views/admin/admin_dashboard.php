<?php ob_start(); ?>
<h2>Admin Dashboard</h2>
<p>Welcome to the control center, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>.</p>

<div class="admin-cards">
    <a href="index.php?action=admin_manage_bookings" class="admin-card">
        <h3>Manage Bookings</h3>
        <p>View, Approve, and Manage all Member Session Bookings.</p>
    </a>
    <a href="index.php?action=admin_manage_trainers" class="admin-card">
        <h3>Manage Trainers</h3>
        <p>Add New Personal Trainers or Remove Existing Trainers.</p>
    </a>
    <a href="index.php?action=admin_manage_services" class="admin-card">
        <h3>Manage Services</h3>
        <p>Update the Gym Services Offered on the Public.</p>
    </a>
</div>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/../layout.php'; 
?>