<?php
session_start();
include "db.php"; // expects $conn (mysqli)

// Ensure logged in
if (!isset($_SESSION['staff'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['staff']; // ALWAYS use session value

// If db connection not set in db.php, you can fallback (adjust to your environment)
if (!($conn instanceof mysqli)) {
    die("Database connection not available.");
}

// Small helper: get POST value (trim) — we'll use prepared statements so no manual escaping
function pv($name) {
    return isset($_POST[$name]) ? trim($_POST[$name]) : '';
}

// Collect fields (names must match your form and table)
$category        = pv('category');
$school          = pv('school');
$department      = pv('department');
$designation     = pv('designation');
$title           = pv('title');
$surname         = pv('surname');
$firstname       = pv('firstname');
$lastname        = pv('lastname');
$marital_status  = pv('marital_status');
$sex             = pv('sex');
$dob             = pv('dob');
$pob             = pv('pob');
$nationality     = pv('nationality');
$state           = pv('state');
$district        = pv('district');
$lga             = pv('lga');
$town            = pv('town');
$ward            = pv('ward');
$religion        = pv('religion');
$hobbies         = pv('hobbies');
$perm_address    = pv('perm_address');
$contact_address = pv('contact_address');
$res_address     = pv('res_address');
$phone           = pv('phone');
$gsm             = pv('gsm');
$email           = pv('email');
$blood_group     = pv('blood_group');
$genotype        = pv('genotype');
$spouse_name     = pv('spouse_name');
$children        = pv('children');
$nok_name        = pv('nok_name');
$nok_relation    = pv('nok_relation');
$nok_phone       = pv('nok_phone');
$nok_address     = pv('nok_address');
$first_place_before = pv('first_place_before');
$first_date_before  = pv('first_date_before');
$first_place_fpi    = pv('first_place_fpi');
$appt_type       = pv('appt_type');
$post_appt       = pv('post_appt');
$office_held     = pv('office_held');
$present_appt    = pv('present_appt');
$regularization  = pv('regularization');
$gl              = pv('gl');
$step            = pv('step');
$confirmation    = pv('confirmation');
$first_appt_pub  = pv('first_appt_pub');
$accommodation   = pv('accommodation');
$qualifications  = pv('qualifications');
$union_name      = pv('union_name');
$specialization  = pv('specialization');
$pfa             = pv('pfa');
$pin_code        = pv('pin_code');

$is_locked = 1; // lock on save

// First check whether staff already has biodata
$checkStmt = $conn->prepare("SELECT 1 FROM staff_biodata WHERE staff_id = ?");
$checkStmt->bind_param("s", $staff_id);
$checkStmt->execute();
$checkRes = $checkStmt->get_result();

if ($checkRes && $checkRes->num_rows > 0) {
    // UPDATE existing row
    $sql = "UPDATE staff_biodata SET
        category=?, school=?, department=?, designation=?, title=?, surname=?, firstname=?, lastname=?,
        marital_status=?, sex=?, dob=?, pob=?, nationality=?, state=?, district=?, lga=?, town=?, ward=?, religion=?,
        hobbies=?, perm_address=?, contact_address=?, res_address=?, phone=?, gsm=?, email=?, blood_group=?,
        genotype=?, spouse_name=?, children=?, nok_name=?, nok_relation=?, nok_phone=?, nok_address=?,
        first_place_before=?, first_date_before=?, first_place_fpi=?, appt_type=?, post_appt=?, office_held=?,
        present_appt=?, regularization=?, gl=?, step=?, confirmation=?, first_appt_pub=?, accommodation=?,
        qualifications=?, union_name=?, specialization=?, pfa=?, pin_code=?, is_locked=?
    WHERE staff_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sisssssssssssssssssssssssssssssssssssssssssssssssssi",
        $category, $school, $department, $designation, $title, $surname, $firstname, $lastname,
        $marital_status, $sex, $dob, $pob, $nationality, $state, $district, $lga, $town, $ward, $religion,
        $hobbies, $perm_address, $contact_address, $res_address, $phone, $gsm, $email, $blood_group,
        $genotype, $spouse_name, $children, $nok_name, $nok_relation, $nok_phone, $nok_address,
        $first_place_before, $first_date_before, $first_place_fpi, $appt_type, $post_appt, $office_held,
        $present_appt, $regularization, $gl, $step, $confirmation, $first_appt_pub, $accommodation,
        $qualifications, $union_name, $specialization, $pfa, $pin_code, $is_locked,
        $staff_id
    );
    $ok = $stmt->execute();
} else {
    // INSERT new row
    $sql = "INSERT INTO staff_biodata (
        staff_id, category, school, department, designation, title, surname, firstname, lastname,
        marital_status, sex, dob, pob, nationality, state, district, lga, town, ward, religion,
        hobbies, perm_address, contact_address, res_address, phone, gsm, email, blood_group,
        genotype, spouse_name, children, nok_name, nok_relation, nok_phone, nok_address,
        first_place_before, first_date_before, first_place_fpi, appt_type, post_appt, office_held,
        present_appt, regularization, gl, step, confirmation, first_appt_pub, accommodation,
        qualifications, union_name, specialization, pfa, pin_code, is_locked
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sisssssssssssssssssssssssssssssssssssssssssssssssssi",
        $staff_id, $category, $school, $department, $designation, $title, $surname, $firstname, $lastname,
        $marital_status, $sex, $dob, $pob, $nationality, $state, $district, $lga, $town, $ward, $religion,
        $hobbies, $perm_address, $contact_address, $res_address, $phone, $gsm, $email, $blood_group,
        $genotype, $spouse_name, $children, $nok_name, $nok_relation, $nok_phone, $nok_address,
        $first_place_before, $first_date_before, $first_place_fpi, $appt_type, $post_appt, $office_held,
        $present_appt, $regularization, $gl, $step, $confirmation, $first_appt_pub, $accommodation,
        $qualifications, $union_name, $specialization, $pfa, $pin_code, $is_locked
    );
    $ok = $stmt->execute();
}

if ($ok) {
    echo "<script>
        alert('Biodata saved and locked successfully.');
        window.location.href = 'academic_dashboard.php';
    </script>";
    exit();
} else {
    $err = $conn->error;
    http_response_code(500);
    echo "<h3 style='color:red'>Error saving biodata</h3>";
    echo "<p><strong>MySQL error:</strong> " . htmlspecialchars($err) . "</p>";
    exit();
}
