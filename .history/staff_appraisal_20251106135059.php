<?php
// ==================== CONNECT TO DATABASE =====================
include 'db.php';
$staff_id = 'STF001'; // You can replace this with session variable e.g. $_SESSION['staff_id']

// Save data when submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $promo_date = $_POST['promo_date'];
    $promo_from_position = $_POST['promo_from_position'];
    $promo_from_gl = $_POST['promo_from_gl'];
    $promo_from_step = $_POST['promo_from_step'];
    $promo_to_position = $_POST['promo_to_position'];
    $promo_to_gl = $_POST['promo_to_gl'];
    $promo_to_step = $_POST['promo_to_step'];

    $edu_school_name = $_POST['edu_school_name'];
    $edu_year_admit = $_POST['edu_year_admit'];
    $edu_year_grad = $_POST['edu_year_grad'];

    $acad_certificate = $_POST['acad_certificate'];
    $acad_award_date = $_POST['acad_award_date'];
    $acad_grade = $_POST['acad_grade'];
    $acad_award_body = $_POST['acad_award_body'];

    $prof_certificate = $_POST['prof_certificate'];
    $prof_award_date = $_POST['prof_award_date'];
    $prof_award_body = $_POST['prof_award_body'];

    $sql = "INSERT INTO staff_appraisal (
        staff_id, promo_date, promo_from_position, promo_from_gl, promo_from_step,
        promo_to_position, promo_to_gl, promo_to_step, edu_school_name, edu_year_admit, edu_year_grad,
        acad_certificate, acad_award_date, acad_grade, acad_award_body,
        prof_certificate, prof_award_date, prof_award_body
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL error: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssssssiissssssss",
        $staff_id, $promo_date, $promo_from_position, $promo_from_gl, $promo_from_step,
        $promo_to_position, $promo_to_gl, $promo_to_step, $edu_school_name, $edu_year_admit,
        $edu_year_grad, $acad_certificate, $acad_award_date, $acad_grade, $acad_award_body,
        $prof_certificate, $prof_award_date, $prof_award_body
    );

    if ($stmt->execute()) {
        echo "<script>alert('Appraisal record saved successfully!');</script>";
    } else {
        echo "<script>alert('Error saving record: " . $stmt->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Appraisal Form</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 20px;
    }
    .container {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        max-width: 1000px;
        margin: 0 auto;
    }
    h2 {
        text-align: center;
        color: #003366;
        margin-bottom: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 8px 10px;
        text-align: left;
    }
    th {
        background: #003366;
        color: white;
    }
    input[type="text"],
    input[type="date"],
    input[type="number"] {
        width: 100%;
        padding: 6px;
        border: 1px solid #bbb;
        border-radius: 5px;
        box-sizing: border-box;
    }
    button {
        background: #003366;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        display: block;
        margin: 0 auto;
    }
    button:hover {
        background: #0055aa;
    }
    .section-title {
        background: #003366;
        color: white;
        padding: 8px;
        font-weight: bold;
        border-radius: 4px;
        margin-top: 25px;
    }
</style>
</head>
<body>
<div class="container">
    <h2>STAFF APPRAISAL FORM</h2>

        <a href="academic_dashboard.php">🏠 Dashboard</a>
    <form method="POST">
        <div class="section-title">PROMOTION / ADVANCEMENT WITHIN THE HIGHER EDUCATION SYSTEM</div>
        <table>
            <tr>
                <th>Date of Promotion</th>
                <th colspan="3">Promotion From</th>
                <th colspan="3">Promotion To</th>
            </tr>
            <tr>
                <td><input type="date" name="promo_date" required></td>
                <td><input type="text" name="promo_from_position" placeholder="Position"></td>
                <td><input type="text" name="promo_from_gl" placeholder="GL"></td>
                <td><input type="text" name="promo_from_step" placeholder="Step"></td>
                <td><input type="text" name="promo_to_position" placeholder="Position"></td>
                <td><input type="text" name="promo_to_gl" placeholder="GL"></td>
                <td><input type="text" name="promo_to_step" placeholder="Step"></td>
            </tr>
        </table>

        <div class="section-title">RECORD OF EDUCATIONAL INSTITUTIONS</div>
        <table>
            <tr><th>Name of School</th><th>Year Admitted</th><th>Year Graduated</th></tr>
            <tr>
                <td><input type="text" name="edu_school_name"></td>
                <td><input type="number" name="edu_year_admit"></td>
                <td><input type="number" name="edu_year_grad"></td>
            </tr>
        </table>

        <div class="section-title">RECORD OF ACADEMIC QUALIFICATIONS</div>
        <table>
            <tr>
                <th>Certificate</th>
                <th>Award Date</th>
                <th>Grade/Class</th>
                <th>Name & Address of Awarding Body</th>
            </tr>
            <tr>
                <td><input type="text" name="acad_certificate"></td>
                <td><input type="date" name="acad_award_date"></td>
                <td><input type="text" name="acad_grade"></td>
                <td><input type="text" name="acad_award_body"></td>
            </tr>
        </table>

        <div class="section-title">RECORD OF PROFESSIONAL QUALIFICATIONS</div>
        <table>
            <tr>
                <th>Certificate</th>
                <th>Award Date</th>
                <th>Name & Address of Awarding Body</th>
            </tr>
            <tr>
                <td><input type="text" name="prof_certificate"></td>
                <td><input type="date" name="prof_award_date"></td>
                <td><input type="text" name="prof_award_body"></td>
            </tr>
        </table>

        <button type="submit">Save Appraisal</button>
    </form>
</div>
</body>
</html>
