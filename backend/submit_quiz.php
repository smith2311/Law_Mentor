<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$student_id = $_SESSION['student_id'];
$answers = $_POST['answers'];
$total_questions = count($answers);
$correct_answers = 0;

// Insert attempt
$con->prepare("INSERT INTO quiz_attempts (id, start_time, status) VALUES (?, NOW(), 'completed')")
    ->execute([$student_id]);
$attempt_id = $con->lastInsertId();

foreach ($answers as $question_id => $selected_option) {
    $query = $con->prepare("SELECT correct_option FROM quiz_questions WHERE question_id = ?");
    $query->execute([$question_id]);
    $correct_option = $query->fetchColumn();

    $is_correct = ($correct_option === $selected_option) ? 1 : 0;
    if ($is_correct) {
        $correct_answers++;
    }

    $con->prepare("INSERT INTO quiz_answers (attempt_id, question_id, selected_option, is_correct) VALUES (?, ?, ?, ?)")
        ->execute([$attempt_id, $question_id, $selected_option, $is_correct]);
}

// Calculate score
$score = ($correct_answers / $total_questions) * 100;

// Insert result
$con->prepare("INSERT INTO quiz_results (attempt_id, id, total_questions, correct_answers, score, completion_time) VALUES (?, ?, ?, ?, ?, NOW())")
    ->execute([$attempt_id, $student_id, $total_questions, $correct_answers, $score]);

header("Location: quiz_results.php?attempt_id=$attempt_id");
exit();
?>
