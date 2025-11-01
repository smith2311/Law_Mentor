<?php
header('Content-Type: application/json');

// Include database connection
require_once '../backend/db.php';

// Ensure database connection is properly set
if (!isset($con) || !$con) {
    try {
        // Re-establish the connection if it's missing
        $host = 'localhost';
        $dbname = 'lms_law';
        $username = 'root';
        $password = '';

        $con = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        error_log("Database connection successfully re-established in fetch_quiz.php");
    } catch (PDOException $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        exit();
    }
}

// Retrieve headers
$headers = getallheaders();
$authToken = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;

if (!$authToken) {
    http_response_code(401);
    echo json_encode(['error' => 'Authorization header missing']);
    exit();
}

try {
    // Validate token
    $stmt = $con->prepare("SELECT id FROM users WHERE auth_token = :token AND auth_token_expiry > NOW()");
    $stmt->bindParam(':token', $authToken, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid or expired token']);
        exit();
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
    exit();
}

// Fetch quiz questions
try {
    $stmt = $con->prepare("SELECT question_id, question_text, option_a, option_b, option_c, option_d, correct_option FROM quiz_questions");
    $stmt->execute();
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format each question to include "Question {id}: {text}"
    $formattedQuestions = [];
    foreach ($questions as $question) {
        $formattedQuestions[] = [
            'question_id' => $question['question_id'],
            'question_text' => "Question " . $question['question_id'] . ": " . $question['question_text'],
            'option_a' => $question['option_a'],
            'option_b' => $question['option_b'],
            'option_c' => $question['option_c'],
            'option_d' => $question['option_d'],
            'correct_option' => $question['correct_option']
        ];
    }

    http_response_code(200);
    echo json_encode($formattedQuestions);
} catch (PDOException $e) {
    error_log('Error fetching quiz data: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error fetching quiz data']);
}
