<?php
$sname = "localhost";
$uname = "root";
$password = "";
$db_name = "sports_system";

$conn = mysqli_connect($sname, $uname, $password, $db_name);

if (!$conn) {
    echo "Connection failed!";
}

// Set time zone to Sabah/KL so the timer works
date_default_timezone_set('Asia/Kuala_Lumpur');
?>