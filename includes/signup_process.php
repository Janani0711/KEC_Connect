<?php
// includes/signup_process.php
session_start(); 
require_once 'db_connect.php'; // Path is correct because it's in the same /includes/ folder

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll_no = trim($_POST['roll_no']);
    $full_name = trim($_POST['full_name']);
    $department = $_POST['department'];
    $user_type = $_POST['user_type'];
    $password = $_POST['password'];

    if (empty($roll_no) || empty($full_name) || empty($password) || empty($department) || empty($user_type)) {
        header("location: ../signup.php?error=All fields are required for registration.");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (roll_no, full_name, department, user_type, password) VALUES (?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssss", $roll_no, $full_name, $department, $user_type, $hashed_password);
        
        if ($stmt->execute()) {
            header("location: ../login.php?success=Account created successfully! Please log in.");
            exit;
        } else {
            // Error handling for duplicate entry
            if ($conn->errno == 1062) {
                 header("location: ../signup.php?error=This Roll Number is already registered.");
            } else {
                 header("location: ../signup.php?error=Oops! Database error occurred. Please check your table structure.");
            }
            exit;
        }
        $stmt->close();
    }
} else {
    header("location: ../signup.php");
    exit;
}
$conn->close();
?>