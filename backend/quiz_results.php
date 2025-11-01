<?php
include "../backend/db.php"; // Include database connection

header("Content-Type: application/json");

// Log the incoming request for debugging
file_put_contents("request_log.txt", "Received full_name: " . ($_GET['full_name'] ?? 'MISSING') . "\n", FILE_APPEND);

// Function to sanitize full_name (removes special characters but keeps spaces)
function sanitizeFullName($name)
{
    return trim(preg_replace("/[^a-zA-Z\s]/", "", $name)); // Allows letters and spaces
}

// Check if full_name is provided
if (!isset($_GET['full_name']) || empty(trim($_GET['full_name']))) {
    echo json_encode(["status" => "error", "message" => "Missing full_name in request"]);
    exit;
}

$full_name = sanitizeFullName($_GET['full_name']); // Sanitize full_name

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    // Fetch the latest attempt_id for the user
    $stmt = $pdo->prepare("SELECT attempt_id FROM quiz_results WHERE full_name = ? ORDER BY attempt_id DESC LIMIT 1");
    $stmt->execute([$full_name]);
    $row = $stmt->fetch();

    if (!$row) {
        echo json_encode(["status" => "error", "message" => "No attempt found for this user"]);
        exit;
    }

    $attempt_id = $row['attempt_id'];

    // Fetch quiz results for the attempt_id
    $stmt = $pdo->prepare("SELECT full_name, total_questions, correct_answers, score, completion_time 
                           FROM quiz_results WHERE attempt_id = ?");
    $stmt->execute([$attempt_id]);
    $result = $stmt->fetch();

    if ($result) {
        echo json_encode(["status" => "success", "attempt_id" => $attempt_id, "data" => $result]);
    } else {
        echo json_encode(["status" => "error", "message" => "Quiz results not found"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}

// Close connection
$pdo = null;
