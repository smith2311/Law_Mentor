<?php
include __DIR__ . "/db.php"; // Ensure the correct file is included

header("Content-Type: application/json");

try {
    // Prepare SQL Query
    $stmt = $conn->prepare("SELECT title FROM study_materials ORDER BY uploaded_at DESC LIMIT 10");
    $stmt->execute();

    // Fetch Results
    $notifications = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $notifications[] = "Check out new study material: " . $row['title'];
    }

    // Send JSON Response
    echo json_encode(["success" => true, "notifications" => $notifications]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "error" => "Database query failed: " . $e->getMessage()]);
}
