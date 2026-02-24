<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_or_username = trim($_POST['id_or_username']); 
    $password = trim($_POST['password']); 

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

    // 🔹 Check Staff login
    $sql = "SELECT * FROM staff WHERE staff_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id_or_username);
    $stmt->execute();
    $staff_result = $stmt->get_result();

    if ($staff_result->num_rows > 0) {
        $row = $staff_result->fetch_assoc();

        // ✅ Verify hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['staff_id'] = $row['staff_id'];
            $_SESSION['surname'] = $row['surname'];
            $_SESSION['passport'] = $row['passport']; // ✅ add passport to session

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
            width: 150px;      /* adjust size */
            height: auto;      /* keeps proportion */
            margin-bottom: 10px;
            }
    </style>
</head>
<body>
     
    <div class="login-box">
        <div class="logo">
            <img src="20250406_220923_transcpr-removebg-preview.png" alt="System Logo">
        <h2>Login</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="id_or_username" placeholder="Staff ID / Admin Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <p>Not registered? <a href="register.php">Register as Staff</a></p>
        </div>
        </div>
    </div>
    <footer>
        <p>Powered by <a href="https://wa.me/qr/3MCBSQUMTBQRJ1" target="_blank">Thrive's Multiplex Enterprise</a></p>
    </footer>
</body>
</html>
