<?php
session_start();

// --- Database Connection ---
$servername = "localhost";
$username   = "root"; 
$password   = "";     
$dbname     = "staff_appraisal"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// --- Get Staff ID ---
$staff_id = $_POST['staff_id'] ?? ($_SESSION['staff_id'] ?? '');
if (empty($staff_id)) {
    die("Invalid staff ID. Please log in again.");
}

// --- Collect Form Data ---
$category        = $_POST['category'] ?? '';
$school          = $_POST['school'] ?? '';
$department      = $_POST['department'] ?? '';
$designation     = $_POST['designation'] ?? '';
$title           = $_POST['title'] ?? '';
$surname         = $_POST['surname'] ?? '';
$firstname       = $_POST['firstname'] ?? '';
$lastname        = $_POST['lastname'] ?? '';
$marital_status  = $_POST['marital_status'] ?? '';
$sex             = $_POST['sex'] ?? '';
$dob             = $_POST['dob'] ?? '';
$pob             = $_POST['pob'] ?? '';
$nationality     = $_POST['nationality'] ?? '';
$state           = $_POST['state'] ?? '';
$district        = $_POST['district'] ?? '';
$lga             = $_POST['lga'] ?? '';
$town            = $_POST['town'] ?? '';
$ward            = $_POST['ward'] ?? '';
$religion        = $_POST['religion'] ?? '';
$hobbies         = $_POST['hobbies'] ?? '';
$perm_address    = $_POST['perm_address'] ?? '';
$contact_address = $_POST['contact_address'] ?? '';
$res_address     = $_POST['res_address'] ?? '';
$phone           = $_POST['phone'] ?? '';
$gsm             = $_POST['gsm'] ?? '';
$email           = $_POST['email'] ?? '';
$blood_group     = $_POST['blood_group'] ?? '';
$genotype        = $_POST['genotype'] ?? '';
$spouse_name     = $_POST['spouse_name'] ?? '';
$children        = $_POST['children'] ?? '';
$nok_name        = $_POST['nok_name'] ?? '';
$nok_relation    = $_POST['nok_relation'] ?? '';
$nok_phone       = $_POST['nok_phone'] ?? '';
$nok_address     = $_POST['nok_address'] ?? '';
$first_place_before = $_POST['first_place_before'] ?? '';
$first_date_before  = $_POST['first_date_before'] ?? '';
$first_place_fpi    = $_POST['first_place_fpi'] ?? '';
$appt_type       = $_POST['appt_type'] ?? '';
$post_appt       = $_POST['post_appt'] ?? '';
$office_held     = $_POST['office_held'] ?? '';
$present_appt    = $_POST['present_appt'] ?? '';
$regularization  = $_POST['regularization'] ?? '';
$gl              = $_POST['gl'] ?? '';
$step            = $_POST['step'] ?? '';
$confirmation    = $_POST['confirmation'] ?? '';
$first_appt_pub  = $_POST['first_appt_pub'] ?? '';
$accommodation   = $_POST['accommodation'] ?? '';
$qualifications  = $_POST['qualifications'] ?? '';
$union_name      = $_POST['union_name'] ?? '';
$specialization  = $_POST['specialization'] ?? '';
$pfa             = $_POST['pfa'] ?? '';
$pin_code        = $_POST['pin_code'] ?? '';


// --- Check if staff already submitted and locked ---
$check = $conn->prepare("SELECT is_locked FROM staff_biodata WHERE staff_id = ?");
$check->bind_param("s", $staff_id);
$check->execute();
$result = $check->get_result();
$row = $result->fetch_assoc();

if ($row && $row['is_locked'] == 1) {
    echo "<script>
        alert('Your biodata is already locked. Please contact the admin for any updates.');
        window.location.href = 'academic_dashboard.php';
    </script>";
    exit();
}

// --- If record exists, update it; otherwise, insert new ---
if ($row) {
    $stmt = $conn->prepare("UPDATE staff_biodata SET
        category=?, school=?, department=?, designation=?, title=?, surname=?, firstname=?, lastname=?, marital_status=?, sex=?, dob=?, pob=?, nationality=?, state=?, district=?, lga=?, town=?, ward=?, religion=?, hobbies=?, perm_address=?, contact_address=?, res_address=?, phone=?, gsm=?, email=?, blood_group=?, genotype=?, spouse_name=?, children=?, nok_name=?, nok_relation=?, nok_phone=?, nok_address=?, first_place_before=?, first_date_before=?, first_place_fpi=?, appt_type=?, post_appt=?, office_held=?, present_appt=?, regularization=?, gl=?, step=?, confirmation=?, first_appt_pub=?, accommodation=?, qualifications=?, union_name=?, specialization=?, pfa=?, pin_code=? 
        WHERE staff_id=?");
    $stmt->bind_param("sssssssssssssssssssssssssssssssssssssssssssssssss",
        $category, $school, $department, $designation, $title, $surname, $firstname, $lastname,
        $marital_status, $sex, $dob, $pob, $nationality, $state, $district, $lga, $town, $ward,
        $religion, $hobbies, $perm_address, $contact_address, $res_address, $phone, $gsm, $email,
        $blood_group, $genotype, $spouse_name, $children, $nok_name, $nok_relation, $nok_phone,
        $nok_address, $first_place_before, $first_date_before, $first_place_fpi, $appt_type,
        $post_appt, $office_held, $present_appt, $regularization, $gl, $step, $confirmation,
        $first_appt_pub, $accommodation, $qualifications, $union_name, $specialization, $pfa,
        $pin_code, $staff_id);
} else {
    $stmt = $conn->prepare("INSERT INTO staff_biodata (
        staff_id, category, school, department, designation, title, surname, firstname, lastname,
        marital_status, sex, dob, pob, nationality, state, district, lga, town, ward, religion,
        hobbies, perm_address, contact_address, res_address, phone, gsm, email, blood_group,
        genotype, spouse_name, children, nok_name, nok_relation, nok_phone, nok_address,
        first_place_before, first_date_before, first_place_fpi, appt_type, post_appt, office_held,
        present_appt, regularization, gl, step, confirmation, first_appt_pub, accommodation,
        qualifications, union_name, specialization, pfa, pin_code, is_locked
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)");
    $stmt->bind_param("sssssssssssssssssssssssssssssssssssssssssssssssss",
        $staff_id, $category, $school, $department, $designation, $title, $surname, $firstname,
        $lastname, $marital_status, $sex, $dob, $pob, $nationality, $state, $district, $lga,
        $town, $ward, $religion, $hobbies, $perm_address, $contact_address, $res_address, $phone,
        $gsm, $email, $blood_group, $genotype, $spouse_name, $children, $nok_name, $nok_relation,
        $nok_phone, $nok_address, $first_place_before, $first_date_before, $first_place_fpi,
        $appt_type, $post_appt, $office_held, $present_appt, $regularization, $gl, $step,
        $confirmation, $first_appt_pub, $accommodation, $qualifications, $union_name,
        $specialization, $pfa, $pin_code);
}

// --- Execute Query and Lock Record ---
if ($stmt->execute()) {
    // Lock the record
    $lock_query = $conn->prepare("UPDATE staff_biodata SET is_locked = 1 WHERE staff_id = ?");
    $lock_query->bind_param("s", $staff_id);
    $lock_query->execute();

    echo "<script>
        alert('Biodata saved and locked successfully. Redirecting to your dashboard...');
        window.location.href = 'academic_dashboard.php';
    </script>";
} else {
    echo "<h3 style='color:red;'>Error saving biodata: " . $stmt->error . "</h3>";
}

$stmt->close();
$conn->close();
?>
