<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_type = $_POST['login_type'];
    $id_or_username = trim($_POST['id_or_username']); 
    $surname_or_password = trim($_POST['surname_or_password']); 

    if ($login_type === "admin") {
        // =====================
        // 🔹 Admin Login
        // =====================
        $admin_sql = "SELECT * FROM admins WHERE username = ? AND password = ?";
        $admin_stmt = $conn->prepare($admin_sql);
        $admin_stmt->bind_param("ss", $id_or_username, $surname_or_password);
        $admin_stmt->execute();
        $admin_result = $admin_stmt->get_result();

        if ($admin_result->num_rows > 0) {
            $admin_row = $admin_result->fetch_assoc();
            $_SESSION['admin'] = $admin_row['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "❌ Invalid Admin Username or Password!";
        }
    } 
    elseif ($login_type === "staff") {
        // =====================
        // 🔹 Staff Login
        // =====================
        $staff_sql = "SELECT * FROM staff WHERE staff_id = ? AND surname = ?";
        $staff_stmt = $conn->prepare($staff_sql);
        $staff_stmt->bind_param("ss", $id_or_username, $surname_or_password);
        $staff_stmt->execute();
        $staff_result = $staff_stmt->get_result();

        if ($staff_result->num_rows > 0) {
            $staff_row = $staff_result->fetch_assoc();
            $_SESSION['staff_id'] = $staff_row['staff_id'];
            $_SESSION['surname'] = $staff_row['surname'];
            $_SESSION['passport'] = $staff_row['passport'];
            header("Location: staff_dashboard.php");
            exit();
        } else {
            $error = "❌ Invalid Staff ID or Surname!";
        }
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
            flex-direction: column;
        }
        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
            width: 320px;
            text-align: center;
        }
        .login-box h1 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        input, select {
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
        footer {
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }
        footer a {
            color: #2980b9;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
        .logo img {
            width: 150px;
            height: auto;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
     
    <div class="login-box">
        <div class="logo">
            <img src="20250406_220923_transcpr-removebg-preview.png" alt="System Logo">
        </div>
        <h1>Login</h1>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <select name="login_type" required>
                <option value="">-- Select Login Type --</option>
                <option value="admin">Admin</option>
                <option value="staff">Staff</option>
            </select><br>
            
            <input type="text" name="id_or_username" placeholder="Staff ID / Admin Username" required><br>
            <input type="text" name="surname_or_password" placeholder="Surname (for Staff) / Password (for Admin)" required><br>
            
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <p>Not registered? <a href="register.php">Register as Staff</a></p>
        </div>
    </div>

    <footer>
        <p>Powered by <a href="https://wa.me/qr/3MCBSQUMTBQRJ1" target="_blank">Thrive's Multiplex Enterprise</a></p>
    </footer>
</body>
</html>
