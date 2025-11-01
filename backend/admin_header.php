<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: rgb(27, 121, 214);
            /* Light Blue */
            --hover-color: rgb(60, 150, 230);
            /* Hover Effect */
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
        }

        /* Navbar */
        .navbar {
            background-color: var(--primary-color);
            color: #fff;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            margin-left: 1rem;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: #fff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 1rem;
            overflow-y: auto;
        }

        .sidebar h3 {
            margin-bottom: 1rem;
            text-align: center;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #fff;
            text-decoration: none;
            margin: 0.5rem 0;
            padding: 0.75rem;
            border-radius: 5px;
            transition: transform 0.3s ease-in-out, background 0.3s ease-in-out;
        }

        .sidebar a:hover {
            background-color: rgb(60, 150, 230);
            transform: scale(1.1);
            /* Zoom effect */
        }

        .sidebar i {
            margin-right: 8px;
        }

        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }

        /* Responsive Sidebar */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                padding: 10px;
            }

            .sidebar a {
                flex: 1 1 45%;
                text-align: center;
                margin: 5px;
                padding: 8px;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-dark p-3">
        <h2 class="text-white">LMS Dashboard</h2>
        <div>
            <span class="text-white">Welcome, <i><?php echo $admin_name; ?></i> | </span>
            <a href="profile.php" class="text-white">Profile</a>
            <a href="logout.php" class="text-white" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Admin Menu</h3>
        <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
        <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
        <a href="manage_quiz.php"><i class="fas fa-question-circle"></i> Manage Quiz</a>
        <a href="manage_student.php"><i class="fas fa-users"></i> Manage Students</a>
        <a href="manage_materials.php"><i class="fas fa-book"></i> Study Materials</a>
        <a href="manage_video_lectures.php"><i class="fas fa-video"></i> Video Lectures</a>
        <a href="manage_jobs.php"><i class="fas fa-briefcase"></i> Jobs & Internships</a>
    </div>

</body>

</html>