<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

// Fetch job data
$jobs = $conn->query("SELECT id, title, posted_at FROM jobs ORDER BY posted_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Jobs & Internships</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h2>Total Jobs</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Posted On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jobs as $job) { ?>
                    <tr>
                        <td><?php echo $job['id']; ?></td>
                        <td><?php echo $job['title']; ?></td>
                        <td><?php echo $job['posted_at']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>

</html>