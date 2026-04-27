<?php
session_start();
include "db_conn.php";

if (isset($_POST['username']) && isset($_POST['password'])) {

    // Clean input to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 

    // 1. Fetch the user based on username AND ensure they are activated
    // This prevents students from logging in before they have set a password
    $sql = "SELECT * FROM users WHERE username='$username' AND is_activated=1 LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // 2. VERIFY HASHED PASSWORD
        if (password_verify($password, $user['password'])) {
            
            // 3. ADMIN EXTRA SECURITY: Check the secret key for admin role
            if ($user['role'] === 'admin') {
                $secret_key = $_POST['secret_key'] ?? '';
                // Professional project key for PPST
                if ($secret_key !== "PPST2026") { 
                    header("Location: login.php?error=Invalid Admin Security Key");
                    exit();
                }
            }

            // 4. SET SESSIONS AND REDIRECT
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit();

        } else {
            // Wrong Password
            header("Location: login.php?error=Incorrect username or password");
            exit();
        }
    } else {
        // User not found OR account not activated yet
        header("Location: login.php?error=Incorrect username or password");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>