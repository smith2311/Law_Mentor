<?php
include 'admin_header.php';
include 'db.php'; // Include database connection

$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';

// Fetch all questions
$query = $conn->query("SELECT * FROM quiz_questions ORDER BY question_id DESC");
$questions = $query->fetchAll(PDO::FETCH_ASSOC);

// Bulk Delete Functionality
if (isset($_POST['delete_selected'])) {
    if (!empty($_POST['question_ids'])) {
        $ids = implode(",", array_map('intval', $_POST['question_ids']));
        $conn->exec("DELETE FROM quiz_questions WHERE question_id IN ($ids)");
        echo "<script>alert('Selected questions deleted successfully!'); window.location.href='manage_quiz.php';</script>";
    } else {
        echo "<script>alert('No question selected!');</script>";
    }
}

// Bulk Update (Redirecting to Update Page with Selected IDs)
if (isset($_POST['update_selected'])) {
    if (!empty($_POST['question_ids'])) {
        $ids = implode(",", $_POST['question_ids']);
        header("Location: update_quiz.php?ids=$ids");
        exit();
    } else {
        echo "<script>alert('No question selected!');</script>";
    }
}
?>
<!-- Main Content Wrapper -->
<div class="main-content">
    <h2>Manage Quiz Questions</h2>
    <a href="add_quiz.php" class="btn btn-primary mb-3">Add New Question</a>

    <!-- Form for Bulk Actions -->
    <form method="post">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th><input type="checkbox" id="select_all"></th>
                    <th>ID</th>
                    <th>Question</th>
                    <th>Option A</th>
                    <th>Option B</th>
                    <th>Option C</th>
                    <th>Option D</th>
                    <th>Correct Option</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($questions as $row): ?>
                    <tr>
                        <td><input type="checkbox" class="checkbox" name="question_ids[]" value="<?php echo $row['question_id']; ?>"></td>
                        <td><?php echo $row['question_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['question_text']); ?></td>
                        <td><?php echo htmlspecialchars($row['option_a']); ?></td>
                        <td><?php echo htmlspecialchars($row['option_b']); ?></td>
                        <td><?php echo htmlspecialchars($row['option_c']); ?></td>
                        <td><?php echo htmlspecialchars($row['option_d']); ?></td>
                        <td><?php echo htmlspecialchars($row['correct_option']); ?></td>
                        <td>
                            <a href="update_quiz.php?id=<?php echo $row['question_id']; ?>" class="btn btn-warning btn-sm">Update</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Action Buttons -->
        <button type="submit" name="delete_selected" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete selected questions?')">Delete Selected</button>
        <button type="submit" name="update_selected" class="btn btn-success">Update Selected</button>
    </form>
</div>

<!-- JavaScript for Select All Checkbox -->
<script>
    document.getElementById('select_all').addEventListener('click', function() {
        const checkboxes = document.querySelectorAll('.checkbox');
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
    });
</script>

</html>