<?php
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_id   = trim($_POST['staff_id']);
    $surname    = trim($_POST['surname']);
    $firstname  = trim($_POST['firstname']);
    $othername  = trim($_POST['othername']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $gender     = trim($_POST['gender']);
    $department = trim($_POST['department']);
    
    // Handle passport upload
    $passport = null;
    if (isset($_FILES['passport']) && $_FILES['passport']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $passport = $target_dir . basename($_FILES["passport"]["name"]);
        move_uploaded_file($_FILES["passport"]["tmp_name"], $passport);
    }

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO staff (staff_id, surname, firstname, othername, email, phone, gender, department, passport, date_registered) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssssss", $staff_id, $surname, $firstname, $othername, $email, $phone, $gender, $department, $passport);

    if ($stmt->execute()) {
        $success = "✅ Staff registered successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration</title>
    
</head>
<body>
    <div class="register-box">
        <h2>Staff Registration</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="staff_id" placeholder="Staff ID" required>
            <input type="text" name="surname" placeholder="Surname" required>
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="othername" placeholder="Other Name">
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Phone" required>
            
            <select name="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <input type="text" name="department" placeholder="Department" required>
            <input type="file" name="passport" accept="image/*">

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
