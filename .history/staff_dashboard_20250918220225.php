<?php
session_start();
if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Dashboard</title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['surname']; ?>!</h1>
    <p>Your Staff ID is: <?php echo $_SESSION['staff_id']; ?></p>
    <a href="logout.php">Logout</a>
</body>
</html>
