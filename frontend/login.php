<?php
require_once 'db.php'; // Ensure this file contains the correct database connection logic
session_start(); // Start the session

// Database connection
$servername = "localhost";
$username = "root";
$pass = "";
$dbname = "lms_law";

// Create connection
$con = new mysqli($servername, $username, $pass, $dbname);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Check if POST request is made
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the posted data
    if (isset($_POST['email']) && isset($_POST['password'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        // SQL query to check if email exists
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        $response = array();

        if ($result->num_rows > 0) {
            // Fetch the user data
            $row = $result->fetch_assoc();

            // Verify the password
            if ($password === $row['password']) {
                // Generate a new token
                $token = bin2hex(random_bytes(16));
                $tokenExpiry = date('Y-m-d H:i:s', strtotime('+1 day'));

                // Store the token and its expiry in the database
                $updateSql = "UPDATE users SET auth_token = ?, auth_token_expiry = ? WHERE id = ?";
                $updateStmt = $con->prepare($updateSql);
                $updateStmt->bind_param("ssi", $token, $tokenExpiry, $row['id']);
                if ($updateStmt->execute()) {
                    // Add the token to the response
                    $response["status"] = "success";
                    $response["token"] = $token;
                    $response["token_expiry"] = $tokenExpiry;
                    $response["full_name"] = $row["full_name"]; // Send the user's full name

                    // Store token and expiry in the session
                    $_SESSION['authToken'] = $token;
                    $_SESSION['authTokenExpiry'] = $tokenExpiry;
                } else {
                    $response["status"] = "error";
                    $response["message"] = "Failed to update token in the database";
                }
            } else {
                // Invalid password
                $response["status"] = "error";
                $response["message"] = "Invalid email or password";
            }
        } else {
            // Invalid email
            $response["status"] = "error";
            $response["message"] = "Invalid email or password";
        }

        // Return the response as JSON
        header('Content-Type: application/json');
        echo json_encode($response);
    } else {
        // Missing email or password in POST data
        header('Content-Type: application/json');
        echo json_encode(array("status" => "error", "message" => "Email or password not provided"));
    }
} else {
    // Invalid request method
    header('Content-Type: application/json');
    echo json_encode(array("status" => "error", "message" => "Invalid request method"));
}

$con->close();
