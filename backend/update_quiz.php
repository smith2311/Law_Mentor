<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: manage_quiz.php');
    exit;
}

$id = $_GET['id'];
$query = $conn->prepare("SELECT * FROM quiz_questions WHERE question_id = ?");
$query->execute([$id]);
$question = $query->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question_text = $_POST['question_text'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct_option = $_POST['correct_option'];

    $stmt = $conn->prepare("UPDATE quiz_questions SET question_text = ?, option_a = ?, option_b = ?, option_c = ?, option_d = ?, correct_option = ? WHERE question_id = ?");
    if ($stmt->execute([$question_text, $option_a, $option_b, $option_c, $option_d, $correct_option, $id])) {
        echo "<script>alert('Question updated successfully!'); window.location.href='manage_quiz.php';</script>";
    } else {
        echo "<script>alert('Failed to update question.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update Quiz Question</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Update Quiz Question</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Question:</label>
                <textarea class="form-control" name="question_text" required><?php echo $question['question_text']; ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Option A:</label>
                <input type="text" class="form-control" name="option_a" required value="<?php echo $question['option_a']; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Option B:</label>
                <input type="text" class="form-control" name="option_b" required value="<?php echo $question['option_b']; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Option C:</label>
                <input type="text" class="form-control" name="option_c" required value="<?php echo $question['option_c']; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Option D:</label>
                <input type="text" class="form-control" name="option_d" required value="<?php echo $question['option_d']; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Correct Option:</label>
                <select class="form-select" name="correct_option" required>
                    <option value="A" <?php if ($question['correct_option'] == 'A') echo 'selected'; ?>>Option A</option>
                    <option value="B" <?php if ($question['correct_option'] == 'B') echo 'selected'; ?>>Option B</option>
                    <option value="C" <?php if ($question['correct_option'] == 'C') echo 'selected'; ?>>Option C</option>
                    <option value="D" <?php if ($question['correct_option'] == 'D') echo 'selected'; ?>>Option D</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Question</button>
            <a href="manage_quiz.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
