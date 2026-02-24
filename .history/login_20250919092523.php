<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_or_username = trim($_POST['id_or_username']);
    $surname_or_password = trim($_POST['surname_or_password']); // For staff: surname, For admin: password

    // ✅ First, check Admin table
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $id_or_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        // Admin login requires password
        if (password_verify($surname_or_password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit();
        }
    }

    // ✅ If not admin, check Staff table (staff_id + surname)
    $stmt = $conn->prepare("SELECT * FROM staff WHERE staff_id = ? AND surname = ?");
    $stmt->bind_param("ss", $id_or_username, $surname_or_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['staff'] = $row['staff_id'];
        $_SESSION['surname'] = $row['surname'];
        header("Location: staff_dashboard.php");
        exit();
    }

    // If both fail
    $error = "Invalid Staff ID/Surname or Admin Username/Password!";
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
            <input type="text" name="surname_or_password" placeholder="Surname (Staff) / Password (Admin)" required><br>
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <p>Not registered? <a href="register.php">Register as Staff</a></p>
        </div>
    </div>
</body>
</html>
