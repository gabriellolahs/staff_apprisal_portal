<?php
include("db_connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_id   = trim($_POST['staff_id']);
    $surname    = trim($_POST['surname']);
    $firstname  = trim($_POST['firstname']);
    $category   = trim($_POST['category']);

    $query = "INSERT INTO staff (staff_id, surname, firstname, category) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $staff_id, $surname, $firstname, $category);

    if ($stmt->execute()) {
        echo "<script>alert('Staff registered successfully!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error registering staff.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Registration</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .register-box { width: 350px; margin: 80px auto; padding: 20px; border: 1px solid #ccc; }
        input, select { width: 100%; margin: 5px 0; padding: 8px; }
        button { width: 100%; padding: 10px; background: #007bff; border: none; color: #fff; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Staff Registration</h2>
        <form method="post">
            <input type="text" name="staff_id" placeholder="Staff ID" required>
            <input type="text" name="surname" placeholder="Surname" required>
            <input type="text" name="firstname" placeholder="First Name" required>

            <label>Category</label>
            <select name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Academic Staff">Academic Staff</option>
                <option value="Non Academic Staff">Non Academic Staff</option>
            </select>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
