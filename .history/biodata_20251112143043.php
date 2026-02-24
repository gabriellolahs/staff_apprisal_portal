<?php
session_start();
include "db.php";

// Ensure staff is logged in
if (!isset($_SESSION['staff'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['staff']; // Use stored session staff_id

// Fetch staff data
$stmt = $conn->prepare("SELECT * FROM staff WHERE staff_id = ?");
$stmt->bind_param("s", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();

if (!$staff) {
    echo "<p style='color:red;'>No staff record found for ID: " . htmlspecialchars($staff_id) . "</p>";
    exit();
}

// Default settings
$is_locked = 0;
$readonly = '';
$disabled = '';

// Handle passport
$passport = "uploads/default.png";
if (!empty($staff['passport'])) {
    if (file_exists($staff['passport'])) {
        $passport = $staff['passport'];
    } elseif (file_exists("uploads/" . $staff['passport'])) {
        $passport = "uploads/" . $staff['passport'];
    }
}

// Fetch biodata + school/department names
$sql = "
    SELECT sb.*, s.school_name, d.department_name
    FROM staff_biodata sb
    LEFT JOIN schools s ON sb.school = s.id
    LEFT JOIN departments d ON sb.department = d.id
    WHERE sb.staff_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $staff_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $biodata = $result->fetch_assoc();
    $is_locked = (int)($biodata['is_locked'] ?? 0);
} else {
    $biodata = [];
}

// Fetch schools and departments
$schools = $conn->query("SELECT * FROM schools ORDER BY school_name ASC")->fetch_all(MYSQLI_ASSOC);
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name ASC")->fetch_all(MYSQLI_ASSOC);

// Determine selected IDs
$selectedSchoolId = $biodata['school'] ?? $staff['school_id'] ?? null;
$selectedDeptId = $biodata['department'] ?? $staff['department_id'] ?? null;

// Lock check
if ($is_locked === 1) {
    $readonly = 'readonly';
    $disabled = 'disabled';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Biodata Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url('20250919_095448.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
        }
        .form-container {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px;
        }
        .header-box img {
            width: 120px;
            height: 120px;
            border-radius: 6px;
            object-fit: cover;
        }
        .section-title {
            background: #e9ecef;
            padding: 10px;
            border-radius: 6px;
            margin-top: 25px;
        }
        .sidebar {
            width: 240px;
            height: 100vh;
            background: #2c3e50;
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
        }
        .sidebar h2 { text-align: center; color: #f1c40f; margin-bottom: 30px; }
        .sidebar a {
            display: block;
            color: #ecf0f1;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px 0;
        }
        .sidebar a:hover { background: #34495e; }
        .main { margin-left: 240px; padding: 30px; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="text-center mb-3">
        <img src="20250406_220923_transcpr-removebg-preview.png" alt="System Logo" width="150">
    </div>
    <h2>Teaching Menu</h2>
    <a href="academic_dashboard.php">🏠 Dashboard</a>
    <a href="biodata.php">👤 Profile</a>
    <a href="staff_appraisal.php">📝 Appraisal</a>
    <a href="academic_reports.php">📊 Reports</a>
    <a href="set_password.php">🔑 Set Password</a>
    <a href="logout.php" style="color:#e74c3c;">🚪 Logout</a>
</div>

<div class="main">
    <div class="header-box">
        <div class="text-center">
            <h3>THE FEDERAL POLYTECHNIC, ILE-OLUJI</h3>
            <h5>(Office of the Registrar)</h5>
            <h4>STAFF BIODATA FORM</h4>
        </div>
        <img src="<?php echo htmlspecialchars($passport); ?>" alt="Passport">
    </div>

    <form method="post" action="save_biodata.php" class="form-container">
        <h6><i>Please fill in your information correctly</i></h6>
        <?php if ($is_locked): ?>
            <div class="alert alert-info text-center mt-4">
                Your biodata has been locked. Contact admin to make changes.
            </div>
        <?php endif; ?>

        <!-- Staff Information -->
        <div class="section-title">Staff Information</div>
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Staff ID</label>
                <input type="text" class="form-control" name="staff_id"
                    value="<?php echo htmlspecialchars($staff['staff_id']); ?>" readonly>
            </div>
            <div class="col-md-3">
                <label>Category</label>
                <input type="text" class="form-control" name="category"
                    value="<?php echo htmlspecialchars($staff['category']); ?>" readonly>
            </div>
            <div class="col-md-3">
                <label>School</label>
                <select class="form-control" name="school" <?php echo $disabled; ?>>
                    <option value="">-- Select School --</option>
                    <?php foreach ($schools as $school): ?>
                        <option value="<?php echo $school['id']; ?>"
                            <?php echo ($selectedSchoolId == $school['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($school['school_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Department</label>
                <select class="form-control" name="department" <?php echo $disabled; ?>>
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>"
                            <?php echo ($selectedDeptId == $dept['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dept['department_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Personal Info Section -->
        <!-- (Continue your existing fields here, the same pattern applies) -->

        <div class="text-center mt-4">
            <?php if (!$is_locked): ?>
                <button type="submit" class="btn btn-primary">💾 Save Biodata</button>
            <?php endif; ?>
        </div>
    </form>
</div>
</body>
</html>
