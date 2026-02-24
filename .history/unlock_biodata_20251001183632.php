<?php
session_start();
include "db.php";

// Ensure only admin can do this (add your admin session check here)

if (isset($_POST['staff_id'], $_POST['unlock_until'])) {
    $staff_id = $_POST['staff_id'];
    $unlock_until = $_POST['unlock_until'];

    $stmt = $conn->prepare("UPDATE staff_biodata SET locked=0, unlock_until=? WHERE staff_id=?");
    $stmt->bind_param("ss", $unlock_until, $staff_id);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "✅ Biodata unlocked until $unlock_until.";
    } else {
        $_SESSION['msg'] = "❌ Failed to unlock biodata.";
    }
}

header("Location: admin_biodata.php");
exit();
?>
