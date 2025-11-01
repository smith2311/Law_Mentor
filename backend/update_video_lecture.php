<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_video_lectures.php");
    exit;
}

$video_id = $_GET['id'];

// Fetch existing video details
$query = "SELECT * FROM video_lectures WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id', $video_id, PDO::PARAM_INT);
$stmt->execute();
$video = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$video) {
    header("Location: manage_video_lectures.php");
    exit;
}

// Handle update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $youtube_link = $_POST['youtube_link'];

    $update_query = "UPDATE video_lectures SET title = :title, description = :description, youtube_link = :youtube_link WHERE id = :id";
    $stmt = $conn->prepare($update_query);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':youtube_link', $youtube_link);
    $stmt->bindParam(':id', $video_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header("Location: manage_video_lectures.php?msg=updated");
        exit;
    } else {
        header("Location: manage_video_lectures.php?msg=error");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video Lecture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2>Edit Video Lecture</h2>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($video['title']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?php echo htmlspecialchars($video['description']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">YouTube Link</label>
            <input type="text" name="youtube_link" class="form-control" value="<?php echo htmlspecialchars($video['youtube_link']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="manage_video_lectures.php" class="btn btn-secondary">Cancel</a>
    </form>

</body>
</html>
