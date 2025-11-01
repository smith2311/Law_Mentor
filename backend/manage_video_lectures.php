<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

include 'admin_header.php'; // Include admin header

$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';

// Fetch video lectures
$query = "SELECT * FROM video_lectures";
$stmt = $conn->prepare($query);
$stmt->execute();
$video_lectures = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="text-center mb-4">Manage Video Lectures</h2>

    <!-- Add New Video Button -->
    <a href="add_video_lecture.php" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Add New Video
    </a>

    <?php if (!empty($video_lectures)): ?>
        <?php foreach ($video_lectures as $row): ?>
            <div class="video-card d-flex align-items-center p-3 bg-white rounded shadow-sm mb-3">
                <img src="<?php echo htmlspecialchars($row['thumbnail']); ?>" alt="Thumbnail" class="video-thumbnail">
                <div class="ms-3">
                    <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>

                    <!-- Watch Now Button -->
                    <a href="<?php echo htmlspecialchars($row['youtube_link']); ?>" class="btn btn-primary btn-sm me-2" target="_blank">
                        <i class="fas fa-play"></i> Watch Now
                    </a>

                    <!-- Edit Button -->
                    <a href="update_video_lecture.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm me-2">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    <!-- Delete Button -->
                    <button onclick="confirmDelete(<?php echo $row['id']; ?>)" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted">No video lectures available.</p>
    <?php endif; ?>
</div>

<script>
    function confirmDelete(videoId) {
        if (confirm("Are you sure you want to delete this video?")) {
            window.location.href = "delete_video_lecture.php?id=" + videoId;
        }
    }
</script>

</body>

</html>