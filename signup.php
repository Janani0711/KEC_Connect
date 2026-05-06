<?php
// signup.php
include 'includes/header.php'; 
// Display success/error messages if coming from signup_process.php
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
?>

<div style="max-width: 500px; margin: 40px auto;">
    <div class="card">
        <h3><i class="fas fa-user-plus"></i> KEC Connect Sign Up</h3>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="includes/signup_process.php" method="POST">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" name="full_name" id="full_name" required>
            </div>
            <div class="form-group">
                <label for="roll_no">Roll Number</label>
                <input type="text" name="roll_no" id="roll_no" placeholder="e.g., 21IT123" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <select name="department" id="department" required>
                    <option value="">-- Select Department --</option>
                    <option value="IT">Information Technology</option>
                    <option value="CSE">Computer Science Engineering</option>
                    <option value="ECE">Electronics and Communication Engg</option>
                    <option value="EEE">Electrical and Electronics Engg</option>
                    <option value="MECH">Mechanical Engineering</option>
                    <option value="CIVIL">Civil Engineering</option>
                    </select>
            </div>
            <div class="form-group">
                <label for="user_type">I am a...</label>
                <select name="user_type" id="user_type" required>
                    <option value="">-- Select Your Role --</option>
                    <option value="junior">Junior (1st/2nd Year)</option>
                    <option value="senior">Senior (3rd/4th Year)</option>
                    <option value="alumni">Alumnus/Alumna</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Register Account</button>
        </form>
    </div>
    <p style="text-align: center; margin-top: 15px;">Already have an account? <a href="login.php" style="color: var(--primary-blue); font-weight: bold;">Login here</a></p>
</div>

<?php include 'includes/footer.php'; ?>