<?php
// includes/answer_process.php

session_start();
// Security check: ensure a senior is logged in
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== 'senior') {
    header("location: ../login.php");
    exit();
}

if (isset($_POST["submit"])) {

    // Get the data from the form
    $answer_text = $_POST["answer_text"];
    $question_id = $_POST["question_id"];
    // Get the senior's ID from the session
    $user_id = $_SESSION["user_id"]; 

    // Validation
    if (empty($answer_text)) {
        header("location: ../answer_question.php?id=$question_id&error=empty");
        exit();
    }

    // Connect to database and save the answer
    require_once 'db_connect.php';

    $sql = "INSERT INTO answers (question_id, user_id, answer_text) VALUES (?, ?, ?);";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../dashboard.php?error=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "iis", $question_id, $user_id, $answer_text);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Success! Redirect back to the senior's dashboard.
    header("location: ../dashboard.php?answer=success");
    exit();

} else {
    // If accessed directly, redirect away
    header("location: ../dashboard.php");
    exit();
}