<?php
// manage_staff.php
session_start();

// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "staff_appraisal Multi Clipboard";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Delete staff (if requested)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM staff WHERE id = $id");
    echo "<script>alert('Staff deleted successfully!'); window.location='manage_staff.php';</script>";
}

// ✅ Fetch staff properly
$sql = "SELECT id, staff_id, surname, firstname, lastname, category, passport, created_at 
        FROM staff ORDER BY id DESC";
$staff_list = $conn->query($sql);

if (!$staff_list) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff - Admin</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f4f4f4; }
        .sidebar { width: 250px; background: #2c3e50; color: #fff; height: 100vh; position: fixed; }
        .sidebar h2 { text-align: center; margin: 20px 0; color: #f1c40f; }
        .sidebar a { display: block; padding: 15px 20px; color: #fff; text-decoration: none; }
        .sidebar a:hover { background: #34495e; }
        .main-content { margin-left: 250px; padding: 20px; flex: 1; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #2c3e50; color: white; }
        img { border-radius: 50%; }
        .btn { padding: 6px 12px; text-decoration: none; color: #fff; border-radius: 5px; }
        .btn-edit { background: #2980b9; }
        .btn-delete { background: #c0392b; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="admin_add_staff.php">➕ Add Staff ID</a>
        <a href="manage_staff.php">👥 Manage Staff</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>👥 Manage Staff</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Staff ID</th>
                <th>Surname</th>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Category</th>
                <th>Passport</th>
                <th>Date Registered</th>
                <th>Actions</th>
            </tr>
            <?php if ($staff_list->num_rows > 0): ?>
                <?php while ($row = $staff_list->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['staff_id']); ?></td>
                    <td><?= htmlspecialchars($row['surname']); ?></td>
                    <td><?= htmlspecialchars($row['firstname']); ?></td>
                    <td><?= htmlspecialchars($row['lastname']); ?></td>
                    <td><?= htmlspecialchars($row['category']); ?></td>
                    <td>
                        <?php if (!empty($row['passport'])): ?>
                            <img src="uploads/<?= $row['passport']; ?>" alt="passport" width="50" height="50">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <a href="edit_staff.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                        <a href="manage_staff.php?delete=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this staff?');">❌ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9">No staff found</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
