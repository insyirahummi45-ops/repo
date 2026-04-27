<?php
session_start();
include "db_conn.php"; //

// Security: Only Admin can delete sports
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // This will also remove any student registrations for this event 
    // because of the "ON DELETE CASCADE" in your database
    $query = "DELETE FROM events WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: events.php?success=Event deleted successfully.");
    } else {
        header("Location: events.php?error=Delete failed.");
    }
} else {
    header("Location: events.php");
}
?>