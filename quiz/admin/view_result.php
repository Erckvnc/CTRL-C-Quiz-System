<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireAdmin();

$result_id = intval($_GET['id'] ?? 0);
if ($result_id === 0) {
    header('Location: quiz_dashboard.php');
    exit();
}

$result = $conn->query("SELECT * FROM results WHERE id = $result_id")->fetch_assoc();
if (!$result) {
    header('Location: quiz_dashboard.php');
    exit();
}

$answers = $conn->query("
    SELECT sa.*, q.question_text, q.correct_answer, q.option_a, q.option_b, q.option_c, q.option_d
    FROM student_answers sa
    JOIN questions q ON sa.question_id = q.id
    WHERE sa.result_id = $result_id
    ORDER BY q.id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Result - CTRL C Quiz App</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <header class="admin-header">
            <div class="header-content">
                <div class="logo-small">
                    <div class="logo-icon">C</div>
                    <span>CTRL C Quiz</span>
                </div>
                <a href="quiz_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </header>

        <main class="admin-main">
            <section class="admin-section">
                <h2>Student Result Details</h2>

                <div class="result-summary">
                    <div class="summary-item">
                        <label>Student Name:</label>
                        <span><?php echo htmlspecialchars($result['student_name']); ?></span>
                    </div>
                    <div class="summary-item">
                        <label>Score:</label>
                        <span><?php echo $result['score'] . '/' . $result['total_questions']; ?></span>
                    </div>
                    <div class="summary-item">
                        <label>Percentage:</label>
                        <span><?php echo number_format($result['percentage'], 2); ?>%</span>
                    </div>
                    <div class="summary-item">
                        <label>Submitted:</label>
                        <span><?php echo date('M d, Y H:i:s', strtotime($result['submitted_at'])); ?></span>
                    </div>
                </div>

                <div class="answers-list">
                    <?php $count = 1; while ($answer = $answers->fetch_assoc()): ?>
                        <div class="answer-item <?php echo $answer['is_correct'] ? 'correct' : 'incorrect'; ?>">
                            <div class="answer-header">
                                <h3>Question <?php echo $count; ?></h3>
                                <span class="answer-status"><?php echo $answer['is_correct'] ? '✓ Correct' : '✗ Incorrect'; ?></span>
                            </div>
                            <p class="question-text"><?php echo htmlspecialchars($answer['question_text']); ?></p>
                            <div class="answer-options">
                                <p><strong>Student's Answer:</strong> <?php echo $answer['student_answer']; ?></p>
                                <p><strong>Correct Answer:</strong> <?php echo $answer['correct_answer']; ?></p>
                            </div>
                        </div>
                        <?php $count++; ?>
                    <?php endwhile; ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
