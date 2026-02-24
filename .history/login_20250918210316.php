<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_or_username = trim($_POST['id_or_username']);
    $password = trim($_POST['password']); // here password = surname for staff

    // 🔹 Check Admin login first
    $admin_sql = "SELECT * FROM admins WHERE username = ? AND password = ?";
    $admin_stmt = $conn->prepare($admin_sql);
    $admin_stmt->bind_param("ss", $id_or_username, $password);
    $admin_stmt->execute();
    $admin_result = $admin_stmt->get_result();

    if ($admin_result->num_rows > 0) {
        $_SESSION['admin'] = $id_or_username;
        header("Location: admin_dashboard.php");
        exit();
    }

       // 🔹 If not admin, check Staff table
    $staff_sql = "SELECT * FROM staff WHERE staff_id = ? AND surname = ?";
    $staff_stmt = $conn->prepare($staff_sql);

    if (!$staff_stmt) {
        die("Staff SQL Error: " . $conn->error);
    }

    $staff_stmt->bind_param("ss", $id_or_username, $password);
    $staff_stmt->execute();
    $staff_result = $staff_stmt->get_result();

    if ($staff_result->num_rows === 1) {
        $row = $staff_result->fetch_assoc();
        $_SESSION['staff'] = $row['staff_id'];
        $_SESSION['surname'] = $row['surname'];
        header("Location: staff_dashboard.php");
        exit();
    }


    // ❌ If both fail
    $error = "Invalid Staff ID/Admin Username or Password!";
    echo "DEBUG: Staff ID entered = $id_or_username, Password/Surname entered = $password <br>";

// Test the staff query manually
$check_sql = "SELECT * FROM staff WHERE staff_id = '$id_or_username' AND surname = '$password'";
$check_result = $conn->query($check_sql);
if ($check_result && $check_result->num_rows > 0) {
    echo "DEBUG: Found match with direct query.<br>";
} else {
    echo "DEBUG: No match found in staff table.<br>";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
            width: 320px;
            text-align: center;
        }
        .login-box h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #2980b9;
            border: none;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #1c5d82;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        .links {
            margin-top: 10px;
        }
        .links a {
            text-decoration: none;
            color: #2980b9;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="id_or_username" placeholder="Staff ID / Admin Username" required><br>
            <input type="text" name="password" placeholder="Password / Surname" required><br>
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <p>Not registered? <a href="register.php">Register as Staff</a></p>
        </div>
    </div>
</body>
</html>
