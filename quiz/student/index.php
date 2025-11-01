<?php
require_once '../config/db.php';
require_once '../config/session.php';

$active_quiz = $conn->query('SELECT * FROM quizzes WHERE is_active = 1')->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTRL C Quiz App - Student</title>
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
            <div class="start-quiz-card">
                <h2>Learning Assessment</h2>
                
                <?php if ($active_quiz): ?>
                    <p class="quiz-title"><?php echo htmlspecialchars($active_quiz['title']); ?></p>
                    <p class="quiz-description"><?php echo htmlspecialchars($active_quiz['description'] ?? ''); ?></p>
                    
                    <form method="POST" action="quiz.php" class="start-form">
                        <input type="hidden" name="quiz_id" value="<?php echo $active_quiz['id']; ?>">

                        <div class="form-group">
                            <label for="student_name">Student Name</label>
                            <input type="text" id="student_name" name="student_name" required placeholder="Enter your full name">
                        </div>

                        <div class="form-group">
                            <label for="student_id">Student ID</label>
                            <input type="text" id="student_id" name="student_id" required placeholder="Enter your student ID">
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-large">Start Quiz</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="no-quiz-message">
                        <p>No active quiz at the moment.</p>
                        <p>Please check back later or contact your instructor.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
