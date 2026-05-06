<?php
// post_opportunity.php (Handles form display and processing)
include 'includes/header.php';
require_once __DIR__ . '/includes/db_connect.php'; 

// 1. Authorization Check: Only Alumni can post
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'alumni') {
    header("location: dashboard.php?error=You must be an Alumni to post opportunities.");
    exit;
}

// Determine if posting a Job or a Story (Uses the URL param)
$post_type_logic = isset($_GET['type']) && in_array($_GET['type'], ['job', 'story']) ? $_GET['type'] : 'job';
$is_job = ($post_type_logic === 'job');
$page_title = $is_job ? 'Post New Job/Internship Opportunity' : 'Share Your Success Story';

// 2. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    
    // Using your DB column names:
    $job_title = trim($_POST['job_title']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location'] ?? 'N/A');
    
    // Set the value for the 'job_type' column based on the form type
    $job_type_db_value = $is_job ? trim($_POST['job_category'] ?? 'Full-Time') : 'Story'; 

    // Ensure company_name is set
    $company_name = trim($_POST['company_name'] ?? 'Alumni Success Story');

    // Basic Validation
    if (empty($job_title) || empty($description)) {
        header("location: post_opportunity.php?type=$post_type_logic&error=Title and Description are required.");
        exit;
    }

    // 🛑 CRITICAL FIX: The SQL must reflect your current DB schema (user_id, job_title, company_name, description, location, job_type, posted_at)
    $sql = "INSERT INTO opportunities (user_id, job_title, company_name, description, location, job_type, posted_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())"; // 6 placeholders + NOW() for 7 total columns

    if ($stmt = $conn->prepare($sql)) {
        // 🛑 FINAL FIX: The type string must only have 6 characters to match the 6 variables.
        // i (for user_id), sssss (for 5 strings: title, company, description, location, job_type_db_value)
        $stmt->bind_param("isssss", 
            $user_id, 
            $job_title, 
            $company_name, 
            $description, 
            $location,
            $job_type_db_value // CRITICAL: This holds 'Internship', 'Full-Time', or 'Story'.
        );

        if ($stmt->execute()) {
            $success_msg = $is_job ? 'Opportunity posted successfully!' : 'Success story shared successfully!';
            header("location: view_opportunities.php?type=$post_type_logic&success=" . urlencode($success_msg));
            exit;
        } else {
            header("location: post_opportunity.php?type=$post_type_logic&error=Database error: Could not post opportunity: " . $conn->error);
            exit;
        }
        $stmt->close();
    } else {
        header("location: post_opportunity.php?type=$post_type_logic&error=Database query preparation failed.");
        exit;
    }
}
?>

<div style="max-width: 700px; margin: 50px auto;">
    <div class="card">
        <h3 style="color: var(--primary-blue); margin-bottom: 20px;"><i class="<?php echo $is_job ? 'fas fa-bullhorn' : 'fas fa-feather-alt'; ?>"></i> <?php echo $page_title; ?></h3>

        <form action="post_opportunity.php?type=<?php echo $post_type_logic; ?>" method="POST">
            
            <div class="form-group">
                <label for="job_title"><?php echo $is_job ? 'Job/Internship Title' : 'Story Title / Key Takeaway'; ?></label>
                <input type="text" name="job_title" id="job_title" required>
            </div>

            <?php if ($is_job): ?>
                <div class="form-group">
                    <label for="company_name">Company Name</label>
                    <input type="text" name="company_name" id="company_name" required>
                </div>
                
                <div class="form-group">
                    <label for="job_category">Job Category</label>
                    <select name="job_category" id="job_category" required>
                        <option value="Internship">Internship</option>
                        <option value="Full-Time">Full-Time</option>
                        <option value="Part-Time">Part-Time</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" required>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="description"><?php echo $is_job ? 'Detailed Description/Requirements' : 'Your Full Story/Advice'; ?></label>
                <textarea name="description" id="description" rows="8" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-paper-plane"></i> Submit <?php echo $is_job ? 'Opportunity' : 'Story'; ?>
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>