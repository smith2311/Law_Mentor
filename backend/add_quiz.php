<?php
require_once 'db.php';
require_once 'admin_header.php'; // Include the shared admin header
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';

// Function to Add Single Question
function addSingleQuestion($conn, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_option)
{
    $stmt = $conn->prepare("INSERT INTO quiz_questions (question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$question_text, $option_a, $option_b, $option_c, $option_d, strtoupper($correct_option)]);
}

// Handle Single Question Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_question'])) {
    $question_text = trim($_POST['question_text']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $correct_option = strtoupper(trim($_POST['correct_option']));

    if (addSingleQuestion($conn, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_option)) {
        echo "<script>alert('Question added successfully!');</script>";
    } else {
        echo "<script>alert('Failed to add question.');</script>";
    }
}

// Handle Excel Upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload_excel'])) {
    if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] == 0) {
        $fileTmpPath = $_FILES['excel_file']['tmp_name'];
        try {
            $spreadsheet = IOFactory::load($fileTmpPath);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray();
            $errors = [];
            $successCount = 0;

            foreach ($data as $index => $row) {
                if (count($row) != 6) {
                    $errors[] = "Row " . ($index + 1) . ": Invalid number of columns.";
                    continue;
                }

                [$question_text, $option_a, $option_b, $option_c, $option_d, $correct_option] = array_map('trim', $row);
                $correct_option = strtoupper($correct_option);

                if (!in_array($correct_option, ['A', 'B', 'C', 'D'])) {
                    $errors[] = "Row " . ($index + 1) . ": Invalid correct option '$correct_option' for question: $question_text";
                    continue;
                }

                if (addSingleQuestion($conn, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_option)) {
                    $successCount++;
                }
            }

            if ($successCount > 0) {
                echo "<script>alert('$successCount Questions imported successfully!');</script>";
            }
            if (!empty($errors)) {
                echo "<script>alert('Some errors occurred:\\n" . implode("\\n", $errors) . "');</script>";
            }
        } catch (Exception $e) {
            echo "<script>alert('Error reading Excel file: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}
?>

<!-- Main Content -->
<div class="main-content">
    <h2>Add Quiz Question</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Question:</label>
            <textarea class="form-control" name="question_text" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Option A:</label>
            <input type="text" class="form-control" name="option_a" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Option B:</label>
            <input type="text" class="form-control" name="option_b" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Option C:</label>
            <input type="text" class="form-control" name="option_c" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Option D:</label>
            <input type="text" class="form-control" name="option_d" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Correct Option:</label>
            <select class="form-select" name="correct_option" required>
                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary" name="add_question">Add Question</button>
    </form>

    <hr>

    <!-- Upload Excel Form -->
    <h2>Upload Questions from Excel</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Upload Excel File:</label>
            <input type="file" class="form-control" name="excel_file" accept=".xls, .xlsx" required>
        </div>
        <button type="submit" class="btn btn-success" name="upload_excel">Upload Excel File</button>
    </form>
</div>

</body>

</html>