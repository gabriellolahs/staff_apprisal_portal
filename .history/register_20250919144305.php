<?php
include("db.php");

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
        body {
            margin: 0;
    font-family: Arial, sans-serif;
    display: flex;
    min-height: 50vh; /* Ensures the body takes at least the full viewport height */
    background-image: url('20250919_095448.jpg'); /* Specifies the background image */
    background-repeat: no-repeat; /* Prevents the image from repeating */
    background-position:center; /* Centers the image horizontally and vertically */
    background-attachment: fixed; /* Keeps the background fixed during scroll */
    background-size: cover;
    justify-content: center;
        }
        .register-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
            width: 400px;
            opacity: 25px;
        }
        .register-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        input, select {
            width: 95%;
            padding: 10px;
            margin: 8px 0;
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
        .success { color: green; }
        .error { color: red; }
.footer {
      text-align: center;
      margin-top: 15px;
      font-size: 12px;
      color: #666;
    }
    .btn-back {
      display: inline-block;
      margin-top: 10px;
      font-size: 14px;
      color: #007bff;
      text-decoration: none;
    }
    .btn-back:hover {
      text-decoration: underline;
    }
    .logo img {
            width: 150px;      /* adjust size */
            height: auto;      /* keeps proportion */
            margin-bottom: 0px;
            }
    </style>
</head>
<body>
    <div class="register-box">
	<div class="logo">
            <center>
            <img src="20250406_220923_transcpr-removebg-preview.png" alt="System Logo">
          </center>
        <h2>Staff Registration</h2>
        <form method="post">
            <input type="text" name="staff_id" placeholder="Staff ID" required>
            <input type="text" name="surname" placeholder="Surname" required>
            <input type="text" name="firstname" placeholder="First Name" required>
             <label>Gender</label>
            <select name="category" required>
                <option value="">-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
            <label>Category</label>
            <select name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Academic Staff">Academic Staff</option>
                <option value="Non Academic Staff">Non Academic Staff</option>
            </select>
            <button type="submit">Register</button>
	<center>
        <a href="login.php" class="btn-back">Back to Login</a>
      </center>
        </form>
    </div>
 <div class="footer">
      <a href="https://wa.me/qr/3MCBSQUMTBQRJ1">Powered by Thrive's Multiplex Enterprise</a>
    </div>
</body>
</html>
