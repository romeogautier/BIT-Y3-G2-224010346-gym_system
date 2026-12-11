<?php ob_start(); ?>
<h3>Register as a Member</h3>
<form method="POST" id="registerForm">
    <div class="form-group"><label>Full Name</label><input type="text" name="username" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
    <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
    
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" id="password" required>
    </div>
    <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" id="confirm_password" required>
        <small id="passwordError" class="alert-error">Passwords do not match!</small>
    </div>
    
    <button type="submit">Register</button>
</form>
<p style="margin-top: 15px;"><a href="index.php?action=login">Back to Login</a></p>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>