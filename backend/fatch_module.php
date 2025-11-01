<?php
require_once 'db.php';

if (isset($_GET['module'])) {
    $module = $_GET['module'];
    $data = '';

    switch ($module) {
        case 'students':
            $stmt = $conn->query("SELECT full_name, email, date_time FROM users ORDER BY date_time DESC LIMIT 5");
            $data = "<h4>Recent Students</h4><ul>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data .= "<li>{$row['full_name']} - {$row['email']} (Joined: {$row['date_time']})</li>";
            }
            $data .= "</ul>";
            break;

        case 'quizzes':
            $stmt = $conn->query("SELECT question_text, created_at FROM quiz_questions ORDER BY created_at DESC LIMIT 5");
            $data = "<h4>Recent Quizzes</h4><ul>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data .= "<li>{$row['question_text']} (Added: {$row['created_at']})</li>";
            }
            $data .= "</ul>";
            break;

        case 'videos':
            $stmt = $conn->query("SELECT title, created_at FROM video_lectures ORDER BY created_at DESC LIMIT 5");
            $data = "<h4>Recent Video Lectures</h4><ul>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data .= "<li>{$row['title']} (Uploaded: {$row['created_at']})</li>";
            }
            $data .= "</ul>";
            break;

        case 'jobs':
            $stmt = $conn->query("SELECT title, posted_at FROM jobs ORDER BY posted_at DESC LIMIT 5");
            $data = "<h4>Recent Job Posts</h4><ul>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data .= "<li>{$row['title']} (Posted: {$row['posted_at']})</li>";
            }
            $data .= "</ul>";
            break;

        default:
            $data = "<p>No data found.</p>";
            break;
    }

    echo $data;
}
?>
