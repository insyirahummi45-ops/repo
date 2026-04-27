<?php
session_start();
include "db_conn.php"; //

// Security: Only Admin can delete
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Delete the student record
    $query = "DELETE FROM users WHERE id = '$id' AND role = 'student'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: manage_students.php?success=Student record deleted successfully.");
    } else {
        header("Location: manage_students.php?error=Delete failed.");
    }
} else {
    header("Location: manage_students.php");
}
?>