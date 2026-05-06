<?php
// includes/login_process.php
session_start(); // CRITICAL: Must be here to create the session
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll_no = trim($_POST['roll_no']);
    $password = trim($_POST['password']);
    
    // ... (input checks) ...
    
    $sql = "SELECT id, full_name, user_type, password FROM users WHERE roll_no = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $roll_no);
        
        if ($stmt->execute()) {
            $stmt->store_result();
            
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id, $full_name, $user_type, $hashed_password);
                
                if ($stmt->fetch()) {
                    if (password_verify($password, $hashed_password)) {
                        
                        // SUCCESS! Set Session Variables
                        $_SESSION['user_id'] = $id;
                        $_SESSION['full_name'] = $full_name;
                        $_SESSION['user_type'] = $user_type;
                        
                        // Redirect with success message
                        header("location: ../dashboard.php?success=Welcome back, " . urlencode($full_name) . "!");
                        exit;
                        
                    } else {
                        // Password mismatch
                        header("location: ../login.php?error=Invalid Roll Number or Password.");
                        exit;
                    }
                }
            } else {
                // User not found
                header("location: ../login.php?error=Invalid Roll Number or Password.");
                exit;
            }
        } 
        $stmt->close();
    } 
} else {
    header("location: ../login.php");
    exit;
}

$conn->close();
?>