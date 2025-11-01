<?php
include 'admin_header.php';
include 'db.php'; // Include database connection

// Fetch all users from the database
$sql = "SELECT id, full_name, enrollment, phone, email, password FROM users";
$result = $conn->query($sql);
?>

<!-- Main Content -->
<div class="main-content">
    <h2 class="text-center mb-4">Student Details</h2>

    <table class="table table-bordered text-center">
        <thead>
            <tr class="bg-dark text-white">
                <th>ID</th>
                <th>Full Name</th>
                <th>Enrollment</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['enrollment']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['password']); ?></td>
                    <td>
                        <a href="edit_users.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">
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