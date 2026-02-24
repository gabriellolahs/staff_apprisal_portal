<?php
// register_process.php
session_start();

// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "staff_appraisal_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get form values
$staff_id  = trim($_POST['staff_id']);
$surname   = trim($_POST['surname']);
$firstname = trim($_POST['firstname']);
$lastname  = trim($_POST['lastname']);
$age       = intval($_POST['age']);
$password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

// ✅ Step 1: Check if Staff ID exists in allowed_staff
$check_sql = "SELECT * FROM allowed_staff WHERE staff_id = ?";
$stmt = $conn->prepare($check_sql);
$stmt->bind_param("s", $staff_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Your Staff ID is not authorized. Please contact Admin.'); window.location='register.php';</script>";
    exit();
}
$stmt->close();

// ✅ Step 2: Check if Staff already registered
$check_sql2 = "SELECT * FROM staff WHERE staff_id = ?";
$stmt2 = $conn->prepare($check_sql2);
$stmt2->bind_param("s", $staff_id);
$stmt2->execute();
$result2 = $stmt2->get_result();

if ($result2->num_rows > 0) {
    echo "<script>alert('This Staff ID is already registered. Please login.'); window.location='login.php';</script>";
    exit();
}
$stmt2->close();

// ✅ Step 3: Handle passport upload
$passport = "";
if (isset($_FILES['passport']) && $_FILES['passport']['error'] == 0) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Rename file with timestamp for uniqueness
    $fileName = time() . "_" . basename($_FILES["passport"]["name"]);
    $target_file = $target_dir . $fileName;

    if (move_uploaded_file($_FILES["passport"]["tmp_name"], $target_file)) {
        $passport = $fileName; // ✅ save only file name in DB
    }
}

// ✅ Step 4: Insert into staff table
$sql = "INSERT INTO staff (staff_id, surname, firstname, lastname, age, passport, password) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssiss", $staff_id, $surname, $firstname, $lastname, $age, $passport, $password);

if ($stmt->execute()) {
    // Save details into session
    $_SESSION['staff_id'] = $staff_id;
    $_SESSION['surname']  = $surname;
    $_SESSION['passport'] = $passport;

    header("Location: staff_dashboard.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
