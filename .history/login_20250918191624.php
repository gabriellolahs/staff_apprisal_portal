<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staffid = trim($_POST['staffid']);
    $password = trim($_POST['password']);

    // ---- Check Admin Login ----
    $admin_sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
    $admin_stmt = $conn->prepare($admin_sql);
    $admin_stmt->bind_param("ss", $staffid, $password);
    $admin_stmt->execute();
    $admin_result = $admin_stmt->get_result();

    if ($admin_result->num_rows > 0) {
        $_SESSION['admin'] = $staffid;
        header("Location: admin_dashboard.php");
        exit();
    }

    // ---- Check Staff Login ----
    $staff_sql = "SELECT * FROM staff WHERE staffid = ? AND surname = ?";
    $staff_stmt = $conn->prepare($staff_sql);
    $staff_stmt->bind_param("ss", $staffid, $password);
    $staff_stmt->execute();
    $staff_result = $staff_stmt->get_result();

    if ($staff_result->num_rows > 0) {
        $_SESSION['staff'] = $staffid;
        header("Location: staff_dashboard.php");
        exit();
    }

    // ---- If neither matches ----
    $error = "Invalid Staff ID/Admin Username or Password!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Staff Appraisal System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php if (!empty($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
        <form method="POST" action="">
            <label>Staff ID / Admin Username:</label>
            <input type="text" name="staffid" required>

            <label>Password (Surname for staff / Admin password):</label>
            <input type="text" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
