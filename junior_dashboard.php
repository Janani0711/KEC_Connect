<?php
// junior_dashboard.php - Included by dashboard.php
?>

<div class="dashboard-grid">
    <div class="sidebar">
        <div class="card" style="border-left: 5px solid var(--secondary-gold);">
            <h3><i class="fas fa-bullhorn"></i> Your Mentorship Links</h3>
<a href="ask_question.php" class="btn btn-primary" style="width: 100%; margin-top: 15px; margin-bottom: 10px;">
    <i class="fas fa-question-circle"></i> Ask a New Question 
</a>

            
            <p><a href="view_qna.php" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;"><i class="fas fa-list-alt"></i> View Q&A Forum</a></p>
            <p><a href="chat.php" class="btn" style="width: 100%; background: var(--success-green); color: white;"><i class="fas fa-headset"></i> Private Chat</a></p>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h4 style="color: var(--primary-blue);">Campus View: Academic Block</h4>
            <img src="<?php echo $base_url; ?>images/IMG_20250828_213132.jpg" alt="KEC Academic Block" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
        </div>
    </div>
    
    <div class="main-content">
        <h2 style="color: var(--primary-blue); margin-bottom: 20px;">Immediate Resources</h2>
        <div class="feature-panel">
            <div class="card" style="border-top: 4px solid var(--primary-blue);">
                <h3><i class="fas fa-briefcase"></i> Latest Job Opportunities</h3>
                <p>Check out the newest job postings shared exclusively by KEC Alumni.</p>
                <img src="<?php echo $base_url; ?>images/IMG_20250828_212901.jpg" alt="KEC Placement Cell" style="width: 100%; height: 180px; object-fit: cover; border-radius: 5px; margin-top: 10px;">
                <a href="view_opportunities.php?type=job" class="btn btn-secondary" style="margin-top: 15px;">Browse All Openings &rarr;</a>
            </div>

            <div class="card" style="border-top: 4px solid var(--secondary-gold);">
                <h3><i class="fas fa-graduation-cap"></i> Senior Guidance: Q&A</h3>
                <p>Get quick, reliable answers from experienced seniors and alumni.</p>
                <img src="<?php echo $base_url; ?>images/IMG_20250828_213030.jpg" alt="KEC Greenery" style="width: 100%; height: 180px; object-fit: cover; border-radius: 5px; margin-top: 10px;">
                <a href="view_qna.php" class="btn btn-primary" style="margin-top: 15px;">Go to Q&A Forum &rarr;</a>
            </div>
        </div>
    </div>
</div>