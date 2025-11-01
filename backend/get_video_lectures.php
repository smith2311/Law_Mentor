<?php
header('Content-Type: application/json');

// Include database connection
require_once 'db.php';

try {
    // Ensure database connection is properly set
    if (!isset($conn) || !$conn) {
        $host = 'localhost';
        $dbname = 'lms_law';
        $username = 'root';
        $password = '';

        $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // Fetch video lectures
    $sql = "SELECT id, title, description, youtube_link, thumbnail, created_at FROM video_lectures ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $lectures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($lectures) > 0) {
        echo json_encode(["success" => true, "lectures" => $lectures], JSON_PRETTY_PRINT);
    } else {
        echo json_encode(["success" => false, "message" => "No videos found"], JSON_PRETTY_PRINT);
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
}
