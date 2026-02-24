<?php
session_start();
include("db_connect.php"); // <-- make sure you have db_connect.php with $conn

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = trim($_POST['user_id']); // staff_id or admin username
    $input   = trim($_POST['password']); // surname or password

    // 1. Check if Admin
    $query = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($input, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['role'] = "admin";
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "❌ Invalid Admin username or password.";
        }
    } else {
        // 2. Check if Staff
        $query = "SELECT * FROM staff WHERE staff_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $staff = $result->fetch_assoc();

            if (empty($staff['password'])) {
                // First time login → surname as password
                if (strcasecmp($input, $staff['surname']) === 0) {
                    $_SESSION['staff_id'] = $staff['staff_id'];
                    $_SESSION['role'] = "staff";
                    $_SESSION['category'] = $staff['category'];
                    header("Location: set_password.php");
                    exit();
                } else {
                    $error = "❌ Invalid Staff ID or Surname.";
                }
            } else {
                // Password already set
                if (password_verify($input, $staff['password'])) {
                    $_SESSION['staff_id'] = $staff['staff_id'];
                    $_SESSION['role'] = "staff";
                    $_SESSION['category'] = $staff['category'];
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "❌ Invalid Staff ID or Password.";
                }
            }
        } else {
            $error = "❌ No user found with that ID.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Staff Appraisal System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            width: 350px;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #2c3e50;
        }
        .error {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-bottom: 10px;
        }
        label {
            font-size: 14px;
            display: block;
            margin-top: 10px;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
            font-size: 14px;
        }
        input:focus {
            border-color: #2980b9;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #2980b9;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover {
            background: #1c5d82;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>User Login</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>Staff ID / Admin Username</label>
            <input type="text" name="user_id" required>

            <label>Password / Surname (if first login)</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
