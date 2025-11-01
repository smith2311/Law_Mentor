<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

// Fetch video data
$videos = $conn->query("SELECT id, title, created_at FROM video_lectures ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Video Lectures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Total Video Lectures</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Uploaded On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($videos as $video) { ?>
                    <tr>
                        <td><?php echo $video['id']; ?></td>
                        <td><?php echo $video['title']; ?></td>
                        <td><?php echo $video['created_at']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
