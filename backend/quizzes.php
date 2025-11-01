<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

// Fetch quiz data
$quizzes = $conn->query("SELECT question_id, question_text, created_at FROM quiz_questions ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Quizzes List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Total Quizzes</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Question</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($quizzes as $quiz) { ?>
                    <tr>
                        <td><?php echo $quiz['question_id']; ?></td>
                        <td><?php echo $quiz['question_text']; ?></td>
                        <td><?php echo $quiz['created_at']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
