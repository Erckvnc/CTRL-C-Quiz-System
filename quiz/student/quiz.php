<?php
require_once '../config/db.php';
require_once '../config/session.php';

$quiz_id = intval($_POST['quiz_id'] ?? $_GET['quiz_id'] ?? 0);
$student_name = trim($_POST['student_name'] ?? $_SESSION['student_name'] ?? '');
$student_id = trim($_POST['student_id'] ?? $_SESSION['student_id'] ?? ''); // ✅ Added this line

if ($quiz_id === 0 || empty($student_name) || empty($student_id)) {
    header('Location: index.php');
    exit();
}

$_SESSION['student_name'] = $student_name;
$_SESSION['student_id'] = $student_id; // ✅ Save ID in session
$_SESSION['quiz_id'] = $quiz_id;

$quiz = $conn->query("SELECT * FROM quizzes WHERE id = $quiz_id AND is_active = 1")->fetch_assoc();
if (!$quiz) {
    header('Location: index.php');
    exit();
}

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id ORDER BY id");
$total_questions = $questions->num_rows;

$current_question_num = intval($_GET['q'] ?? 1);
if ($current_question_num < 1 || $current_question_num > $total_questions) {
    $current_question_num = 1;
}

$questions->data_seek($current_question_num - 1);
$current_question = $questions->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz - CTRL C Quiz App</title>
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
            <div class="quiz-card">
                <div class="quiz-progress">
                    <div class="progress-info">
                        <span>Question <?php echo $current_question_num; ?> of <?php echo $total_questions; ?></span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo ($current_question_num / $total_questions) * 100; ?>%"></div>
                    </div>
                </div>

                <div class="question-container">
                    <h2><?php echo htmlspecialchars($current_question['question_text']); ?></h2>

                    <form method="POST" action="submit_answer.php" class="answer-form">
                        <input type="hidden" name="question_id" value="<?php echo $current_question['id']; ?>">
                        <input type="hidden" name="question_num" value="<?php echo $current_question_num; ?>">

                        <div class="options-container">
                            <?php
                            $options = [
                                'A' => $current_question['option_a'],
                                'B' => $current_question['option_b'],
                                'C' => $current_question['option_c'],
                                'D' => $current_question['option_d']
                            ];
                            foreach ($options as $letter => $text):
                            ?>
                                <label class="option-label">
                                    <input type="radio" name="answer" value="<?php echo $letter; ?>" required>
                                    <span class="option-letter"><?php echo $letter; ?></span>
                                    <span class="option-text"><?php echo htmlspecialchars($text); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="quiz-actions">
                            <?php if ($current_question_num > 1): ?>
                                <a href="quiz.php?quiz_id=<?php echo $quiz_id; ?>&q=<?php echo $current_question_num - 1; ?>" class="btn btn-secondary">Back</a>
                            <?php endif; ?>
                            
                            <?php if ($current_question_num < $total_questions): ?>
                                <button type="submit" name="action" value="next" class="btn btn-primary">Next</button>
                            <?php else: ?>
                                <button type="submit" name="action" value="submit" class="btn btn-primary">Submit Quiz</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

