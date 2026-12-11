<?php ob_start(); ?>

<div class="hero" style="padding: 20px 0 40px 0;">
    <h1>Our Personal Trainers</h1>
    <p>Browse our team of certified professionals and find the perfect match for your fitness goals.</p>
</div>

<section class="trainers-section">
    <div class="trainer-grid">
        <?php foreach($trainers as $t): ?>
            <div class="trainer-card">
                <div class="trainer-icon">
                    <img src="<?= htmlspecialchars($t['image'] ?? 'public/uploads/default_trainer.png') ?>" alt="<?= htmlspecialchars($t['full_name']) ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; margin: 0 auto 15px auto; display: block; border: 3px solid #ecf0f1;">
                </div>
                <h3><?= htmlspecialchars($t['full_name']) ?></h3>
                <p><strong>Specialty:</strong> <?= htmlspecialchars($t['specialization']) ?></p>
                <p><strong>Rate:</strong> RWF <?= number_format($t['hourly_rate']) ?> / hr</p>
                
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] === 'member'): ?>
                    <!-- If logged in as a member, link them to their dashboard to book -->
                    <a href="index.php?action=member_dashboard" class="btn" style="display:inline-block; margin-top: 15px; font-size: 14px; padding: 8px 15px;">Book Now</a>
                <?php else: ?>
                    <p class="text-muted" style="margin-top: 15px;">*Login to book this trainer</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>