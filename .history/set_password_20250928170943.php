<?php
session_start();
include("db.php");

if (!isset($_SESSION['staff'])) {
    die("Unauthorized access. Please login.");
}

$staff_id = $_SESSION['staff'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Use ?? '' to avoid undefined array warnings
    $current_pass = trim($_POST['current_password'] ?? '');
    $new_pass     = trim($_POST['new_password'] ?? '');
    $confirm_pass = trim($_POST['confirm_password'] ?? '');

    // Fetch staff record
    $stmt = $conn->prepare("SELECT surname, password FROM staff WHERE staff_id = ?");
    $stmt->bind_param("s", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        $db_password = $row['password'];
        $db_surname  = $row['surname'];

        $validCurrent = false;

        if (empty($db_password)) {
            // First time → surname is the current password
            if (strcasecmp($current_pass, $db_surname) === 0) {
                $validCurrent = true;
            }
        } else {
            // Normal → check hashed password
            if (password_verify($current_pass, $db_password)) {
                $validCurrent = true;
            }
        }

        if ($validCurrent) {
            if ($new_pass === $confirm_pass) {
                $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE staff SET password=? WHERE staff_id=?");
                $update->bind_param("ss", $hashed, $staff_id);
                if ($update->execute()) {
                    $message = "<p style='color:green;'>Password updated successfully!</p>";
                } else {
                    $message = "<p style='color:red;'>Error updating password. Try again.</p>";
                }
            } else {
                $message = "<p style='color:red;'>New password and confirmation do not match!</p>";
            }
        } else {
            $message = "<p style='color:red;'>Current password is incorrect!</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Password</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; }
        .container {
            width: 400px; margin: 50px auto; background: #fff; padding: 20px;
            border-radius: 8px; box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }
        input {
            width: 100%; padding: 10px; margin: 10px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            width: 100%; padding: 10px; background: #2980b9; color: #fff;
            border: none; border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #1c5d82; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Set Your Password</h2>
        <?php echo $message; ?>
        <form method="POST">
            <input type="password" name="current_password" placeholder="Current Password" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit">Save Password</button>
        </form>
    </div>
</body>
</html>
