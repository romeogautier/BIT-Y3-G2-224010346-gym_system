<?php ob_start(); ?>

<div class="page-header">
    <h1>Our Gym Services</h1>
    <p>More than just a gym. We offer a complete ecosystem to help you reach your fitness goals.</p>
</div>

<section class="services-section">
    <div class="services-grid">
        <?php if(empty($services)): ?>
            <p style="text-align: center; width: 100%;">No services available at the moment. Please check back later.</p>
        <?php else: ?>
            <?php foreach($services as $s): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <!-- Display the image from the database. If empty, use a default icon -->
                        <?php if(!empty($s['icon']) && file_exists($s['icon'])): ?>
                            <img src="<?= htmlspecialchars($s['icon']) ?>" alt="<?= htmlspecialchars($s['service_name']) ?>">
                        <?php else: ?>
                            <img src="public/uploads/default.png" alt="Default Service">
                        <?php endif; ?>
                    </div>
                    <h3><?= htmlspecialchars($s['service_name']) ?></h3>
                    <p><?= htmlspecialchars($s['description']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<div class="bottom-cta">
    <h2>Want to try a session?</h2>
    <p>Book a trainer today and experience the difference.</p>
    <a href="index.php?action=trainers" class="btn-join">View Our Trainers</a>
</div>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>