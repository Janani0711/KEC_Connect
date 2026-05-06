<?php
// senior_dashboard.php - Included by dashboard.php

// Ensure $base_url is available from header.php
global $base_url;
?>

<div class="dashboard-grid">
    <div class="sidebar">
        <div class="card" style="border-left: 5px solid var(--success-green);">
            <h3><i class="fas fa-hand-holding-heart"></i> Your Role: Mentor</h3>
            <p>Your experience is valuable! Help guide the junior batches with their academic and career queries.</p>
            
            <a href="view_qna.php" class="btn btn-primary" style="width: 100%; margin-top: 15px; margin-bottom: 10px;">
                <i class="fas fa-reply-all"></i> Answer Pending Questions
            </a>
            <a href="chat.php" class="btn btn-secondary" style="width: 100%;">
                <i class="fas fa-comments"></i> Check Private Messages
            </a>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h4 style="color: var(--primary-blue);"><i class="fas fa-tree"></i> Campus Serenity</h4>
            <img src="<?php echo $base_url; ?>images/IMG_20250828_213030.jpg" alt="KEC Green Walkway" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
        </div>
    </div>
    
    <div class="main-content">
        <h2 style="color: var(--primary-blue); margin-bottom: 20px;">Senior Resources & Opportunities</h2>
        
        <div class="feature-panel">
            <div class="card" style="border-top: 4px solid var(--primary-blue);">
                <h3><i class="fas fa-briefcase"></i> Placement Opportunities</h3>
                <p>Access exclusive job postings and internship news shared by KEC alumni network.</p>
                <img src="<?php echo $base_url; ?>images/IMG_20250828_213132.jpg" alt="KEC Academic Building" style="width: 100%; height: 180px; object-fit: cover; border-radius: 5px; margin-top: 10px;">
                <a href="view_opportunities.php?type=job" class="btn btn-primary" style="margin-top: 15px;">
                    View Job Listings &rarr;
                </a>
            </div>

            <div class="card" style="border-top: 4px solid var(--secondary-gold);">
                <h3><i class="fas fa-trophy"></i> Alumni Success Stories</h3>
                <p>Read inspiring career journeys and advice from those who walked the halls before you.</p>
                <img src="<?php echo $base_url; ?>images/IMG_20250828_212928.jpg" alt="KEC Campus Success" style="width: 100%; height: 180px; object-fit: cover; border-radius: 5px; margin-top: 10px;">
                <a href="view_opportunities.php?type=story" class="btn btn-secondary" style="margin-top: 15px;">
                    Read Success Stories &rarr;
                </a>
            </div>
        </div>
    </div>
</div>