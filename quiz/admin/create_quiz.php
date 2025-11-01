<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        $error = 'Quiz title is required';
    } else {
        $stmt = $conn->prepare('INSERT INTO quizzes (title, description, created_by) VALUES (?, ?, ?)');
        $stmt->bind_param('ssi', $title, $description, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $quiz_id = $stmt->insert_id;
            header('Location: manage_questions.php?id=' . $quiz_id);
            exit();
        } else {
            $error = 'Error creating quiz';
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
    <title>Create Quiz - CTRL C Quiz App</title>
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
                <h2>Create New Quiz</h2>

                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" class="form-container">
                    <div class="form-group">
                        <label for="title">Quiz Title *</label>
                        <input type="text" id="title" name="title" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Create Quiz</button>
                        <a href="quiz_dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>