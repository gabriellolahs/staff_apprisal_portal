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
    $conn->query("DELETE FROM staff WHERE id = $id");
    echo "<script>alert('Staff deleted successfully!'); window.location='manage_staff.php';</script>";
}

// Fetch all staff
$staff_list = $conn->query("SELECT * FROM staff ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff - Admin</title>
    <style>
        body {
            margin: 0;
    font-family: Arial, sans-serif;
    display: flex;
    min-height: 50vh; /* Ensures the body takes at least the full viewport height */
    background-image: url('20250919_095448.jpg'); /* Specifies the background image */
    background-repeat: no-repeat; /* Prevents the image from repeating */
    background-position:left; /* Centers the image horizontally and vertically */
    background-attachment: fixed; /* Keeps the background fixed during scroll */
    background-size: cover;
        }
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: #fff;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #f1c40f;
        }
        .sidebar a {
            display: block;
            padding: 15px 20px;
            color: #fff;
            text-decoration: none;
            margin-bottom: 10px;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            flex: 1;
        }
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background: #2c3e50;
            color: white;
        }
        img {
            border-radius: 50%;
        }
        .btn {
            padding: 6px 12px;
            text-decoration: none;
            color: #fff;
            border-radius: 5px;
        }
        .btn-edit {
            background: #2980b9;
        }
        .btn-delete {
            background: #c0392b;
        }
        .btn-edit:hover { background: #1c5d82; }
        .btn-delete:hover { background: #992d22; }
        footer {
            margin-top: 200px;
            text-align: center;
            font-size: 14px;
            color:#f1c40f;
        }
        .logo img {
            width: 150px;
            height: auto;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <center>
            <img src="20250406_220923_transcpr-removebg-preview.png" alt="System Logo">
    </center>
        </div>
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="admin_add_staff.php">➕ Add Staff ID</a>
        <a href="manage_staff.php">👥 Manage Staff</a>
        <a href="logout.php">🚪 Logout</a>
        <footer>
            <p>Powered by Thrive's Hub</p>
        </footer>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="card">
            <h1>👥 Manage Staff</h1>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Staff ID</th>
                    <th>Surname</th>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Age</th>
                    <th>Passport</th>
                    <th>Date Registered</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = $staff_list->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['staff_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['surname']); ?></td>
                    <td><?php echo htmlspecialchars($row['firstname']); ?></td>
                    <td><?php echo htmlspecialchars($row['lastname']); ?></td>
                    <td><?php echo $row['age']; ?></td>
                    <td>
                        <img src="<?php echo $row['passport']; ?>" alt="passport" width="50" height="50">
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="edit_staff.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">✏️ Edit</a>
                        <a href="manage_staff.php?delete=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this staff?');">❌ Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
