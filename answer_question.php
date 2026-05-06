<?php
// answer_question.php

session_start();
// Make sure user is a logged-in senior
if (!isset($_SESSION["user_id"]) || $_SESSION["user_type"] !== 'senior') {
    header("location: login.php");
    exit();
}

require_once 'includes/db_connect.php';

// Get the question ID from the URL (e.g., ?id=5)
$question_id = $_GET['id'];

// Fetch the specific question from the database to display it
$sql = "SELECT questions.*, users.full_name 
        FROM questions 
        JOIN users ON questions.user_id = users.id 
        WHERE questions.question_id = ?;";
$stmt = mysqli_stmt_init($conn);

if (!mysqli_stmt_prepare($stmt, $sql)) {
    die("SQL error");
}

mysqli_stmt_bind_param($stmt, "i", $question_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$question = mysqli_fetch_assoc($result);

// If no question is found with that ID, redirect back to the dashboard
if (!$question) {
    header("location: dashboard.php?error=notfound");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Answer Question</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Respond to a Junior's Question</h1>
        <a href="dashboard.php" class="back-link">&larr; Back to Dashboard</a>

        <div class="question-to-answer">
            <h3>Question from <?php echo htmlspecialchars($question['full_name']); ?></h3>
            <span class="question-category"><?php echo htmlspecialchars($question['category']); ?></span>
            <p><?php echo htmlspecialchars($question['question_text']); ?></p>
        </div>

        <form action="includes/answer_process.php" method="POST" class="feature-form">
            <label for="answer_text">Your Answer:</label>
            <textarea name="answer_text" id="answer_text" rows="8" placeholder="Provide a helpful and detailed answer..." required></textarea>
            
            <input type="hidden" name="question_id" value="<?php echo $question['question_id']; ?>">
            
            <button type="submit" name="submit">Submit Answer</button>
        </form>

    </div>
</body>
</html>