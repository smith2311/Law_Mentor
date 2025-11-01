<?php
require_once '../backend/db.php'; // Include database connection

// Check if the database connection is established
if (!isset($conn)) {
    die("Database connection failed.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Debug: Log received data
        error_log("Received Data: " . json_encode($_POST));

        // Retrieve parameters
        $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : null;
        $total_questions = isset($_POST['total_questions']) ? intval($_POST['total_questions']) : null;
        $correct_answers = isset($_POST['correct_answers']) ? intval($_POST['correct_answers']) : null;
        $score = isset($_POST['score']) ? intval($_POST['score']) : null;

        // Validate required parameters
        if (!$full_name) die("Missing parameter: full_name");
        if ($total_questions === null) die("Missing parameter: total_questions");
        if ($correct_answers === null) die("Missing parameter: correct_answers");
        if ($score === null) die("Missing parameter: score");

        // Step 1: Insert into `quiz_attempts` (if required)
        $stmt = $conn->prepare("INSERT INTO quiz_attempts (full_name, start_time, status) 
                                VALUES (:full_name, NOW(), 'completed')");
        $stmt->bindParam(':full_name', $full_name, PDO::PARAM_STR);
        $stmt->execute();

        // Get the last inserted attempt_id
        $attempt_id = $conn->lastInsertId();
        if (!$attempt_id) {
            error_log("Failed to get attempt_id for full_name: $full_name");
            die("Failed to retrieve attempt ID");
        }

        // Step 2: Insert into `quiz_results`
        $stmt = $conn->prepare("INSERT INTO quiz_results (attempt_id, full_name, total_questions, correct_answers, score, completion_time) 
                                VALUES (:attempt_id, :full_name, :total_questions, :correct_answers, :score, NOW())");
        $stmt->bindParam(':attempt_id', $attempt_id, PDO::PARAM_INT);
        $stmt->bindParam(':full_name', $full_name, PDO::PARAM_STR);
        $stmt->bindParam(':total_questions', $total_questions, PDO::PARAM_INT);
        $stmt->bindParam(':correct_answers', $correct_answers, PDO::PARAM_INT);
        $stmt->bindParam(':score', $score, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Error inserting quiz results.";
        }
    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request";
}



// <?php
// require_once '../backend/db.php'; // Include the database connection

// // Check if the database connection is established
// if (!isset($conn)) {
//     die("Database connection failed.");
// }

// // Handle only POST requests
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     try {
//         // Fetch user data from POST request
//         $id = isset($_POST['id']) ? intval($_POST['id']) : null;
//         $total_questions = isset($_POST['total_questions']) ? intval($_POST['total_questions']) : null;
//         $correct_answers = isset($_POST['correct_answers']) ? intval($_POST['correct_answers']) : null;
//         $score = isset($_POST['score']) ? intval($_POST['score']) : null;

//         // Validate required parameters
//         if ($id === null || $total_questions === null || $correct_answers === null || $score === null) {
//             error_log("Missing parameters: " . json_encode($_POST));
//             die("Missing parameters");
//         }

//         // Step 1: Insert into `quiz_attempts` and get `attempt_id`
//         $stmt = $conn->prepare("INSERT INTO quiz_attempts (id, start_time, status) VALUES (:id, NOW(), 'completed')");
//         $stmt->bindParam(':id', $id, PDO::PARAM_INT);
//         $stmt->execute();

//         // Get the last inserted `attempt_id`
//         $attempt_id = $conn->lastInsertId();
//         if (!$attempt_id) {
//             error_log("Failed to get last insert attempt_id for user_id: $id");
//             die("Failed to retrieve attempt ID");
//         }

//         // Step 2: Insert into `quiz_results` using `attempt_id`
//         $stmt = $conn->prepare("INSERT INTO quiz_results (attempt_id, id, total_questions, correct_answers, score, completion_time) 
//                                 VALUES (:attempt_id, :id, :total_questions, :correct_answers, :score, NOW())");
//         $stmt->bindParam(':attempt_id', $attempt_id, PDO::PARAM_INT);
//         $stmt->bindParam(':id', $id, PDO::PARAM_INT);
//         $stmt->bindParam(':total_questions', $total_questions, PDO::PARAM_INT);
//         $stmt->bindParam(':correct_answers', $correct_answers, PDO::PARAM_INT);
//         $stmt->bindParam(':score', $score, PDO::PARAM_INT);

//         if ($stmt->execute()) {
//             echo "success";
//         } else {
//             error_log("Error inserting quiz results for attempt_id: $attempt_id");
//             die("Error inserting quiz results");
//         }
//     } catch (PDOException $e) {
//         error_log("Database Error: " . $e->getMessage());
//         die("Database Error: " . $e->getMessage());
//     }
// } else {
//     die("Invalid request");
// }
