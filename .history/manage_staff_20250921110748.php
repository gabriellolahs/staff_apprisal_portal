<?php
// manage_staff.php
session_start();

// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "staff_appraisal_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Delete staff (if requested)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM staff WHERE id = $id") === TRUE) {
        echo "<script>alert('Staff deleted successfully!'); window.location='manage_staff.php';</script>";
    } else {
        echo "<script>alert('Error deleting staff: " . $conn->error . "');</script>";
    }
}

// Fetch all staff
$sql = "SELECT id, staff_id, surname, firstname, lastname,gender, categoy passport, created_at FROM staff ORDER BY created_at DESC";
$staff_list = $conn->query($sql);

if (!$staff_list) {
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff - Admin</title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; }
        .sidebar { width:250px; background:#2c3e50; color:#fff; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
        .sidebar h2 { text-align:center; margin-bottom:30px; color:#f1c40f; }
        .sidebar a { display:block; padding:15px 20px; color:#fff; text-decoration:none; margin-bottom:10px; }
        .sidebar a:hover { background:#34495e; }
        .main-content { margin-left:250px; padding:20px; }
        table { width:100%; border-collapse:collapse; margin-top:20px; }
        table, th, td { border:1px solid #ddd; }
        th, td { padding:12px; text-align:left; }
        th { background:#2c3e50; color:#fff; }
        img { border-radius:50%; }
        .btn { padding:6px 12px; text-decoration:none; color:#fff; border-radius:5px; }
        .btn-edit { background:#2980b9; }
        .btn-delete { background:#c0392b; }
        .btn-edit:hover { background:#1c5d82; }
        .btn-delete:hover { background:#992d22; }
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
                <th>Gender</th>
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
                    <td><?= htmlspecialchars($row['gender']); ?></td>
                    <td><?= htmlspecialchars($row['category']); ?></td>
                    <td>
                        <img src="<?= $row['passport']; ?>" alt="passport" width="50" height="50">
                    </td>
                    <td><?= $row['created_at']; ?></td>
                    <td>
                        <a href="edit_staff.php?id=<?= $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                        <a href="manage_staff.php?delete=<?= $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this staff?');">❌ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align:center; color:red;">No staff found in database.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
