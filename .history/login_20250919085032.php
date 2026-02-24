<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_or_username = trim($_POST['id_or_username']); 
    $password_or_surname = trim($_POST['password_or_surname']); 

    // =====================
    // 🔹 Admin Login Check
    // =====================
    $admin_sql = "SELECT * FROM admins WHERE username = ?";
    $admin_stmt = $conn->prepare($admin_sql);
    $admin_stmt->bind_param("s", $id_or_username);
    $admin_stmt->execute();
    $admin_result = $admin_stmt->get_result();

    if ($admin_result->num_rows > 0) {
        $admin_row = $admin_result->fetch_assoc();

        // Compare admin password (plain text)
        if ($password === $admin_row['password']) {
            $_SESSION['admin'] = $admin_row['username'];
            header("Location: admin_dashboard.php");
            exit();
        }
    }

    // =====================
    // 🔹 Staff Login Check
    // =====================
    $staff_sql = "SELECT * FROM staff WHERE staff_id = ?";
    $staff_stmt = $conn->prepare($staff_sql);
    $staff_stmt->bind_param("s", $id_or_username);
    $staff_stmt->execute();
    $staff_result = $staff_stmt->get_result();

    if ($staff_result->num_rows > 0) {
        $staff_row = $staff_result->fetch_assoc();

        // If staff password is hashed
        if (password_verify($password, $staff_row['password'])) {
            $_SESSION['staff_id'] = $staff_row['staff_id'];
            $_SESSION['surname'] = $staff_row['surname'];
            $_SESSION['passport'] = $staff_row['passport'];

            header("Location: staff_dashboard.php");
            exit();
        }

        // If staff password is plain text
        if ($password === $staff_row['password']) {
            $_SESSION['staff_id'] = $staff_row['staff_id'];
            $_SESSION['surname'] = $staff_row['surname'];
            $_SESSION['passport'] = $staff_row['passport'];

            header("Location: staff_dashboard.php");
            exit();
        }
    }

    // ❌ If neither admin nor staff match
    $error = "❌ Invalid Staff ID/Admin Username or Password!";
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
            <input type="text" name="id_or_username" placeholder="Staff ID / Admin Username" required><br>
            <input type="surname / password" name="surname / password" placeholder="surname / password" required><br>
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
