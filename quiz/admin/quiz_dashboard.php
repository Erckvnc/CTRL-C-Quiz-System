<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireAdmin();

$quizzes = $conn->query('SELECT * FROM quizzes ORDER BY created_at DESC');
$total_quizzes = $quizzes->num_rows;
$total_results = $conn->query('SELECT COUNT(*) as count FROM results')->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CTRL C Quiz App</title>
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
                <div class="header-actions">
                    <span class="user-info"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="logout.php" class="btn btn-secondary">Logout</a>
                </div>
            </div>
        </header>

        <main class="admin-main">
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_quizzes; ?></div>
                    <div class="stat-label">Total Quizzes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_results; ?></div>
                    <div class="stat-label">Student Results</div>
                </div>
            </div>

            <section class="admin-section">
                <div class="section-header">
                    <h2>Quizzes</h2>
                    <a href="create_quiz.php" class="btn btn-primary">+ New Quiz</a>
                </div>

                <div class="quizzes-list">
                    <?php while ($quiz = $quizzes->fetch_assoc()): ?>
                        <div class="quiz-item">
                            <div class="quiz-info">
                                <h3><?php echo htmlspecialchars($quiz['title']); ?></h3>
                                <p><?php echo htmlspecialchars($quiz['description'] ?? 'No description'); ?></p>
                                <span class="quiz-status <?php echo $quiz['is_active'] ? 'active' : 'inactive'; ?>">
                                    <?php echo $quiz['is_active'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </div>
                            <div class="quiz-actions">
                                <a href="edit_quiz.php?id=<?php echo $quiz['id']; ?>" class="btn btn-secondary">Edit</a>
                                <a href="manage_questions.php?id=<?php echo $quiz['id']; ?>" class="btn btn-secondary">Questions</a>
                                <a href="quiz_results.php?id=<?php echo $quiz['id']; ?>" class="btn btn-secondary">Results</a>
                                <a href="toggle_quiz.php?id=<?php echo $quiz['id']; ?>" class="btn btn-<?php echo $quiz['is_active'] ? 'danger' : 'success'; ?>">
                                    <?php echo $quiz['is_active'] ? 'Stop' : 'Start'; ?>
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
