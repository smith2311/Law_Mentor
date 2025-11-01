<?php
session_start();
include 'admin_header.php';
include 'db.php'; // Include database connection

$admin_name = isset($_SESSION['admin_name']) ? htmlspecialchars($_SESSION['admin_name']) : 'Admin';

// Handle File Upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['upload'])) {
    $title = $_POST['title'];
    $targetDir = "uploads/";

    // Ensure the uploads directory exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
        $stmt = $conn->prepare("INSERT INTO study_materials (title, file_path, uploaded_at) VALUES (?, ?, NOW())");
        $stmt->bindParam(1, $title, PDO::PARAM_STR);
        $stmt->bindParam(2, $targetFilePath, PDO::PARAM_STR);
        $stmt->execute();

        // Redirect after successful upload
        header("Location: manage_materials.php");
        exit();
    } else {
        echo "<script>alert('File upload failed!');</script>";
    }
}

// Fetch study materials
$stmt = $conn->prepare("SELECT * FROM study_materials ORDER BY uploaded_at DESC");
$stmt->execute();
$materials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="text-center mb-4">Manage Study Materials</h2>

    <!-- Upload Form -->
    <div class="card p-4 mb-4">
        <h5>Upload New Material</h5>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-2">
                <input type="text" name="title" placeholder="Enter title" required class="form-control">
            </div>
            <div class="mb-2">
                <input type="file" name="file" required class="form-control">
            </div>
            <button type="submit" name="upload" class="btn btn-primary">Upload</button>
        </form>
    </div>

    <hr>

    <!-- Display Uploaded Materials -->
    <h3>Uploaded Materials</h3>
    <table class="table table-bordered text-center">
        <thead>
            <tr class="bg-dark text-white">
                <th>ID</th>
                <th>Title</th>
                <th>File</th>
                <th>Uploaded At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($materials as $row) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">View</a></td>
                    <td><?php echo date('Y-m-d H:i:s', strtotime($row['uploaded_at'])); ?></td>
                    <td>
                        <a href="edit_material.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="delete_material.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this material?');">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>