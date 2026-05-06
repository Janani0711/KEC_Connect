<?php
// ask_question.php - Form for junior students to submit a question
include 'includes/header.php'; 
// Ensure db_connect is correctly included relative to the current directory
require_once __DIR__ . '/includes/db_connect.php';

// 1. Authorization Check: Only Junior students can ask a question
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'junior') {
    header("location: dashboard.php?error=Only junior students can ask questions.");
    exit;
}

// 2. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    // 🛑 Changed from 'title' to 'category' and from 'content' to 'question_text'
    $category = trim($_POST['category']);
    $question_text = trim($_POST['question_text']);

    if (empty($category) || empty($question_text)) {
        header("location: ask_question.php?error=Category and question content are required.");
        exit;
    }

    // 🛑 CRITICAL FIX: Changed table name to 'questions' and column names to match your schema.
    // Columns in your table: user_id, category, question_text, created_at
    $sql = "INSERT INTO questions (user_id, category, question_text, created_at) 
            VALUES (?, ?, ?, NOW())";

    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters: integer, string, string
        $stmt->bind_param("iss", $user_id, $category, $question_text);

        if ($stmt->execute()) {
            $success_msg = "Your question has been submitted and is awaiting a response.";
            // Assuming view_qna.php exists to view all questions
            header("location: view_qna.php?success=" . urlencode($success_msg)); 
            exit;
        } else {
            // Include database error message for debugging
            header("location: ask_question.php?error=Database error: Could not submit question. Reason: " . $conn->error);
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
                <label for="category">Question Category (e.g., Placement, Higher Studies, Project Help)</label>
                <input type="text" name="category" id="category" required>
            </div>

            <div class="form-group">
                <label for="question_text">Details of your Question</label>
                <textarea name="question_text" id="question_text" rows="6" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <i class="fas fa-upload"></i> Post Question
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>