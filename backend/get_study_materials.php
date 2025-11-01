<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set response type to JSON
header('Content-Type: application/json');

// Include database connection
require_once 'db.php'; // This should now correctly define $conn

try {
    $stmt = $conn->prepare("SELECT id, title, file_path, uploaded_at FROM study_materials ORDER BY uploaded_at DESC");
    $stmt->execute();

    $materials = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["success" => true, "materials" => $materials], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Failed to fetch data", "error" => $e->getMessage()]);
}
