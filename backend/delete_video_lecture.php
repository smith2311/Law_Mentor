<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: Login.php');
    exit;
}

if (isset($_GET['id'])) {
    $video_id = $_GET['id'];

    // Delete the video lecture from the database
    $query = "DELETE FROM video_lectures WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $video_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header("Location: manage_video_lectures.php?msg=deleted");
        exit;
    } else {
        header("Location: manage_video_lectures.php?msg=error");
        exit;
    }
}
?>
