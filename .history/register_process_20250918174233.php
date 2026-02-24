<?php
// register_process.php

// Database connection
$servername = "localhost";
$username   = "root";   // change if you set a different username
$password   = "";       // change if you set a different password
$dbname     = "staff_appraisal_db"; // make sure this DB exists

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get form values
$staff_id = trim($_POST['staff_id']);
$surname = trim($_POST['surname']);
$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$age = intval($_POST['age']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Handle passport upload
$passport = $_FILES['passport']['name'];
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true); // create uploads folder if not exists
}
$target_file = $target_dir . basename($passport);

if (move_uploaded_file($_FILES['passport']['tmp_name'], $target_file)) {
    // Save to database
    $sql = "INSERT INTO staff (staff_id, surname, firstname, lastname, age, passport, password) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssiss", $staff_id, $surname, $firstname, $lastname, $age, $target_file, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! You can now login.'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Sorry, there was an error uploading your passport photo.";
}

$conn->close();
?>
