<?php
// alumni_dashboard.php - Included by dashboard.php
global $base_url; // Ensure the base URL is accessible

?>
<div class="dashboard-grid" style="grid-template-columns: 1fr 2fr;">
    <div class="sidebar">
        <div class="card" style="border-left: 5px solid var(--secondary-gold);">
            <h3><i class="fas fa-handshake"></i> Your Contribution</h3>
            <p><a href="post_opportunity.php?type=job" class="btn btn-primary" style="width: 100%; margin-bottom: 10px;"><i class="fas fa-rocket"></i> Post Job/Internship</a></p>
            <p><a href="post_opportunity.php?type=story" class="btn btn-secondary" style="width: 100%; margin-bottom: 10px;"><i class="fas fa-scroll"></i> Share Success Story</a></p>
            <p><a href="view_qna.php" class="btn" style="width: 100%; background: #e67e22; color: white;"><i class="fas fa-reply-all"></i> Answer Student Questions</a></p>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h4 style="color: var(--primary-blue);">KEC Memories</h4>
            <img src="<?php echo $base_url; ?>images/IMG_20250828_212835.jpg" alt="KEC Campus Fountain" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
        </div>
    </div>
    
    <div class="main-content">
        <div class="card" style="border-left: 5px solid var(--error-red);">
            <h3><i class="fas fa-video"></i> KEC Campus Nostalgia</h3>
            <p>A look back at your college days! Welcome Home!</p>
            <video width="100%" height="400" controls muted loop style="border-radius: 8px; margin-top: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); object-fit: cover;">
                <source src="<?php echo $base_url; ?>video.mp4" type="video/mp4"> 
                Your browser does not support the video tag.
            </video>
        </div>
    </div>
</div>