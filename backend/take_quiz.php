<?php
session_start();

header('Content-Type: application/json');

// Log session ID for debugging
error_log('Session ID: ' . session_id());

// Retrieve headers securely
$headers = getallheaders();
$authToken = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
$authTokenExpiry = isset($headers['Token-Expiry']) ? (int)$headers['Token-Expiry'] : null;

// Fallback for Apache servers
if (!$authToken && isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $authToken = str_replace('Bearer ', '', $_SERVER['HTTP_AUTHORIZATION']);
}
if (!$authTokenExpiry && isset($_SERVER['HTTP_TOKEN_EXPIRY'])) {
    $authTokenExpiry = (int)$_SERVER['HTTP_TOKEN_EXPIRY'];
}

// Debugging: Log received headers
error_log('Received Authorization header: ' . ($authToken ? 'Exists' : 'Not Found'));
error_log('Received Token-Expiry header: ' . ($authTokenExpiry ? 'Exists' : 'Not Found'));

// Validate token presence
if (!$authToken || !$authTokenExpiry) {
    error_log('Authorization token or expiry not found');
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized - Missing authorization token or expiry']);
    exit();
}

// Validate token expiration
if (time() > $authTokenExpiry) {
    error_log('Authorization token has expired');
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized - Token expired']);
    exit();
}

// Store token in session
$_SESSION['authToken'] = $authToken;
$_SESSION['authTokenExpiry'] = $authTokenExpiry;
error_log('Token stored in session: ' . $_SESSION['authToken']);
error_log('Token expiry stored in session: ' . $_SESSION['authTokenExpiry']);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lms_law";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    error_log('Database connection successful');
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

// Verify if token exists in DB (assuming `users` table contains auth tokens)
try {
    $stmt = $conn->prepare("SELECT id FROM users WHERE auth_token = :token AND auth_token_expiry > NOW()");
    $stmt->bindParam(':token', $authToken);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        error_log('Invalid or expired token in database');
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized - Invalid or expired token']);
        exit();
    }
} catch (PDOException $e) {
    error_log('Error verifying token: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Token verification failed']);
    exit();
}

// Fetch quiz questions securely
try {
    $stmt = $conn->prepare("SELECT id, question, option_a, option_b, option_c, option_d, correct_answer FROM quiz_questions");
    $stmt->execute();
    $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $questions]);
} catch (PDOException $e) {
    error_log('Error fetching quiz data: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error fetching quiz data']);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>Take Quiz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Quiz</h2>
        <form method="POST" action="submit_quiz.php">
            <?php foreach ($questions as $question) : ?>
                <div class="mb-3">
                    <p><strong><?php echo $question['question_text']; ?></strong></p>
                    <input type="radio" name="answers[<?php echo $question['question_id']; ?>]" value="A"> <?php echo $question['option_a']; ?><br>
                    <input type="radio" name="answers[<?php echo $question['question_id']; ?>]" value="B"> <?php echo $question['option_b']; ?><br>
                    <input type="radio" name="answers[<?php echo $question['question_id']; ?>]" value="C"> <?php echo $question['option_c']; ?><br>
                    <input type="radio" name="answers[<?php echo $question['question_id']; ?>]" value="D"> <?php echo $question['option_d']; ?><br>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-success">Submit Quiz</button>
        </form>
    </div>
</body>

</html>