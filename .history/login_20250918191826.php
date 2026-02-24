<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_or_username = trim($_POST['id_or_username']);
    $password = trim($_POST['password']);

    // ✅ First, check Admin table
    $admin_sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
    $admin_stmt = $conn->prepare($admin_sql);
    $admin_stmt->bind_param("ss", $id_or_username, $password);
    $admin_stmt->execute();
    $admin_result = $admin_stmt->get_result();

    if ($admin_result->num_rows > 0) {
        $_SESSION['admin'] = $id_or_username;
        header("Location: admin_dashboard.php");
        exit();
    }

    // ✅ If not admin, check Staff table
    $stmt = $conn->prepare("SELECT * FROM staff WHERE staff_id = ?");
    $stmt->bind_param("s", $id_or_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['staff'] = $row['staff_id'];
            $_SESSION['surname'] = $row['surname'];
            header("Location: staff_dashboard.php");
            exit();
        }
    }

    // If both fail
    $error = "Invalid Staff ID/Admin Username or Password!";
}
?>
