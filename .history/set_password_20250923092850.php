<?php
session_start();
include("db.php");

if (!isset($_SESSION['staff'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['staff'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password === $confirm && !empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE staff SET password = ?, has_password = 1 WHERE staff_id = ?");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ss", $hashed, $staff_id);

        if ($stmt->execute()) {
            echo "<script>alert('Password set successfully! You must now log in with your Staff ID and password.'); window.location='academic_dashboard.php';</script>";
        } else {
            echo "<script>alert('Error updating password: " . $stmt->error . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Passwords do not match or are empty!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        .btn-back {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #007bff;
        }
        .btn-back:hover {
            text-decoration: underline;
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
        .details h3 {
            margin-bottom: 20px;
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
        <a href="change_password.php">🔐 Change Password</a>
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
                    <a href="academic_dashboard.php" class="btn-back">Back to Dashboard</a>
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