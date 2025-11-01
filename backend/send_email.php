<?php
require_once 'db.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim(htmlspecialchars($_POST['email']));

    // Check if email exists in the database
    $sql = "SELECT * FROM admins WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        // Generate a temporary password
        $tempPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10);
        
        // Hash the new password before storing
        $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
        
        // Update the admin's password in the database
        $updateSql = "UPDATE admins SET password = :password WHERE email = :email";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->execute(['password' => $hashedPassword, 'email' => $email]);

        // Send the email
        $mail = new PHPMailer(true);

        try {
            
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';  // Replace with your SMTP server
            $mail->SMTPAuth = true;
            $mail->Username = 'whitehat231101@gmail.com'; 
            $mail->Password = 'xohobhuzlutihyvv';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('whitehat231101@gmail.com', 'Law Mentor');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
                   
            // Simple email content
            $mail->Body = "
                <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd; border-radius: 5px; text-align: center;'>
                    <h3 style='color: #007bff;'>🔐 Password Reset</h3>
                    <p>Hello Admin,</p>
                    <p>Your new password is:</p>
                    
                    <div style='font-size: 18px; font-weight: bold; background: #f8f9fa; padding: 10px; display: inline-block; border: 1px solid #007bff; border-radius: 5px;'>
                        $tempPassword
                    </div>

                    <p>Please log in and change your password immediately.</p>
                    <p style='color: #666; font-size: 12px;'>If you didn’t request this, please ignore this email.</p>
                </div>
            ";

            $mail->send();
            echo "<script>alert('A new password has been sent to your email.'); window.location='Login.php';</script>";
            $mail->SMTPDebug = 2; // Use 3 for more details
            $mail->Debugoutput = 'html';

        } catch (Exception $e) {
            echo "<script>alert('Email could not be sent. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Email not found in the database.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Reset Password</h3>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Enter your Email</label>
                                <input type="email" name="email" class="form-control" id="email" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Send Reset Email</button>
                            <p class="text-center mt-3"><a href="Login.php">Back to Login</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
