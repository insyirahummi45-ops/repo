<?php
session_start();
include "db_conn.php"; //

// Security: Only Admin can toggle students
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // 1. Get current status
    $result = mysqli_query($conn, "SELECT is_activated FROM users WHERE id = '$id'");
    $row = mysqli_fetch_assoc($result);
    
    // 2. Flip the status (If 1 make it 0, if 0 make it 1)
    $new_status = ($row['is_activated'] == 1) ? 0 : 1;
    
    // 3. Update the database
    $update = mysqli_query($conn, "UPDATE users SET is_activated = '$new_status' WHERE id = '$id'");
    
    if ($update) {
        header("Location: manage_students.php?success=Status updated!");
    } else {
        header("Location: manage_students.php?error=Update failed.");
    }
}
?>