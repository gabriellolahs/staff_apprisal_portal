<?php
session_start();
include("db.php");

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

$surname = $_SESSION['surname'];
$staff_id = $_SESSION['staff_id'];

// ✅ Fetch staff details including passport
$sql = "SELECT passport FROM staff WHERE staff_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$passport = $staff['passport'] ?? "default.png"; // fallback if empty
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            background: #f4f6f9;
        }
        .sidebar {
            width: 220px;
            background: #2c3e50;
            height: 100vh;
            color: white;
            padding-top: 20px;
            position: fixed;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            padding: 12px;
            color: white;
            text-decoration: none;
            margin: 5px 15px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background: #1c5d82;
        }
        .main-content {
            margin-left: 220px;
            padding: 20px;
            flex: 1;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .card img {
            border-radius: 8px;
            width: 120px;
            height: 120px;
            object-fit: cover;
            margin-right: 20px;
            border: 2px solid #ccc;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Staff Panel</h2>
        <a href="staff_dashboard.php">🏠 Dashboard</a>
        <a href="submit_appraisal.php">📝 Submit Appraisal</a>
        <a href="view_appraisal.php">📊 View Appraisals</a>
        <a href="profile.php">👤 Profile</a>
        <a href="logout.php">🚪 Logout</a>
         <footer>
    <p>Powered by <a href="https://wa.me/qr/3MCBSQUMTBQRJ1">Thrive's Multiplex Enterprise</a></p>
</footer>
    </div>

    <div class="main-content">
        <div class="card">
            <!-- ✅ Display staff passport -->
            <img src="uploads/<?php echo htmlspecialchars($passport); ?>" alt="Passport">

            <div>
                <h2>Welcome, <?php echo htmlspecialchars($surname); ?>!</h2>
                <p>Your Staff ID: <strong><?php echo htmlspecialchars($staff_id); ?></strong></p>
                <p>Select an option from the menu to continue.</p>
            </div>
        </div>
    </div>
</body>
</html>
