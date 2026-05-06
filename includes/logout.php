<?php
// includes/logout.php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page with a friendly message
header("location: ../login.php?success=You have been successfully logged out.");
exit;
?>