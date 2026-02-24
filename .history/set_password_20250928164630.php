<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $user_id = $_SESSION['user_id'];

    // Fetch the current password (surname or already set one)
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($db_password);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current_password, $db_password)) {
        echo "❌ Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        echo "❌ New passwords do not match.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $update->bind_param("si", $hashed_password, $user_id);
        if ($update->execute()) {
            echo "✅ Password updated successfully.";
        } else {
            echo "❌ Error updating password.";
        }
        $update->close();
    }
}
?>

<form method="post">
    <label>Current Password</label><br>
    <input type="password" name="current_password" required><br><br>

    <label>New Password</label><br>
    <input type="password" name="new_password" required><br><br>

    <label>Confirm New Password</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit">Update Password</button>
</form>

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
