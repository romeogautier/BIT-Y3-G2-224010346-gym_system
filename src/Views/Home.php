<?php ob_start(); ?>

<!-- 1. HERO SECTION -->
<div class="hero">
    <h1>Transform Your Body, Transform Your Life</h1>
    <p>Connect with elite personal trainers and book your sessions. Your fitness journey starts here.</p>
    <a href="index.php?action=register" class="btn-join">Get Started Today</a>
</div>

<!-- 2. HOW IT WORKS SECTION -->
<section class="how-it-works">
    <h2 class="section-title">How It Works</h2>
    <div class="steps-container">
        <div class="step-card">
            <div class="step-number">1</div>
            <h3>Create an Account</h3>
            <p>Register as a member in seconds to access our platform.</p>
        </div>
        <div class="step-card">
            <div class="step-number">2</div>
            <h3>Choose a Trainer</h3>
            <p>Browse our expert trainers and find the one that matches your goals.</p>
        </div>
        <div class="step-card">
            <div class="step-number">3</div>
            <h3>Book & Train</h3>
            <p>Select a time, book your session, and get ready to sweat!</p>
        </div>
    </div>
</section>

<!-- 4. FEATURES / WHY CHOOSE US -->
<section class="features-section">
    <h2 class="section-title">Why Choose Us?</h2>
    <div class="features-grid">
        <div class="feature-box">
            <h3>Expert Trainers</h3>
            <p>All our trainers are certified professionals with years of experience in strength, cardio, and flexibility.</p>
        </div>
        <div class="feature-box">
            <h3>Flexible Scheduling</h3>
            <p>Book sessions that fit your busy lifestyle. Early mornings, late nights, or weekends, we've got you covered.</p>
        </div>
        <div class="feature-box">
            <h3>Secure & Easy</h3>
            <p>Our platform makes booking simple and secure. Manage all your sessions from one dashboard.</p>
        </div>
    </div>
</section>

<!-- 5. TESTIMONIALS -->
<section class="testimonials-section">
    <h2 class="section-title">What Our Members Say</h2>
    <div class="testimonials-grid">
        <div class="testimonial-card">
            <p class="quote">"The booking system is so easy to use. I found an amazing boxing trainer and I've never felt better!"</p>
            <p class="author">- Alex M.</p>
        </div>
        <div class="testimonial-card">
            <p class="quote">"I love being able to see trainer availability and book instantly. Highly recommend to anyone starting their fitness journey."</p>
            <p class="author">- Sarah J.</p>
        </div>
    </div>
</section>

<!-- 6. BOTTOM CALL TO ACTION -->
<section class="bottom-cta">
    <h2>Ready to Start Your Fitness Journey?</h2>
    <p>Join today and get your first session with a trainer.</p>
    <a href="index.php?action=register" class="btn-join">Register Now</a>
</section>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>