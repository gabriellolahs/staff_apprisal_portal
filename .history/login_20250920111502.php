<?php
session_start();
include("db.php");

iif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_or_username = isset($_POST['id_or_username']) ? trim($_POST['id_or_username']) : '';
    $surname_or_password = isset($_POST['surname_or_password']) ? trim($_POST['surname_or_password']) : '';

    // ✅ Check staff in DB
    $sql = "SELECT * FROM staff WHERE staff_id = ? AND surname = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $staff_id, $surname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $staff = $result->fetch_assoc();

        // Save session
        $_SESSION['staff_id']  = $staff['staff_id'];
        $_SESSION['surname']   = $staff['surname'];
        $_SESSION['firstname'] = $staff['firstname'];
        $_SESSION['lastname']  = $staff['lastname'];
        $_SESSION['gender']    = $staff['gender'];
        $_SESSION['category']  = $staff['category'];
        $_SESSION['passport']  = $staff['passport'];

        // ✅ Redirect based on category
        if ($staff['category'] == "Academic Staff") {
            header("Location: academic_dashboard.php");
        } elseif ($staff['category'] == "Non Academic Staff") {
            header("Location: non_academic_dashboard.php");
        } else {
            echo "<script>alert('Unknown category!'); window.location='login.php';</script>";
        }
        exit();
    } else {
        echo "<script>alert('Invalid Staff ID or Surname'); window.location='login.php';</script>";
    }

    $stmt->close();
    $conn->close();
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
            <input type="text" name="surname_or_password" placeholder="Surname (Staff) / Password (Admin)" required><br>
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