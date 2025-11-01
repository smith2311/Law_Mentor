<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Fetch current user data
try {
    $fetch_sql = "SELECT * FROM admins WHERE id = :admin_id";
    $fetch_stmt = $conn->prepare($fetch_sql);
    $fetch_stmt->bindParam(':admin_id', $admin_id, PDO::PARAM_INT);
    $fetch_stmt->execute();
    $admin = $fetch_stmt->fetch(PDO::FETCH_ASSOC); // Store fetched data
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = intval(trim($_POST['phone']));  // Convert to integer

    // Check if values are actually changed
    $updates = [];
    $params = [":admin_id" => $admin_id];

    if ($username !== $admin['username']) {
        $updates[] = "username = :username";
        $params[":username"] = $username;
    }
    if ($email !== $admin['email']) {
        $updates[] = "email = :email";
        $params[":email"] = $email;
    }
    if ((int)$phone !== (int)$admin['phone']) {  // Compare as strings
        $updates[] = "phone = :phone";
        $params[":phone"] = $phone;
    }

    if (!empty($updates)) {
        var_dump($phone);  // Check what value is being stored
        var_dump($admin['phone']);  // Check current database value
        
        $update_sql = "UPDATE admins SET " . implode(", ", $updates) . " WHERE id = :admin_id";
        try {
            $update_stmt = $conn->prepare($update_sql);
            foreach ($params as $key => $value) {
                $update_stmt->bindParam($key, $value, ($key == ":phone") ? PDO::PARAM_INT : PDO::PARAM_STR);
            }
            if ($update_stmt->execute()) {
                // ✅ Session variables ko update karein
                $_SESSION['admin_name'] = $username;
                $_SESSION['admin_phone'] = $phone;
                $_SESSION['admin_email'] = $email;

                // ✅ Alert show karein aur page refresh karein
                echo "<script>
                    alert('Profile updated successfully.');
                    window.location.href = 'update_profile.php';
                </script>";
                exit();
                
            } else {
                echo "<script>alert('Error updating profile.');</script>";
            }
        } catch (PDOException $e) {
            echo "<script>alert('Database Error: " . $e->getMessage() . "');</script>";
        }
    } else {
        echo "<script>alert('No changes detected. Try updating with new values.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .container {
            width: 40%;
            margin: auto;
            background: white;
            padding: 20px;
            box-shadow: 0px 0px 10px 0px #ccc;
            margin-top: 50px;
            border-radius: 10px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #007BFF;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Profile</h2>
    <form action="update_profile.php" method="POST">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($admin['username'] ?? ''); ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($admin['email'] ?? ''); ?>" required>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($admin['phone'] ?? ''); ?>" required>

        <button type="submit">Update Profile</button>
    </form>
    <a href="profile.php" class="back-link">Back to Profile</a>
</div>

</body>
</html>
