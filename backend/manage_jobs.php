<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

include 'admin_header.php'; // Include admin header

$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';
$error = "";

// Add Job
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_job'])) {
    $title = trim(htmlspecialchars($_POST['title']));
    $company = trim(htmlspecialchars($_POST['company']));
    $location = trim(htmlspecialchars($_POST['location']));
    $description = trim(htmlspecialchars($_POST['description']));
    $apply_link = trim($_POST['apply_link']);

    if (!filter_var($apply_link, FILTER_VALIDATE_URL)) {
        $error = "Invalid apply link! Please enter a valid URL.";
    } else {
        $stmt = $conn->prepare("INSERT INTO jobs (title, company, location, description, apply_link, posted_at) VALUES (?, ?, ?, ?, ?, NOW())");
        if ($stmt->execute([$title, $company, $location, $description, $apply_link])) {
            header("Location: manage_jobs.php");
            exit;
        } else {
            $error = "Failed to add job. Please try again!";
        }
    }
}

// Delete Job
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_jobs.php");
    exit;
}

// Fetch Jobs
$jobs = $conn->query("SELECT * FROM jobs ORDER BY posted_at DESC")->fetchAll();
?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="text-center mb-4">Post a New Job</h2>

    <?php if (!empty($error)) : ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Job Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Company Name</label>
            <input type="text" name="company" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Job Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Apply Link</label>
            <input type="url" name="apply_link" class="form-control" required>
        </div>
        <button type="submit" name="add_job" class="btn btn-primary">Post Job</button>
    </form>

    <h2 class="mt-5">Manage Jobs</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Company</th>
                <th>Location</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jobs as $job): ?>
                <tr>
                    <td><?php echo htmlspecialchars($job['title']); ?></td>
                    <td><?php echo htmlspecialchars($job['company']); ?></td>
                    <td><?php echo htmlspecialchars($job['location']); ?></td>
                    <td>
                        <a href="edit_job.php?id=<?php echo $job['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="?delete=<?php echo $job['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>

</html>