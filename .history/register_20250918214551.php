<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_id = trim($_POST['staff_id']);
    $surname = trim($_POST['surname']);
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $age = trim($_POST['age']);

    if (!empty($staff_id) && !empty($surname) && !empty($first_name) && !empty($last_name)) {
        // Insert into staff table
        $sql = "INSERT INTO staff (staff_id, surname, first_name, last_name, age, registered) 
                VALUES (?, ?, ?, ?, ?, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $staff_id, $surname, $first_name, $last_name, $age);

        if ($stmt->execute()) {
            $_SESSION['success'] = "✅ Staff registered successfully. Please login.";
            header("Location: login.php");
            exit;
        } else {
            $error = "❌ Error: Could not register staff.";
        }
    } else {
        $error = "⚠️ All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Staff</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .btn-back {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background: #555;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-back:hover {
            background: #333;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Staff Registration</h2>

        <?php if (!empty($error)): ?>
            <p style="color:red;"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Staff ID</label>
            <input type="text" name="staff_id" required>

            <label>Surname</label>
            <input type="text" name="surname" required>

            <label>First Name</label>
            <input type="text" name="first_name" required>

            <label>Last Name</label>
            <input type="text" name="last_name" required>

            <label>Age</label>
            <input type="number" name="age" required>

            <button type="submit">Register</button>
        </form>

        <!-- ✅ Back button -->
        <a href="login.php" class="btn-back">⬅ Back to Login</a>
    </div>
</body>
</html>
