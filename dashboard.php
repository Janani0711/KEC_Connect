<?php
// dashboard.php
include 'includes/header.php'; // Starts session and checks login status
require_once 'includes/db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}

$user_type = $_SESSION['user_type'];
$user_name = $_SESSION['full_name'];

echo "<h1>Welcome, {$user_name}!</h1>";
echo "<p style='color: var(--secondary-gold); font-weight: bold;'>You are logged in as a: " . strtoupper($user_type) . "</p><hr>";

// Route to the specific dashboard based on user type
switch ($user_type) {
    case 'junior':
        include 'junior_dashboard.php';
        break;
    case 'senior':
        include 'senior_dashboard.php';
        break;
    case 'alumni':
        include 'alumni_dashboard.php';
        break;
    default:
        echo "<div class='alert alert-danger'>Error: Unknown user type.</div>";
        break;
}

include 'includes/footer.php';
?>