<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $youtube_link = $_POST['youtube_link'];

    preg_match('/[?&]v=([^&]+)/', $youtube_link, $matches);
    $video_id = $matches[1] ?? '';

    if (!empty($video_id)) {
        $thumbnail = "https://img.youtube.com/vi/$video_id/0.jpg";

        $stmt = $conn->prepare("INSERT INTO video_lectures (title, description, youtube_link, thumbnail) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $youtube_link, $thumbnail]);

        header("Location: manage_video_lectures.php");
        exit;
    } else {
        $error = "Invalid YouTube link!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Video Lecture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Add Video Lecture</h2>
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">YouTube Link</label>
                <input type="url" name="youtube_link" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Video</button>
        </form>
    </div>
</body>
</html>
