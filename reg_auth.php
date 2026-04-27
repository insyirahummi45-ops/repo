<?php
session_start();
include "db_conn.php";

if (isset($_POST['register'])) {
    $matrix_no = mysqli_real_escape_string($conn, $_POST['matrix_no']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // --- PASSWORD COMPLEXITY VALIDATION ---
    // Rule: Min 8 chars, 1 Uppercase, 1 Number, 1 Symbol (@$!%*?&)
    $password_pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

    if (!preg_match($password_pattern, $password)) {
        header("Location: register.php?error=Password must be at least 8 characters, with 1 uppercase, 1 number, and 1 symbol.");
        exit();
    }

    // 1. Check if the Matrix Number exists
    $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$matrix_no'");
    
    if (mysqli_num_rows($check_user) > 0) {
        $user_data = mysqli_fetch_assoc($check_user);

        // 2. Check if activated
        if ($user_data['is_activated'] == 1) {
            header("Location: register.php?error=Account already active. Please login.");
            exit();
        }

        // 3. SECURE HASHING (Professional Requirement)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 4. Update record
        $update_query = "UPDATE users SET 
                         password = '$hashed_password', 
                         is_activated = 1, 
                         status = 'Active' 
                         WHERE username = '$matrix_no'";

        if (mysqli_query($conn, $update_query)) {
            header("Location: login.php?success=Account activated! Welcome, " . $user_data['full_name']);
        } else {
            header("Location: register.php?error=System error during activation.");
        }
    } else {
        header("Location: register.php?error=Matrix number not found in PPST list.");
    }
}
?>