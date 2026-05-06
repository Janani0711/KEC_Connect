<?php
// ask_question.php - Form for junior students to submit a question
include 'includes/header.php'; 
require_once __DIR__ . '/includes/db_connect.php';

// 1. Authorization Check: Only Junior students can ask a question
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'junior') {
    header("location: dashboard.php?error=Only junior students can ask questions.");
    exit;
}

// 2. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        header("location: ask_question.php?error=Title and content are required.");
        exit;
    }

    // Insert question into the 'questions' table
    $sql = "INSERT INTO questions (user_id, category, question_text, created_at, status) 
            VALUES (?, ?, ?, NOW(), 'pending')";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("iss", $user_id, $title, $content);

        if ($stmt->execute()) {
            $success_msg = "Your question has been submitted and is awaiting a response from a senior/alumnus.";
            header("location: view_qna.php?success=" . urlencode($success_msg));
            exit;
        } else {
            header("location: ask_question.php?error=Database error: Could not submit question: " . $conn->error);
            exit;
        }
        $stmt->close();
    } else {
        header("location: ask_question.php?error=Database query preparation failed.");
        exit;
    }
}
?>

<div style="max-width: 600px; margin: 50px auto;">
    <div class="card" style="border-left: 5px solid var(--primary-blue);">
        <h3 style="color: var(--primary-blue); margin-bottom: 20px;"><i class="fas fa-question-circle"></i> Submit a New Question</h3>
        <p style="color: #666; margin-bottom: 15px;">Ask seniors or alumni for academic, career, or college advice.</p>

        <form action="ask_question.php" method="POST">
            
            <div class="form-group">
                <label for="title">Question Title (Be Specific)</label>
                <input type="text" name="title" id="title" required>
            </div>

            <div class="form-group">
                <label for="content">Details of your Question</label>
                <textarea name="content" id="content" rows="6" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-upload"></i> Post Question
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>