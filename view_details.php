<?php
// view_details.php
include 'includes/header.php';
require_once __DIR__ . '/includes/db_connect.php';

// 1. Get the opportunity ID from the URL
$opportunity_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($opportunity_id === 0) {
    header("location: view_opportunities.php?error=Invalid opportunity selected.");
    exit;
}

// 2. Fetch the specific opportunity details
// Note: We include users.full_name to show who posted it.
$sql = "SELECT 
            o.*, 
            u.full_name 
        FROM 
            opportunities o
        JOIN 
            users u ON o.user_id = u.id
        WHERE 
            o.id = ?";

$opportunity = null;

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $opportunity_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $opportunity = $result->fetch_assoc();
    }
    $stmt->close();
}
$conn->close();

if (!$opportunity) {
    header("location: view_opportunities.php?error=Opportunity not found.");
    exit;
}

// Determine if it's a job/internship or a success story
$is_story = ($opportunity['job_type'] === 'Story');
$page_title = $is_story ? 'Success Story Details' : 'Opportunity Details';

// Use the base URL for the return link
$base_url = 'http://localhost/KEC_CONNECT/'; 
?>

<div style="max-width: 900px; margin: 30px auto;">
    <a href="<?php echo $base_url; ?>view_opportunities.php" class="btn btn-secondary" style="margin-bottom: 20px;">
        <i class="fas fa-arrow-left"></i> Back to All Opportunities
    </a>
    
    <div class="card opportunity-detail-card">
        <h2 style="color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($opportunity['job_title']); ?>
        </h2>
        
        <div class="meta-data" style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 0.9em; color: #666;">
            <?php if (!$is_story): ?>
                <span><i class="fas fa-building"></i> **Company:** <?php echo htmlspecialchars($opportunity['company_name']); ?></span>
            <?php endif; ?>
            <span><i class="fas fa-user-circle"></i> **Posted By:** <?php echo htmlspecialchars($opportunity['full_name']); ?></span>
            <span><i class="fas fa-clock"></i> **Posted On:** <?php echo date('M d, Y', strtotime($opportunity['posted_at'])); ?></span>
        </div>

        <div class="details-body">
            
            <h3 style="margin-top: 20px; color: #333;"><i class="fas fa-info-circle"></i> <?php echo $is_story ? 'Full Story / Advice' : 'Job Description & Requirements'; ?></h3>
            <p style="white-space: pre-wrap; line-height: 1.6; margin-top: 10px;"><?php echo htmlspecialchars($opportunity['description']); ?></p>
            
            <?php if (!$is_story): ?>
                <h3 style="margin-top: 30px; color: #333;"><i class="fas fa-map-marker-alt"></i> Location & Type</h3>
                <p>
                    **Job Type:** <span class="badge type-<?php echo strtolower($opportunity['job_type']); ?>"><?php echo htmlspecialchars($opportunity['job_type']); ?></span>
                </p>
                <p>
                    **Location:** <?php echo htmlspecialchars($opportunity['location']); ?>
                </p>
            <?php endif; ?>
        </div>
        
        <?php if (!$is_story): ?>
            <div class="apply-section" style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <a href="#" class="btn btn-success btn-lg" style="width: 100%;" onclick="alert('This link would typically redirect to the external application page or contact form.'); return false;">
                    <i class="fas fa-paper-plane"></i> Apply Now
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>