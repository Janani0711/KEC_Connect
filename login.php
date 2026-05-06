<?php
// login.php
include 'includes/header.php'; 

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("location: dashboard.php");
    exit;
}
?>

<div style="max-width: 450px; margin: 50px auto;">
    <div class="card">
        <h3 style="color: var(--primary-blue);"><i class="fas fa-sign-in-alt"></i> Login to Your Account</h3>
        <p>The official portal for students and alumni of Kongu Engineering College.</p>
        
        <form action="includes/login_process.php" method="POST" style="margin-top: 20px;">
            
            <div class="form-group">
                <label for="roll_no">Roll Number / Alumni ID</label>
                <input type="text" name="roll_no" id="roll_no" required placeholder="Your Roll Number or Alumni ID">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required placeholder="Your Password">
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Log In
            </button>
        </form>
        
        <p style="text-align: center; margin-top: 15px;">
            Don't have an account? <a href="signup.php" style="color: var(--secondary-gold); font-weight: bold;">Sign Up Here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>