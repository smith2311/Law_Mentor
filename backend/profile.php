<?php
include 'admin_header.php';
include 'db.php'; // Include database connection

if (isset($_GET['success'])) {
    echo "<script>alert('Profile updated successfully!');</script>";
} elseif (isset($_GET['error'])) {
    echo "<script>alert('Error updating profile. Try again!');</script>";
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

try {
    $sql = "SELECT username, email, phone FROM admins WHERE id = :admin_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':admin_id', $admin_id, PDO::PARAM_INT);
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching admin data: " . $e->getMessage());
}

$admin_name = htmlspecialchars($admin['username'] ?? 'Admin');
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h3>Admin Profile</h3>
                </div>
                <div class="card-body">
                    <form action="update_profile.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username:</label>
                            <input type="text" name="username" class="form-control"
                                value="<?= htmlspecialchars($admin['username'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email:</label>
                            <input type="email" name="email" class="form-control"
                                value="<?= htmlspecialchars($admin['email'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone:</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?= htmlspecialchars($admin['phone'] ?? ''); ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                    </form>
                    <a href="logout.php" class="btn btn-danger w-100 mt-3">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>