<?php
session_start();
include "db.php";

// ✅ Ensure only admin can access
// (You can add your admin session check here)

if (isset($_POST['staff_id'])) {
    $staff_id = $_POST['staff_id'];

    $stmt = $conn->prepare("UPDATE staff_biodata SET locked=1, unlock_until=NULL WHERE staff_id=?");
    $stmt->bind_param("s", $staff_id);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "🔒 Biodata for staff ID $staff_id has been locked immediately.";
    } else {
        $_SESSION['msg'] = "❌ Failed to lock biodata.";
    }
}

header("Location: admin_biodata.php");
exit();
?>
