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
    header('Location: dashboard.php');
    exit();
}

$results = $conn->query("SELECT * FROM results WHERE quiz_id = $quiz_id ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Results - CTRL C Quiz App</title>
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
                <h2>Results: <?php echo htmlspecialchars($quiz['title']); ?></h2>

                <div class="results-table-container">
                    <table class="results-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Student ID</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($result = $results->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($result['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($result['student_id'] ?? 'N/A'); ?></td>
                                    <td><?php echo $result['score'] . '/' . $result['total_questions']; ?></td>
                                    <td><?php echo number_format($result['percentage'], 2); ?>%</td>
                                    <td><?php echo date('M d, Y H:i', strtotime($result['submitted_at'])); ?></td>
                                    <td>
                                        <a href="view_result.php?id=<?php echo $result['id']; ?>" class="btn btn-secondary">View</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
