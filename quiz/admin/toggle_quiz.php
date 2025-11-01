<?php
require_once '../config/db.php';
require_once '../config/session.php';
requireAdmin();

$quiz_id = intval($_GET['id'] ?? 0);
if ($quiz_id === 0) {
    header('Location: quiz_dashboard.php');
    exit();
}

$quiz = $conn->query("SELECT is_active FROM quizzes WHERE id = $quiz_id")->fetch_assoc();
if ($quiz) {
    $new_status = $quiz['is_active'] ? 0 : 1;
    $conn->query("UPDATE quizzes SET is_active = $new_status WHERE id = $quiz_id");
}

header('Location: quiz_dashboard.php');
exit();
?>
