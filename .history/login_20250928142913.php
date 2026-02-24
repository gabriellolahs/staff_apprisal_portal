<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("db.php");

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_or_username      = trim($_POST['id_or_username'] ?? '');
    $surname_or_password = trim($_POST['surname_or_password'] ?? '');

    if ($id_or_username === '' || $surname_or_password === '') {
        $error = "Please fill in all fields.";
    } else {
        // ✅ 1. Check Admin login
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $id_or_username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $row = $result->fetch_assoc();
                if (password_verify($surname_or_password, $row['password'])) {
                    $_SESSION['admin'] = $row['username'];
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    $error = "Invalid admin credentials!";
                }
            }
            $stmt->close();
        } else {
            die("SQL Error (admins): " . $conn->error);
        }

        // ✅ 2. Check Staff login
        if (!isset($_SESSION['admin'])) {
            $stmt = $conn->prepare("SELECT * FROM staff WHERE staff_id = ?");
            if ($stmt) {
                $stmt->bind_param("s", $id_or_username);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows === 1) {
                    $row = $result->fetch_assoc();
                    $validLogin = false;

                    if (empty($row['password'])) {
                        // First login (surname)
                        if (strcasecmp($surname_or_password, $row['surname']) === 0) {
                            $validLogin = true;
                        }
                    } else {
                        // Normal login (password)
                        if (password_verify($surname_or_password, $row['password'])) {
                            $validLogin = true;
                        }
                    }

                    if ($validLogin) {
                        // Save session
                        $_SESSION['staff']     = $row['staff_id'];
                        $_SESSION['surname']   = $row['surname'];
                        $_SESSION['firstname'] = $row['firstname'];
                        $_SESSION['lastname']  = $row['lastname'];
                        $_SESSION['gender']    = $row['gender'];
                        $_SESSION['category']  = $row['category'];
                        $_SESSION['passport']  = $row['passport'];

                        // Redirect by category
                        if ($row['category'] === "Academic Staff") {
                            header("Location: academic_dashboard.php");
                        } elseif ($row['category'] === "Non Academic Staff") {
                            header("Location: non_academic_dashboard.php");
                        } else {
                            $error = "Unknown staff category.";
                        }
                        exit();
                    } else {
                        $error = "Invalid staff login!";
                    }
                } else {
                    $error = "Staff ID not found!";
                }
                $stmt->close();
            } else {
                die("SQL Error (staff): " . $conn->error);
            }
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
        .login-box h1 { margin-bottom: 20px; color: #2c3e50; }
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
        button:hover { background: #1c5d82; }
        .error { color: red; margin-bottom: 10px; }
        .links { margin-top: 10px; }
        .links a { text-decoration: none; color: #2980b9; }
        .links a:hover { text-decoration: underline; }
        footer { font-size: 13px; color: #555; }
        footer a { color: #2980b9; text-decoration: none; }
        footer a:hover { text-decoration: underline; }
        .logo img { width: 150px; margin-bottom: 10px; }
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
            <input type="password" name="surname_or_password" placeholder="Surname (first login) / Password" required><br>
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <p>Not registered? <a href="register.php">Register as Staff</a></p>
        </div>
    </div>
    <footer>
        <p>Powered by <a href="https://wa.me/qr/3MCBSQUMTBQRJ1" target="_blank">Thrive's Hub</a></p>
    </footer>
</body>
</html>
