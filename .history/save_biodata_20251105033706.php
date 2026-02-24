<?php
session_start();
include "db.php"; // expects $conn (mysqli)

// --- Ensure DB connection (adjust if your include already does this) ---
if (!($conn instanceof mysqli)) {
    // If your db.php sets $conn differently, adapt this check
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "staff_appraisal";
    $conn = new mysqli($servername, $username, $password, $dbname);
}
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// --- Get Staff ID ---
$staff_id = $_POST['staff_id'] ?? ($_SESSION['staff'] ?? '');
if (empty($staff_id)) {
    die("Invalid staff ID. Please log in again.");
}

// --- Helper to grab & escape POST values ---
function epost($name) {
    global $conn;
    return isset($_POST[$name]) ? $conn->real_escape_string(trim($_POST[$name])) : '';
}

// --- Collect and escape all fields (add/remove fields to match your table) ---
$category        = epost('category');
$school          = epost('school');
$department      = epost('department');
$designation     = epost('designation');
$title           = epost('title');
$surname         = epost('surname');
$firstname       = epost('firstname');
$lastname        = epost('lastname');
$marital_status  = epost('marital_status');
$sex             = epost('sex');
$dob             = epost('dob');
$pob             = epost('pob');
$nationality     = epost('nationality');
$state           = epost('state');
$district        = epost('district');
$lga             = epost('lga');
$town            = epost('town');
$ward            = epost('ward');
$religion        = epost('religion');
$hobbies         = epost('hobbies');
$perm_address    = epost('perm_address');
$contact_address = epost('contact_address');
$res_address     = epost('res_address');
$phone           = epost('phone');
$gsm             = epost('gsm');
$email           = epost('email');
$blood_group     = epost('blood_group');
$genotype        = epost('genotype');
$spouse_name     = epost('spouse_name');
$children        = epost('children');
$nok_name        = epost('nok_name');
$nok_relation    = epost('nok_relation');
$nok_phone       = epost('nok_phone');
$nok_address     = epost('nok_address');
$first_place_before = epost('first_place_before');
$first_date_before  = epost('first_date_before');
$first_place_fpi    = epost('first_place_fpi');
$appt_type       = epost('appt_type');
$post_appt       = epost('post_appt');
$office_held     = epost('office_held');
$present_appt    = epost('present_appt');
$regularization  = epost('regularization');
$gl              = epost('gl');
$step            = epost('step');
$confirmation    = epost('confirmation');
$first_appt_pub  = epost('first_appt_pub');
$accommodation   = epost('accommodation');
$qualifications  = epost('qualifications');
$union_name      = epost('union_name');
$specialization  = epost('specialization');
$pfa             = epost('pfa');
$pin_code        = epost('pin_code');

// Force lock on submit
$is_locked = 1;

// --- Build SQL: insert or update using ON DUPLICATE KEY UPDATE ---
// NOTE: ensure 'staff_id' is PRIMARY KEY or UNIQUE in staff_biodata table.
$sql = "
INSERT INTO staff_biodata (
    staff_id, category, school, department, designation, title, surname, firstname, lastname,
    marital_status, sex, dob, pob, nationality, state, district, lga, town, ward, religion,
    hobbies, perm_address, contact_address, res_address, phone, gsm, email, blood_group,
    genotype, spouse_name, children, nok_name, nok_relation, nok_phone, nok_address,
    first_place_before, first_date_before, first_place_fpi, appt_type, post_appt, office_held,
    present_appt, regularization, gl, step, confirmation, first_appt_pub, accommodation,
    qualifications, union_name, specialization, pfa, pin_code, is_locked
) VALUES (
    '$staff_id', '$category', '$school', '$department', '$designation', '$title', '$surname', '$firstname', '$lastname',
    '$marital_status', '$sex', '$dob', '$pob', '$nationality', '$state', '$district', '$lga', '$town', '$ward', '$religion',
    '$hobbies', '$perm_address', '$contact_address', '$res_address', '$phone', '$gsm', '$email', '$blood_group',
    '$genotype', '$spouse_name', '$children', '$nok_name', '$nok_relation', '$nok_phone', '$nok_address',
    '$first_place_before', '$first_date_before', '$first_place_fpi', '$appt_type', '$post_appt', '$office_held',
    '$present_appt', '$regularization', '$gl', '$step', '$confirmation', '$first_appt_pub', '$accommodation',
    '$qualifications', '$union_name', '$specialization', '$pfa', '$pin_code', $is_locked
)
ON DUPLICATE KEY UPDATE
    category=VALUES(category), school=VALUES(school), department=VALUES(department), designation=VALUES(designation),
    title=VALUES(title), surname=VALUES(surname), firstname=VALUES(firstname), lastname=VALUES(lastname),
    marital_status=VALUES(marital_status), sex=VALUES(sex), dob=VALUES(dob), pob=VALUES(pob),
    nationality=VALUES(nationality), state=VALUES(state), district=VALUES(district), lga=VALUES(lga),
    town=VALUES(town), ward=VALUES(ward), religion=VALUES(religion), hobbies=VALUES(hobbies),
    perm_address=VALUES(perm_address), contact_address=VALUES(contact_address), res_address=VALUES(res_address),
    phone=VALUES(phone), gsm=VALUES(gsm), email=VALUES(email), blood_group=VALUES(blood_group),
    genotype=VALUES(genotype), spouse_name=VALUES(spouse_name), children=VALUES(children),
    nok_name=VALUES(nok_name), nok_relation=VALUES(nok_relation), nok_phone=VALUES(nok_phone), nok_address=VALUES(nok_address),
    first_place_before=VALUES(first_place_before), first_date_before=VALUES(first_date_before), first_place_fpi=VALUES(first_place_fpi),
    appt_type=VALUES(appt_type), post_appt=VALUES(post_appt), office_held=VALUES(office_held),
    present_appt=VALUES(present_appt), regularization=VALUES(regularization), gl=VALUES(gl), step=VALUES(step),
    confirmation=VALUES(confirmation), first_appt_pub=VALUES(first_appt_pub), accommodation=VALUES(accommodation),
    qualifications=VALUES(qualifications), union_name=VALUES(union_name), specialization=VALUES(specialization),
    pfa=VALUES(pfa), pin_code=VALUES(pin_code), is_locked=1
";

// --- Execute and check for errors ---
if ($conn->query($sql) === TRUE) {
    echo "<script>
        alert('Biodata saved and locked successfully. Redirecting to your dashboard...');
        window.location.href = 'academic_dashboard.php';
    </script>";
    exit();
} else {
    // Detailed error to help debugging
    $err = $conn->error;
    echo "<h3 style='color:red'>Error saving biodata</h3>";
    echo "<p><strong>MySQL error:</strong> " . htmlspecialchars($err) . "</p>";
    echo "<pre><strong>SQL (preview):</strong>\n" . htmlspecialchars(substr($sql,0,2000)) . "\n... </pre>";
    // do not display full SQL in production; here it's for debugging only
    exit();
}
