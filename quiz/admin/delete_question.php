<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireAdmin();

$question_id = intval($_GET['id'] ?? 0);
$quiz_id = intval($_GET['quiz_id'] ?? 0);

if ($question_id > 0) {
    $conn->query("DELETE FROM questions WHERE id = $question_id");
}

header('Location: manage-questions.php?id=' . $quiz_id);
exit();
?>
