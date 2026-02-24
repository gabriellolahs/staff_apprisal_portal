<?php
session_start();
include("db.php");

// Check if staff is logged in
if (!isset($_SESSION['staff'])) {
    die("You must be logged in as staff to set a password.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';

    if (!empty($new_password)) {
        // Hash the password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Prepare the SQL query
        $stmt = $conn->prepare("UPDATE staff SET password = ? WHERE staff_id = ?");
        if (!$stmt) {
            die("SQL Error: " . $conn->error); // Debugging line
        }

        // Bind values
        $stmt->bind_param("ss", $hashed_password, $_SESSION['staff']);

        // Execute query
        if ($stmt->execute()) {
            echo "✅ Password updated successfully!";
            // Redirect to dashboard
            header("Location: academic_dashboard.php"); 
            exit();
        } else {
            echo "❌ Failed to update password: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "❌ Please enter a new password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            height: 100vh;
        }
        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: white;
            padding: 20px;
        }
        .sidebar h2 {
            color: #f1f1f1;
            font-size: 20px;
            margin-bottom: 20px;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .main-content {
            flex-grow: 1;
            background: #f4f6f9;
            padding: 20px;
        }
        .card {
            max-width: 500px;
            margin: auto;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        .btn-custom {
            background: #007bff;
            color: white;
            border-radius: 10px;
        }
        .btn-custom:hover {
            background: #0056b3;
        }
        .logo img {
            width: 150px;
            height: auto;
        }
        .main {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            transition: margin-left 0.3s;
            position: center;
        }
        .main.shift {
            margin-left: 260px;
        }
        .details {
            flex: 2;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-right: 20px;
        }
        .details h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .details p {
            font-size: 16px;
            margin: 10px 0;
            color: #333;
        }
        .details strong {
            color: #2c3e50;
        }
        footer {
            text-align: center;
            padding: 10px;
            background: #2c3e50;
            color: #fff;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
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
        <h2>Academic Menu</h2>
        <a href="academic_dashboard.php">🏠 Dashboard</a>
        <a href="academic_profile.php">👤 Profile</a>
        <a href="academic_appraisal.php">📝 Appraisal</a>
        <a href="academic_reports.php">📊 Reports</a>
        <a href="set_password.php">🔑 Set Password</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
    <div class="main" id="main">
        <div class="details">
            <h3>🔑 Set Your Password</h3>
            <div class="card p-4 bg-white">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-custom w-100">Save Password</button>
                    <a href="change_password.php">Change Password</a>
                </form>
            </div>
        </div>
    </div>
    <footer>
        Powered by <a href="https://wa.me/qr/3MCBSQUMTBQRJ1" target="_blank" style="color:#1abc9c;">Thrive's Hub</a>
    </footer>

    <script>
        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle("active");
            document.getElementById("main").classList.toggle("shift");
        }
    </script>
</body>
</html>