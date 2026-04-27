<?php
include "db_conn.php";

if (isset($_POST['matrix_no'])) {
    $matrix = mysqli_real_escape_string($conn, $_POST['matrix_no']);
    
    // Fetch name and status
    $query = "SELECT username, status FROM users WHERE username = '$matrix' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $status_color = ($row['status'] == 'Active') ? 'text-success' : 'text-danger';
        
        // Display both name and status badge
        echo "Student: " . $row['username'] . " | Status: <span class='$status_color font-weight-bold'>" . $row['status'] . "</span>";
    } else {
        echo "<span class='text-muted'>Matrix not registered in PPST database.</span>";
    }
}
?>