<?php
require_once '../backend/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $id = isset($_POST['id']) ? intval($_POST['id']) : null;

        if (!$id) {
            die("Missing user ID");
        }

        $stmt = $conn->prepare("INSERT INTO quiz_attempts (id, start_time, status) VALUES (:id, NOW(), 'completed')");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        echo $conn->lastInsertId(); // Return attempt_id to Android app
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
} else {
    die("Invalid request");
}
