<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reset_token = $_POST['reset_token'];
    $new_password = $_POST['password'];

    if (strlen($new_password) < 8) {
        echo "<div class='error-message'>Password must be at least 8 characters long.</div>";
        exit();
    }

    // Verify if the token matches the one in the database
    $query = $con->prepare("SELECT email FROM users WHERE reset_token = :reset_token AND token_expiry > NOW()");
    $query->bindParam(":reset_token", $reset_token, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch();

    if (!$result) {
        echo "<div class='error-message'>Invalid or expired token.</div>";
        exit();
    }

    $email = $result['email'];

    // Update password, clear the reset token and expiry
    $updateQuery = $con->prepare("UPDATE users SET password = :password, reset_token = NULL, token_expiry = NULL WHERE email = :email");
    $updateQuery->bindParam(":password", $new_password, PDO::PARAM_STR);
    $updateQuery->bindParam(":email", $email, PDO::PARAM_STR);

    if ($updateQuery->execute()) {
        echo "<div class='success-message'>✅ Password updated successfully!</div>";
    } else {
        echo "<div class='error-message'>❌ Error updating password.</div>";
    }
}
?>
