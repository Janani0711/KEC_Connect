<?php
// view_qna.php
include 'includes/header.php';
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) { header("location: login.php"); exit; }

$user_type = $_SESSION['user_type'];
$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
$filter_category = isset($_GET['category']) ? $_GET['category'] : 'all';

// --- PHP Logic to Fetch Questions with Answer Counts ---
$questions = [];
$filter_sql = ($filter_category != 'all' && !empty($filter_category)) ? " WHERE q.category = ?" : "";

$sql = "SELECT q.question_id, q.category, q.question_text, q.created_at, u.full_name AS junior_name,
               (SELECT COUNT(*) FROM answers WHERE question_id = q.question_id) AS answer_count
        FROM questions q
        JOIN users u ON q.user_id = u.id
        $filter_sql
        ORDER BY q.created_at DESC";

if ($filter_category != 'all' && !empty($filter_category)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $filter_category);
} else {
    $stmt = $conn->prepare($sql);
}

if ($stmt->execute()) {
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}
$stmt->close();
?>

<h1 style="border-bottom: 2px solid var(--secondary-gold); padding-bottom: 10px; margin-bottom: 20px;">
    <i class="fas fa-comments"></i> KEC Q&A Forum
</h1>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom: 30px;">
    <form action="view_qna.php" method="GET" style="display: flex; gap: 10px; align-items: center;">
        <label for="category" style="font-weight: bold;">Filter by Category:</label>
        <select name="category" id="category" onchange="this.form.submit()" style="padding: 8px; border-radius: 5px;">
            <option value="all" <?php echo $filter_category == 'all' ? 'selected' : ''; ?>>All Categories</option>
            <option value="placements" <?php echo $filter_category == 'placements' ? 'selected' : ''; ?>>Placements / Internship</option>
            <option value="higher_studies" <?php echo $filter_category == 'higher_studies' ? 'selected' : ''; ?>>Higher Studies / Entrance</option>
            <option value="core" <?php echo $filter_category == 'core' ? 'selected' : ''; ?>>Core Subjects</option>
            <option value="it" <?php echo $filter_category == 'it' ? 'selected' : ''; ?>>IT/Coding</option>
            <option value="other" <?php echo $filter_category == 'other' ? 'selected' : ''; ?>>Other</option>
        </select>
        <?php if ($user_type == 'junior'): ?>
            <a href="ask_question.php" class="btn btn-primary" style="margin-left: auto;">
                <i class="fas fa-plus"></i> Ask New Question
            </a>
        <?php endif; ?>
    </form>
</div>

<?php if (empty($questions)): ?>
    <div class="alert" style="background-color: #ffe6cc; color: #cc6600;">
        <i class="fas fa-info-circle"></i> No questions found in this category yet!
    </div>
<?php else: ?>
    <?php foreach ($questions as $q): ?>
        <div class="card" style="border-left: 5px solid <?php echo $q['answer_count'] > 0 ? 'var(--success-green)' : 'var(--error-red)'; ?>;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <a href="question_detail.php?id=<?php echo $q['question_id']; ?>" style="text-decoration: none;">
                        <h4 style="color: var(--primary-blue); margin-bottom: 5px;"><?php echo htmlspecialchars(substr($q['question_text'], 0, 100)) . '...'; ?></h4>
                    </a>
                    <span style="font-size: 0.9em; color: #777;">
                        Asked by <?php echo htmlspecialchars($q['junior_name']); ?> | Category: <span style="font-weight: bold; color: var(--secondary-gold);"><?php echo strtoupper($q['category']); ?></span>
                    </span>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 1.5em; font-weight: bold; color: var(--primary-blue);"><?php echo $q['answer_count']; ?></span>
                    <p style="margin: 0; font-size: 0.9em; color: #555;">Answers</p>
                    <?php if ($user_type == 'senior' || $user_type == 'alumni'): ?>
                        <a href="question_detail.php?id=<?php echo $q['question_id']; ?>#answer-form" class="btn btn-primary btn-sm" style="padding: 5px 10px; font-size: 0.9em; margin-top: 10px;">
                            <i class="fas fa-reply"></i> Reply
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>