<?php
session_start();
include "db_conn.php"; 

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $event_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Check if already registered
    $check = mysqli_query($conn, "SELECT * FROM registrations WHERE user_id = '$user_id' AND event_id = '$event_id'");
    
    if (mysqli_num_rows($check) > 0) {
        header("Location: events.php?error=Already registered!");
    } else {
        // Removed 'date_joined' to match your current database structure
        $sql = "INSERT INTO registrations (user_id, event_id, status) 
                VALUES ('$user_id', '$event_id', 'Registered')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: events.php?success=Registration successful! See you at the event.");
        } else {
            header("Location: events.php?error=System error: " . mysqli_error($conn));
        }
    }
} else {
    header("Location: events.php");
}
?>