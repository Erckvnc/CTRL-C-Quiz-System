<?php
require_once '../config/db.php';
require_once '../config/session.php';

$result_id = intval($_GET['id'] ?? 0);
if ($result_id === 0) {
    header('Location: index.php');
    exit();
}

$result = $conn->query("SELECT * FROM results WHERE id = $result_id")->fetch_assoc();
if (!$result) {
    header('Location: index.php');
    exit();
}

$answers = $conn->query("
    SELECT sa.*, q.question_text, q.correct_answer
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
    <title>Quiz Result - CTRL C Quiz App</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="student-page">
    <div class="student-container">
        <header class="student-header">
            <div class="logo">
                <div class="logo-icon">C</div>
                <h1>CTRL C Quiz App</h1>
            </div>
        </header>

        <main class="student-main">
            <div class="result-card">
                <h2>Quiz Completed!</h2>

                <div class="result-summary">
                    <div class="score-display">
                        <div class="score-number"><?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?> Correct</div>
                        <div class="score-percentage"><?php echo number_format($result['percentage'], 1); ?>%</div>
                        <div class="score-feedback">
                            <?php
                            $percentage = $result['percentage'];
                            if ($percentage >= 80) {
                                echo 'Excellent Job!';
                            } elseif ($percentage >= 60) {
                                echo 'Good Job!';
                            } elseif ($percentage >= 40) {
                                echo 'Keep Practicing!';
                            } else {
                                echo 'Try Again!';
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="answers-review">
                    <h3>Answer Review</h3>
                    <?php $count = 1; while ($answer = $answers->fetch_assoc()): ?>
                        <div class="answer-review-item <?php echo $answer['is_correct'] ? 'correct' : 'incorrect'; ?>">
                            <div class="review-header">
                                <span class="question-num">Q<?php echo $count; ?></span>
                                <span class="review-status"><?php echo $answer['is_correct'] ? '✓ Correct' : '✗ Incorrect'; ?></span>
                            </div>
                            <p class="review-question"><?php echo htmlspecialchars($answer['question_text']); ?></p>
                            <div class="review-answers">
                                <p><strong>Your Answer:</strong> <?php echo $answer['student_answer']; ?></p>
                                <p><strong>Correct Answer:</strong> <?php echo $answer['correct_answer']; ?></p>
                            </div>
                        </div>
                        <?php $count++; ?>
                    <?php endwhile; ?>
                </div>

                <div class="result-actions">
                    <a href="index.php" class="btn btn-primary btn-large">Back to Home</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
