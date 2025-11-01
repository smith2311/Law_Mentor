<?php
require_once 'db.php'; // Database connection
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';

// Fetch Data from Database
$total_students = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch(PDO::FETCH_ASSOC)['total'];
$total_quizzes = $conn->query("SELECT COUNT(*) AS total FROM quiz_questions")->fetch(PDO::FETCH_ASSOC)['total'];
$total_videos = $conn->query("SELECT COUNT(*) AS total FROM video_lectures")->fetch(PDO::FETCH_ASSOC)['total'];
$total_jobs = $conn->query("SELECT COUNT(*) AS total FROM jobs")->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch Recent Activities
$recent_activities = [];
$recent_query = "
    (
        SELECT 'New student registered: ' AS prefix, full_name AS item, date_time AS created_at 
        FROM users 
        ORDER BY date_time DESC LIMIT 1
    )
    UNION 
    (
        SELECT 'New quiz added: ', question_text AS item, created_at 
        FROM quiz_questions 
        ORDER BY created_at DESC LIMIT 1
    )
    UNION 
    (
        SELECT 'Video lecture uploaded: ', title AS item, created_at 
        FROM video_lectures 
        ORDER BY created_at DESC LIMIT 1
    )
    UNION 
    (
        SELECT 'Job posted: ', title AS item, posted_at AS created_at 
        FROM jobs 
        ORDER BY posted_at DESC LIMIT 1
    )
    ORDER BY created_at DESC;
";

try {
    // Execute Query using PDO
    $stmt = $conn->prepare($recent_query);
    $stmt->execute();
    // Fetch Data
    $recent_activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

include 'admin_header.php';
?>

<div class="main-content">
    <h2 style="color: #007bff;">Dashboard Overview</h2>
    <div class="d-flex flex-wrap justify-content-between gap-3">
        <a href="students.php" class="text-decoration-none flex-grow-1">
            <div class="card text-center bg-success text-white p-3">
                <h3><i class="fas fa-users"></i> Total Students</h3>
                <p><?php echo $total_students; ?></p>
            </div>
        </a>
        <a href="quizzes.php" class="text-decoration-none flex-grow-1">
            <div class="card text-center bg-danger text-white p-3">
                <h3><i class="fas fa-question-circle"></i> Total Quizzes</h3>
                <p><?php echo $total_quizzes; ?></p>
            </div>
        </a>
        <a href="videos.php" class="text-decoration-none flex-grow-1">
            <div class="card text-center bg-primary text-white p-3">
                <h3><i class="fas fa-video"></i> Total Video Lectures</h3>
                <p><?php echo $total_videos; ?></p>
            </div>
        </a>
        <a href="jobs.php" class="text-decoration-none flex-grow-1">
            <div class="card text-center bg-info text-white p-3">
                <h3><i class="fas fa-briefcase"></i> Total Jobs</h3>
                <p><?php echo $total_jobs; ?></p>
            </div>
        </a>
    </div>

    <div class="card mt-4 bg-secondary text-white">
        <h3>Recent Activities</h3>
        <ul>
            <?php if (!empty($recent_activities)) {
                foreach ($recent_activities as $activity) { ?>
                    <li><?php echo $activity['prefix'] . $activity['item'] . " at " . $activity['created_at']; ?></li>
                <?php }
            } else { ?>
                <li>No recent activities.</li>
            <?php }
            ?>
        </ul>
    </div>
</div>
</body>

</html>