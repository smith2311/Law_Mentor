<?php
include 'db_connection.php'; // Ensure this contains your PDO connection ($conn)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->execute([$email]); // Execute query with parameter

    if ($stmt->rowCount() > 0) {
        echo "exists";
    } else {
        echo "not_found";
    }
}
?>
