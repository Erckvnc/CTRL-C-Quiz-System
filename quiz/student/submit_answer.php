<?php
require_once '../config/db.php';
require_once '../config/session.php';

$question_id = intval($_POST['question_id'] ?? 0);
$answer = trim($_POST['answer'] ?? '');
$action = trim($_POST['action'] ?? 'next');
$question_num = intval($_POST['question_num'] ?? 1);
$quiz_id = intval($_SESSION['quiz_id'] ?? 0);

if ($question_id === 0 || empty($answer) || $quiz_id === 0) {
    header('Location: index.php');
    exit();
}

// Store answer in session
if (!isset($_SESSION['answers'])) {
    $_SESSION['answers'] = [];
}
$_SESSION['answers'][$question_id] = $answer;

if ($action === 'submit') {
    // Calculate score
    $questions = $conn->query("SELECT id, correct_answer FROM questions WHERE quiz_id = $quiz_id");
    $score = 0;
    $total = 0;

    while ($q = $questions->fetch_assoc()) {
        $total++;
        $student_answer = $_SESSION['answers'][$q['id']] ?? null;
        $is_correct = $student_answer === $q['correct_answer'];
        if ($is_correct) $score++;
    }

    $percentage = ($score / $total) * 100;
    $student_name = $_SESSION['student_name'];
    $student_id = $_SESSION['student_id']; // ✅ Added this

    // ✅ Insert result (with student_id)
    $stmt = $conn->prepare('INSERT INTO results (quiz_id, student_name, student_id, score, total_questions, percentage) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('issiii', $quiz_id, $student_name, $student_id, $score, $total, $percentage);
    $stmt->execute();
    $result_id = $stmt->insert_id;
    $stmt->close();

    // Insert individual answers
    $questions->data_seek(0);
    while ($q = $questions->fetch_assoc()) {
        $student_answer = $_SESSION['answers'][$q['id']] ?? null;
        $is_correct = $student_answer === $q['correct_answer'] ? 1 : 0;
        
        $stmt = $conn->prepare('INSERT INTO student_answers (result_id, question_id, student_answer, is_correct) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('iisi', $result_id, $q['id'], $student_answer, $is_correct);
        $stmt->execute();
        $stmt->close();
    }

    // Clear session
    unset($_SESSION['answers']);
    unset($_SESSION['student_name']);
    unset($_SESSION['student_id']); // ✅ Clear this too
    unset($_SESSION['quiz_id']);

    header('Location: result.php?id=' . $result_id);
    exit();
} else {
    // Go to next question
    $total_questions = $conn->query("SELECT COUNT(*) as count FROM questions WHERE quiz_id = $quiz_id")->fetch_assoc()['count'];
    $next_question = $question_num + 1;
    
    if ($next_question <= $total_questions) {
        header('Location: quiz.php?quiz_id=' . $quiz_id . '&q=' . $next_question);
    } else {
        header('Location: quiz.php?quiz_id=' . $quiz_id . '&q=' . $total_questions);
    }
    exit();
}
?>
