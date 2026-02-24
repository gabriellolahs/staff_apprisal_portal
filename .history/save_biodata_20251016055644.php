<?php
session_start();

// --- Database Connection ---
$servername = "localhost";
$username   = "root"; // Default for XAMPP
$password   = "";
$dbname     = "staff_appraisal";

$conn = new mysqli($servername, $username, $password, $dbname);

// --- Check Connection ---
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// --- Get Staff ID ---
$staff_id = $_POST['staff_id'] ?? ($_SESSION['staff_id'] ?? '');
if (empty($staff_id)) {
    die("Invalid staff ID. Please log in again.");
}

// --- Collect Form Data ---
$fields = [
    'category','school','department','designation','title','surname','firstname','lastname',
    'marital_status','sex','dob','pob','nationality','state','district','lga','town','ward',
    'religion','hobbies','perm_address','contact_address','res_address','phone','gsm','email',
    'blood_group','genotype','spouse_name','children','nok_name','nok_relation','nok_phone',
    'nok_address','first_place_before','first_date_before','first_place_fpi','appt_type',
    'post_appt','office_held','present_appt','regularization','gl','step','confirmation',
    'first_appt_pub','accommodation','qualifications','union_name','specialization','pfa','pin_code'
];

$data = [];
foreach ($fields as $field) {
    $data[$field] = $_POST[$field] ?? '';
}

$locked = 1;

// --- Check if staff already locked ---
$check = $conn->prepare("SELECT locked FROM staff_biodata WHERE staff_id = ?");
$check->bind_param("s", $staff_id);
$check->execute();
$result = $check->get_result();
$row = $result->fetch_assoc();
$check->close();

if ($row && $row['locked'] == 1) {
    echo "<script>
        alert('Your biodata is already locked. Please contact admin to unlock.');
        window.location.href = 'academic_dashboard.php';
    </script>";
    exit();
}

// --- UPDATE if exists, INSERT if new ---
if ($row) {
    // ✅ UPDATE QUERY
    $sql = "UPDATE staff_biodata SET 
        category=?, school=?, department=?, designation=?, title=?, surname=?, firstname=?, lastname=?,
        marital_status=?, sex=?, dob=?, pob=?, nationality=?, state=?, district=?, lga=?, town=?, ward=?, religion=?,
        hobbies=?, perm_address=?, contact_address=?, res_address=?, phone=?, gsm=?, email=?, blood_group=?, genotype=?, spouse_name=?,
        children=?, nok_name=?, nok_relation=?, nok_phone=?, nok_address=?, first_place_before=?, first_date_before=?, first_place_fpi=?, appt_type=?,
        post_appt=?, office_held=?, present_appt=?, regularization=?, gl=?, step=?, confirmation=?, first_appt_pub=?, accommodation=?, qualifications=?, 
        union_name=?, specialization=?, pfa=?, pin_code=?, locked=? 
        WHERE staff_id=?";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) die("SQL Error (UPDATE): " . $conn->error);

    // Bind all parameters in one array
    $params = array_merge(array_values($data), [$locked, $staff_id]);
    $types = str_repeat('s', count($params));

    $stmt->bind_param($types, ...$params);

} else {
    // ✅ INSERT QUERY
    $sql = "INSERT INTO staff_biodata (
        staff_id, " . implode(",", $fields) . ", locked
    ) VALUES (" . str_repeat("?,", count($fields) + 1) . "?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) die("SQL Error (INSERT): " . $conn->error);

    $params = array_merge([$staff_id], array_values($data), [$locked]);
    $types = str_repeat('s', count($params));

    $stmt->bind_param($types, ...$params);
}

// --- Execute Query ---
if ($stmt->execute()) {
    echo "<script>
        alert('Biodata saved and locked successfully. Redirecting to dashboard...');
        window.location.href = 'academic_dashboard.php';
    </script>";
} else {
    die('Error saving biodata: ' . $stmt->error);
}

if ($stmt->execute()) {
    // Lock the record
    $conn->query("UPDATE staff_biodata SET is_locked = 1 WHERE staff_id = '$staff_id'");
    echo "<script>alert('Success! Staff biodata saved and locked successfully.'); window.location='dashboard.php';</script>";
} else {
    echo "Error saving biodata: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
