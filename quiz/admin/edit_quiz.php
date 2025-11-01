<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireAdmin();

$error = '';
$success = '';
$quiz = null;

$quiz_id = $_GET['id'] ?? null;

if (!$quiz_id) {
    header('Location: quiz_dashboard.php');
    exit();
}

// Fetch quiz details
$stmt = $conn->prepare('SELECT * FROM quizzes WHERE id = ? AND created_by = ?');
$stmt->bind_param('ii', $quiz_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$quiz = $result->fetch_assoc();
$stmt->close();

if (!$quiz) {
    header('Location: quiz_dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        $error = 'Quiz title is required';
    } else {
        $stmt = $conn->prepare('UPDATE quizzes SET title = ?, description = ? WHERE id = ? AND created_by = ?');
        $stmt->bind_param('ssii', $title, $description, $quiz_id, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $success = 'Quiz updated successfully';
            $quiz['title'] = $title;
            $quiz['description'] = $description;
        } else {
            $error = 'Error updating quiz';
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
    <title>Edit Quiz - CTRL C Quiz App</title>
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
                <h2>Edit Quiz</h2>

                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" class="form-container">
                    <div class="form-group">
                        <label for="title">Quiz Title *</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($quiz['title']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($quiz['description']); ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Quiz</button>
                        <a href="manage_questions.php?id=<?php echo $quiz_id; ?>" class="btn btn-secondary">Manage Questions</a>
                        <a href="quiz_dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
