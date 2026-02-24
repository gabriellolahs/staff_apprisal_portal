<?php
session_start();
include("db.php");

// Check if staff is logged in
if (!isset($_SESSION['staff']) && !isset($_SESSION['temp_staff_id'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['staff'] ?? $_SESSION['temp_staff_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password     = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($new_password === '' || $confirm_password === '') {
        $error = "Please fill in both password fields.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Hash password
        $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

        // Update staff table
        $stmt = $conn->prepare("UPDATE staff SET password = ? WHERE staff_id = ?");
        if (!$stmt) {
            die("SQL Error: " . $conn->error);
        }
        $stmt->bind_param("ss", $hashedPassword, $staff_id);

        if ($stmt->execute()) {
            // Remove temporary session
            unset($_SESSION['temp_staff_id']);
            $_SESSION['staff'] = $staff_id;

            // Get category for redirect
            $res = $conn->query("SELECT category FROM staff WHERE staff_id = '$staff_id'");
            $row = $res->fetch_assoc();

            if ($row['category'] === "Academic Staff") {
                header("Location: academic_dashboard.php");
            } else {
                header("Location: non_academic_dashboard.php");
            }
            exit();
        } else {
            $error = "Failed to update password. Try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 { text-align: center; margin-bottom: 15px; }
        input {
            width: 100%; padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #2980b9;
            color: white; border: none;
            border-radius: 5px; cursor: pointer;
        }
        button:hover { background: #1c5d82; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Set Your Password</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit">Save Password</button>
            <a href="academic_dashboard.php">⬅ Back to Dashboard</a>
        </form>
    </div>
</body>
</html>
