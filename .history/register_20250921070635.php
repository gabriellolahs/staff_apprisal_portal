<?php
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_id   = trim($_POST['staff_id']);
    $surname    = trim($_POST['surname']);
    $firstname  = trim($_POST['firstname']);
    $lastname   = trim($_POST['lastname']);
    $gender     = trim($_POST['gender']);
    $category   = trim($_POST['category']);

    // ✅ Handle Passport Upload
    $passport   = $_FILES['passport']['name'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["passport"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // ✅ Check if uploads folder exists
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // ✅ Validate file is an image
    $check = getimagesize($_FILES["passport"]["tmp_name"]);
    if ($check === false) {
        die("File is not an image.");
    }

    // ✅ Rename file to avoid overwrite (staffID + extension)
    $new_filename = $staff_id . "." . $imageFileType;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($_FILES["passport"]["tmp_name"], $target_file)) {
        // Save only filename in DB
        $passport = $new_filename;
    } else {
        die("Error uploading passport image.");
    }

    // ✅ Insert into Database
    $sql = "INSERT INTO staff (staff_id, surname, firstname, lastname, gender, category, passport) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("sssssss", $staff_id, $surname, $firstname, $lastname, $gender, $category, $passport);

    if ($stmt->execute()) {
        echo "Staff registered successfully!";
        header("Location: login.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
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
            min-height: 50vh;
            background-image: url('20250919_095448.jpg');
            background-repeat: no-repeat;
            background-position:center;
            background-attachment: fixed;
            background-size: cover;
            justify-content: center;
        }
        .register-box {
            padding: 30px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0px 13px 16px rgba(0,0,0,0.1);
            width: 400px;
            margin: 10px;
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
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Staff Registration</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="staff_id" placeholder="Staff ID" required>
            <input type="text" name="surname" placeholder="Surname" required>
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            
            <label>Gender</label>
            <select name="gender" required>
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

            <label>Passport</label>
            <input type="file" name="passport" accept="image/*" required>

            <button type="submit">Register</button>
            <center>
                <a href="login.php" class="btn-back">Back to Login</a>
            </center>
            <div class="footer">
                <a href="https://wa.me/qr/3MCBSQUMTBQRJ1">Powered by Thrive's Hub</a>
            </div>
        </form>
    </div>
</body>
</html>
