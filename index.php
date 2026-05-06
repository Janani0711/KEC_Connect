<?php
// index.php
include 'includes/header.php'; 

// If already logged in, redirect to their specific dashboard
if (isset($_SESSION['user_id'])) {
    header("location: dashboard.php");
    exit;
}
?>

<div class="hero-section" style="text-align: center; padding: 60px 20px; background-color: #f4f7f9; border-radius: 10px;">
    <h1 style="color: var(--primary-blue); font-size: 3em; margin-bottom: 10px;">
        Welcome to KEC Connect 🚀
    </h1>
    <p style="font-size: 1.5em; color: #555; max-width: 800px; margin: 0 auto 30px;">
        Bridging the gap between Juniors, Seniors, and Alumni of KEC to share knowledge, opportunities, and success.
    </p>
    
    <a href="signup.php" class="btn btn-primary" style="padding: 15px 30px; font-size: 1.2em; margin-right: 15px;">
        <i class="fas fa-user-plus"></i> Join the Community
    </a>
    <a href="login.php" class="btn btn-secondary" style="padding: 15px 30px; font-size: 1.2em;">
        <i class="fas fa-sign-in-alt"></i> Already a Member? Login
    </a>
</div>

<div class="features-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px;">
    
    <div class="card feature-card" style="text-align: center;">
        <i class="fas fa-question-circle" style="font-size: 3em; color: var(--secondary-gold); margin-bottom: 15px;"></i>
        <h4 style="color: var(--primary-blue);">Q&A Mentorship</h4>
        <p>Juniors ask doubts, and Seniors/Alumni provide expert guidance on placements, projects, and careers.</p>
    </div>

    <div class="card feature-card" style="text-align: center;">
        <i class="fas fa-briefcase" style="font-size: 3em; color: var(--primary-blue); margin-bottom: 15px;"></i>
        <h4 style="color: var(--primary-blue);">Exclusive Opportunities</h4>
        <p>Alumni post verified job openings, internships, and share their career success stories directly with KEC students.</p>
    </div>

    <div class="card feature-card" style="text-align: center;">
        <i class="fas fa-comments" style="font-size: 3em; color: var(--success-green); margin-bottom: 15px;"></i>
        <h4 style="color: var(--primary-blue);">Direct Connection</h4>
        <p>Use the private chat system to connect one-on-one with seniors and alumni for personalized advice and networking.</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>