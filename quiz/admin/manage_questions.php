<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireAdmin();

$quiz_id = intval($_GET['id'] ?? 0);
if ($quiz_id === 0) {
    header('Location: quiz_dashboard.php');
    exit();
}

$quiz = $conn->query("SELECT * FROM quizzes WHERE id = $quiz_id")->fetch_assoc();
if (!$quiz) {
    header('Location: quiz_dashboard.php');
    exit();
}

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id ORDER BY id");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question_text = trim($_POST['question_text'] ?? '');
    $option_a = trim($_POST['option_a'] ?? '');
    $option_b = trim($_POST['option_b'] ?? '');
    $option_c = trim($_POST['option_c'] ?? '');
    $option_d = trim($_POST['option_d'] ?? '');
    $correct_answer = trim($_POST['correct_answer'] ?? '');

    if (empty($question_text) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d) || empty($correct_answer)) {
        $error = 'All fields are required';
    } else {
        $stmt = $conn->prepare('INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssss', $quiz_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer);
        
        if ($stmt->execute()) {
            $success = 'Question added successfully';
            $questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id ORDER BY id");
        } else {
            $error = 'Error adding question';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - CTRL C Quiz App</title>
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
                <h2>Manage Questions: <?php echo htmlspecialchars($quiz['title']); ?></h2>

                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <div class="questions-list">
                    <?php $count = 1; while ($q = $questions->fetch_assoc()): ?>
                        <div class="question-item">
                            <div class="question-number">Q<?php echo $count; ?></div>
                            <div class="question-content">
                                <p class="question-text"><?php echo htmlspecialchars($q['question_text']); ?></p>
                                <div class="options-grid">
                                    <div class="option">
                                        <strong>A:</strong> <?php echo htmlspecialchars($q['option_a']); ?>
                                        <?php if ($q['correct_answer'] === 'A'): ?><span class="correct-badge">✓</span><?php endif; ?>
                                    </div>
                                    <div class="option">
                                        <strong>B:</strong> <?php echo htmlspecialchars($q['option_b']); ?>
                                        <?php if ($q['correct_answer'] === 'B'): ?><span class="correct-badge">✓</span><?php endif; ?>
                                    </div>
                                    <div class="option">
                                        <strong>C:</strong> <?php echo htmlspecialchars($q['option_c']); ?>
                                        <?php if ($q['correct_answer'] === 'C'): ?><span class="correct-badge">✓</span><?php endif; ?>
                                    </div>
                                    <div class="option">
                                        <strong>D:</strong> <?php echo htmlspecialchars($q['option_d']); ?>
                                        <?php if ($q['correct_answer'] === 'D'): ?><span class="correct-badge">✓</span><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="question-actions">
                                <a href="delete_question.php?id=<?php echo $q['id']; ?>&quiz_id=<?php echo $quiz_id; ?>" class="btn btn-danger" onclick="return confirm('Delete this question?')">Delete</a>
                            </div>
                        </div>
                        <?php $count++; ?>
                    <?php endwhile; ?>
                </div>

                <form method="POST" class="form-container add-question-form">
                    <h3>Add New Question</h3>
                    
                    <div class="form-group">
                        <label for="question_text">Question *</label>
                        <textarea id="question_text" name="question_text" required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="option_a">Option A *</label>
                            <input type="text" id="option_a" name="option_a" required>
                        </div>
                        <div class="form-group">
                            <label for="option_b">Option B *</label>
                            <input type="text" id="option_b" name="option_b" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="option_c">Option C *</label>
                            <input type="text" id="option_c" name="option_c" required>
                        </div>
                        <div class="form-group">
                            <label for="option_d">Option D *</label>
                            <input type="text" id="option_d" name="option_d" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="correct_answer">Correct Answer *</label>
                        <select id="correct_answer" name="correct_answer" required>
                            <option value="">Select correct answer</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Question</button>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
