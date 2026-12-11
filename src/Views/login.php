<?php ob_start(); ?>
<h3>Login</h3>
<?php if(isset($error)) echo "<div class='error-box'>$error</div>"; ?>
<form method="POST">
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>
    <button type="submit">Login</button>
</form>
<p style="margin-top: 15px;"><a href="index.php?action=register">Register as Member</a></p>
<p class="text-muted">Admin: admin@gym.com / admin123<br>Member: john@email.com / member123</p>
<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>