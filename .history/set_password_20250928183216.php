<?php
session_start();
include("db_connect.php");

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = trim($_POST['new_password']);
    $confirm_pass = trim($_POST['confirm_password']);

    if ($new_pass === $confirm_pass) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE staff SET password=? WHERE staff_id=?");
        $update->bind_param("ss", $hashed, $staff_id);
        if ($update->execute()) {
            $message = "<p style='color:green;'>✅ Password updated successfully! You can now login with your Staff ID and Password.</p>";
        } else {
            $message = "<p style='color:red;'>❌ Error updating password. Try again.</p>";
        }
    } else {
        $message = "<p style='color:red;'>❌ Passwords do not match!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9;
               display: flex; align-items: center; justify-content: center; height: 100vh; margin:0; }
        .container {
            width: 400px; background: #fff; padding: 25px;
            border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; margin-bottom: 15px; color: #2c3e50; }
        input {
            width: 100%; padding: 10px; margin: 8px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            width: 100%; padding: 10px; margin-top: 12px;
            background: #27ae60; color: #fff; border: none;
            border-radius: 5px; font-size: 15px; cursor: pointer;
        }
        button:hover { background: #1e8449; }
        .msg { text-align:center; font-size:14px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Set Your Password</h2>
        <div class="msg"><?= $message ?></div>
        <form method="POST">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit">Save Password</button>
            <a href="academic_dashboard.php" class="btn-back">Back to Dashboard</a>
        </form>
    </div>
</body>
</html>