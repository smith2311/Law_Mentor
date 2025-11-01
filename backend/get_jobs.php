<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

// Database Connection
$host = "localhost";
$user = "root";
$password = "";
$database = "lms_law";

try {
    $conn = new PDO("mysql:host=$host;dbname=$database", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database Connection Failed: " . $e->getMessage()]);
    exit();
}

// Fetch jobs from 'jobs' table
try {
    $stmt = $conn->query("SELECT id, title, company, location, description, apply_link, posted_at FROM jobs ORDER BY posted_at DESC");
    $jobs = $stmt->fetchAll();

    echo json_encode(["status" => "success", "jobs" => $jobs]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Query failed: " . $e->getMessage()]);
}

// Close connection
$conn = null;
