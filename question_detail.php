<?php
// question_detail.php
include 'includes/header.php';
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) { header("location: login.php"); exit; }

$user_type = $_SESSION['user_type'];
$question_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$question = null;
$answers = [];
$error = '';
$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';

// --- 1. Process Answer Submission (Senior/Alumni only) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['answer_text'])) {
    if ($user_type == 'senior' || $user_type == 'alumni') {
        $answer_text = trim($_POST['answer_text']);
        $answer_user_id = $_SESSION['user_id'];

        if (!empty($answer_text)) {
            $sql = "INSERT INTO answers (question_id, user_id, answer_text) VALUES (?, ?, ?)";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("iis", $question_id, $answer_user_id, $answer_text);
                if ($stmt->execute()) {
                    header("location: question_detail.php?id=$question_id&success=Answer posted successfully!");
                    exit;
                } else {
                    $error = "Failed to submit answer.";
                }
                $stmt->close();
            }
        }
    }
}

// --- 2. Fetch Question Details ---
if ($question_id > 0) {
    $sql_q = "SELECT q.question_id, q.category, q.question_text, q.created_at, u.full_name AS junior_name
              FROM questions q JOIN users u ON q.user_id = u.id WHERE q.question_id = ?";
    if ($stmt_q = $conn->prepare($sql_q)) {
        $stmt_q->bind_param("i", $question_id);
        if ($stmt_q->execute()) {
            $result_q = $stmt_q->get_result();
            if ($result_q->num_rows == 1) {
                $question = $result_q->fetch_assoc();
            }
        }
        $stmt_q->close();
    }
    
    // --- 3. Fetch Answers ---
    $sql_a = "SELECT a.answer_text, a.created_at, u.full_name AS mentor_name, u.user_type
              FROM answers a JOIN users u ON a.user_id = u.id WHERE a.question_id = ? ORDER BY a.created_at ASC";
    if ($stmt_a = $conn->prepare($sql_a)) {
        $stmt_a->bind_param("i", $question_id);
        if ($stmt_a->execute()) {
            $result_a = $stmt_a->get_result();
            while ($row = $result_a->fetch_assoc()) {
                $answers[] = $row;
            }
        }
        $stmt_a->close();
    }
}

if (!$question) {
    echo "<div class='alert alert-danger'>Question not found or invalid ID.</div>";
    include 'includes/footer.php';
    exit;
}
?>

<div style="max-width: 900px; margin: 0 auto;">
    
    <div class="card" style="border-left: 5px solid var(--primary-blue);">
        <h2 style="color: var(--primary-blue);"><?php echo htmlspecialchars($question['question_text']); ?></h2>
        <p style="font-size: 0.9em; color: #777;">
            Asked by **<?php echo htmlspecialchars($question['junior_name']); ?>** on <?php echo date("M d, Y", strtotime($question['created_at'])); ?> 
            | Category: <span style="font-weight: bold; color: var(--secondary-gold);"><?php echo strtoupper($question['category']); ?></span>
        </p>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

    <h3 style="margin-top: 30px; color: var(--dark-text);"><i class="fas fa-check-double"></i> Answers (<?php echo count($answers); ?>)</h3>
    <?php if (empty($answers)): ?>
        <p class="alert" style="background-color: #fce6f0; color: #c4384a;">Be the first to help! No answers posted yet.</p>
    <?php else: ?>
        <?php foreach ($answers as $answer): ?>
            <div class="card" style="margin-bottom: 15px; border-left: 5px solid <?php echo $answer['user_type'] == 'alumni' ? '#e67e22' : '#2ecc71'; ?>;">
                <p><?php echo nl2br(htmlspecialchars($answer['answer_text'])); ?></p>
                <small style="display: block; text-align: right; color: #555;">
                    Answered by **<?php echo htmlspecialchars($answer['mentor_name']); ?>** (<?php echo ucfirst($answer['user_type']); ?>) on <?php echo date("M d, Y", strtotime($answer['created_at'])); ?>
                </small>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($user_type == 'senior' || $user_type == 'alumni'): ?>
        <div class="card" id="answer-form" style="margin-top: 30px;">
            <h3><i class="fas fa-reply-all"></i> Post Your Answer</h3>
            <form action="question_detail.php?id=<?php echo $question_id; ?>" method="POST">
                <input type="hidden" name="question_id" value="<?php echo $question_id; ?>">
                <div class="form-group">
                    <label for="answer_text">Share your knowledge:</label>
                    <textarea name="answer_text" id="answer_text" rows="6" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-share"></i> Submit Answer</button>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>