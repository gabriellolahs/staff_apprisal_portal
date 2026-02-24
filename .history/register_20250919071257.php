<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Registration - Staff Appraisal System</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    .container {
      width: 400px;
      margin: 50px auto;
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #333;
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }
    input[type="text"],
    input[type="number"],
    input[type="file"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    button:hover {
      background: #0056b3;
    }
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
  <div class="container">
    <center>
     <div class="logo">
            <img src="20250406_220923_transcpr-removebg-preview.png" alt="System Logo">
          </center>
    <h2>Staff Registration</h2>
    <form action="register_process.php" method="POST" enctype="multipart/form-data">
      
      <label for="staff_id">Staff ID (provided by Admin):</label>
      <input type="text" id="staff_id" name="staff_id" required>

      <label for="surname">Surname:</label>
      <input type="text" id="surname" name="surname" required>

      <label for="firstname">First Name:</label>
      <input type="text" id="firstname" name="firstname" required>

      <label for="lastname">Last Name:</label>
      <input type="text" id="lastname" name="lastname">

      <label for="age">Age:</label>
      <input type="number" id="age" name="age" required>

      <label for="passport">Upload Recent Passport:</label>
      <input type="file" id="passport" name="passport" accept="image/*" required>

      <button type="submit">Register</button>
      <center>
        <a href="login.php" class="btn-back">Back to Login</a>
      </center>
    </form>
    <div class="footer">
      <a href="https://wa.me/qr/3MCBSQUMTBQRJ1">Powered by Thrive's Multiplex Enterprise</a>
    </div>
    </div>
  </div>
</body>
</html>
