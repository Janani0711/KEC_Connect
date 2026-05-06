<?php
// includes/header.php
session_start(); // 🛑 CRITICAL FIX: Must be the very first thing called to enable $_SESSION

// Detect the base URL dynamically for hosting
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$script_path = str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
$base_url = $protocol . "://" . $host . $script_path;

$is_logged_in = isset($_SESSION['user_id']);
$user_type = $_SESSION['user_type'] ?? 'guest';

// Get global messages from URL for floating alert
$global_success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
$global_error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KEC Connect - Connecting Students and Alumni</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .floating-alert {
            position: fixed; top: 80px; right: 20px; z-index: 2000; padding: 15px 25px; border-radius: 8px; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); animation: fadeInOut 5s forwards; max-width: 400px;
        }
        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateY(-20px); } 10% { opacity: 1; transform: translateY(0); } 
            90% { opacity: 1; transform: translateY(0); } 100% { opacity: 0; transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav-content">
            <div class="logo">
                <a href="<?php echo $base_url; ?>index.php">
                    <img src="<?php echo $base_url; ?>images/header.jpg" alt="KEC Connect Logo"> 
                </a>
            </div>
            <nav>
                <ul>
                    <?php if ($is_logged_in): ?>
                        <li><a href="<?php echo $base_url; ?>dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li><a href="<?php echo $base_url; ?>chat.php"><i class="fas fa-comments"></i> Chat</a></li>
                        <li><a href="<?php echo $base_url; ?>view_qna.php"><i class="fas fa-question-circle"></i> Q&A</a></li>
                        <li><a href="<?php echo $base_url; ?>view_opportunities.php"><i class="fas fa-briefcase"></i> Opportunities</a></li>
                        <li><a href="<?php echo $base_url; ?>includes/logout.php" class="btn btn-primary"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $base_url; ?>index.php">Home</a></li>
                        <li><a href="<?php echo $base_url; ?>login.php" class="btn btn-secondary">Login</a></li>
                        <li><a href="<?php echo $base_url; ?>signup.php" class="btn btn-primary">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <?php if ($global_success): ?>
        <div class="floating-alert alert-success"><i class="fas fa-check-circle"></i> **Success:** <?php echo $global_success; ?></div>
    <?php endif; ?>
    <?php if ($global_error): ?>
        <div class="floating-alert alert-danger"><i class="fas fa-exclamation-triangle"></i> **Error:** <?php echo $global_error; ?></div>
    <?php endif; ?>

    <main class="container" style="padding-top: 20px;">