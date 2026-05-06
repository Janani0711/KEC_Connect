<?php
// view_opportunities.php
include 'includes/header.php'; 
require_once __DIR__ . '/includes/db_connect.php'; 

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("location: login.php?error=You must be logged in to view opportunities.");
    exit;
}

// Determine the content type (job or story) based on the URL parameter
$type_filter = isset($_GET['type']) && in_array($_GET['type'], ['job', 'story']) ? $_GET['type'] : 'job';

$page_title = ($type_filter == 'job') ? 'Job & Internship Opportunities' : 'Alumni Success Stories';
$icon_type = ($type_filter == 'job') ? 'fas fa-briefcase' : 'fas fa-scroll';

// 2. Prepare and Execute SQL Query
// 🛑 FIX: The filtering condition uses YOUR COLUMN: WHERE o.job_type = ?
// 🛑 FIX: The SELECT statement uses YOUR COLUMNS: job_title, company_name, posted_at
$sql = "SELECT o.id, o.job_title, o.job_type, o.company_name, o.posted_at, o.location, u.full_name AS alumni_name 
        FROM opportunities o
        JOIN users u ON o.user_id = u.id
        WHERE o.job_type = ? OR (o.job_type = 'Internship' AND ?) OR (o.job_type = 'Full-Time' AND ?) OR (o.job_type = 'Part-Time' AND ?)";

// The filtering logic must be updated because 'job' is not a stored value, 
// but rather a collection of values ('Internship', 'Full-Time', 'Part-Time').
$filter_value = ($type_filter == 'story') ? 'Story' : 'Job_Placeholder'; // Placeholder that won't match any single type
$is_job_query = ($type_filter == 'job') ? 1 : 0;
$is_story_query = ($type_filter == 'story') ? 1 : 0;

if ($type_filter == 'job') {
    // If requesting 'job', we match any of the ENUM values for jobs
    $sql = "SELECT o.id, o.job_title, o.job_type, o.company_name, o.posted_at, o.location, u.full_name AS alumni_name 
            FROM opportunities o
            JOIN users u ON o.user_id = u.id
            WHERE o.job_type IN ('Internship', 'Full-Time', 'Part-Time')
            ORDER BY o.posted_at DESC";
} else {
    // If requesting 'story', we match 'Story'
     $sql = "SELECT o.id, o.job_title, o.job_type, o.company_name, o.posted_at, o.location, u.full_name AS alumni_name 
            FROM opportunities o
            JOIN users u ON o.user_id = u.id
            WHERE o.job_type = 'Story'
            ORDER BY o.posted_at DESC";
}

$opportunities = [];
$page_error = '';
if ($stmt = $conn->prepare($sql)) {
    // Bind parameters only if needed (only 'story' needs binding now)
    if ($type_filter == 'story') {
        // No binding needed if we use the IN clause above.
    }
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $opportunities[] = $row;
        }
    } else {
        $page_error = "Error fetching data: " . $conn->error;
    }
    $stmt->close();
} else {
    $page_error = "Database query preparation failed.";
}

// UI variables for KEC theming
$type_color = ($type_filter == 'job') ? 'var(--primary-blue)' : 'var(--secondary-gold)';
?>

<div style="max-width: 1000px; margin: 0 auto;">
    
    <div class="card" style="border-left: 5px solid <?php echo $type_color; ?>;">
        <h1 style="color: var(--primary-blue); margin-bottom: 5px;"><i class="<?php echo $icon_type; ?>"></i> <?php echo $page_title; ?></h1>
        <p style="color: #555;">Browse the latest postings from our successful KEC Alumni community.</p>
    </div>

    <?php 
    if ($page_error): ?>
        <div class="alert alert-danger" style="grid-column: 1 / 3; text-align: center; margin-top: 20px;">
            <?php echo $page_error; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'alumni'): ?>
        <div style="text-align: right; margin: 20px 0;">
            <a href="post_opportunity.php?type=<?php echo $type_filter; ?>" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Post New <?php echo ($type_filter == 'job' ? 'Opportunity' : 'Story'); ?>
            </a>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px;">
        <?php if (empty($opportunities)): ?>
            <div class="alert alert-info" style="grid-column: 1 / 3; text-align: center;">
                No <?php echo strtolower($page_title); ?> posted yet. 
            </div>
        <?php endif; ?>

        <?php foreach ($opportunities as $op): ?>
            <?php 
                $card_color = ($type_filter == 'job') ? 'var(--success-green)' : 'var(--secondary-gold)'; 
                $op_image = ($type_filter == 'job') ? 'IMG_20250828_21332.png' : 'IMG_20250828_213007.png'; 
            ?>
            <div class="card opportunity-card" style="border-top: 4px solid <?php echo $card_color; ?>;">
                
                <h4 style="color: var(--primary-blue); margin-bottom: 5px;">
                    <?php echo htmlspecialchars($op['job_title']); ?>
                </h4>
                
                <p style="font-size: 0.9em; color: #777; margin-bottom: 10px;">
                    <i class="fas fa-user-tie"></i> Posted by <?php echo htmlspecialchars($op['alumni_name']); ?> on <?php echo date("M d, Y", strtotime($op['posted_at'])); ?>
                </p>
                
            <div class="opportunity-image" style="text-align: center; margin-bottom: 10px;">
    <i class="fas fa-briefcase" style="font-size: 40px; color: var(--primary-blue);"></i>
</div>

                <?php if ($type_filter == 'job'): ?>
                    <p style="font-weight: bold; color: <?php echo $card_color; ?>;">
                        <i class="fas fa-building"></i> Company: <?php echo htmlspecialchars($op['company_name']); ?>
                    </p>
                    <p style="font-size: 0.9em; color: var(--primary-blue);">
                        <i class="fas fa-tag"></i> Type: <?php echo htmlspecialchars($op['job_type']); ?> | 
                        <i class="fas fa-map-marker-alt"></i> Location: <?php echo htmlspecialchars($op['location']); ?>
                    </p>
                <?php endif; ?>

                <div style="margin-top: 15px;">
                    <a href="opportunity_detail.php?id=<?php echo $op['id']; ?>" class="btn btn-primary" style="padding: 8px 15px;">
                        View Details &rarr;
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>