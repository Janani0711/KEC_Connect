<?php
// includes/post_job_process.php
session_start();

// Security: Ensure user is a logged-in alumnus
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== 'alumni') {
    header("location: ../login.php");
    exit();
}

if (isset($_POST["submit"])) {
    // Get data from form
    $user_id = $_SESSION["user_id"];
    $job_title = $_POST["job_title"];
    $company_name = $_POST["company_name"];
    $job_type = $_POST["job_type"];
    $location = $_POST["location"];
    $description = $_POST["description"];
    $apply_link = $_POST["apply_link"];

    // Basic validation
    if (empty($job_title) || empty($company_name) || empty($apply_link)) {
        header("location: ../dashboard.php?error=emptyfields");
        exit();
    }

    require_once 'db_connect.php';

    $sql = "INSERT INTO opportunities (user_id, job_title, company_name, job_type, location, description, apply_link) VALUES (?, ?, ?, ?, ?, ?, ?);";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../dashboard.php?error=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "issssss", $user_id, $job_title, $company_name, $job_type, $location, $description, $apply_link);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("location: ../dashboard.php?post=success");
    exit();

} else {
    header("location: ../dashboard.php");
    exit();
}