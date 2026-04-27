<?php
session_start();
include "db_conn.php"; 

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $plain_password = $_POST['password']; 

    // --- IMPROVISATION: PASSWORD COMPLEXITY CHECK ---
    // Rule: Min 8 chars, 1 Uppercase, 1 Number, 1 Symbol (@$!%*?&)
    $password_pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

    if (!preg_match($password_pattern, $plain_password)) {
        $error = "Password must be 8+ characters, with at least 1 uppercase, 1 number, and 1 symbol.";
    } else {
        // 1. Check if this student exists in your master list
        $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
        
        if (mysqli_num_rows($check_user) === 1) {
            $user = mysqli_fetch_assoc($check_user);

            // 2. Check if they already set a password (is_activated check)
            if ($user['is_activated'] == 1) {
                $error = "This account is already registered. Please login.";
            } else {
                // 3. SECURE HASHING: Bcrypt transformation
                $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

                // 4. Update the row with the HASHED password and activation status
                $update = mysqli_query($conn, "UPDATE users SET 
                                               password = '$hashed_password', 
                                               is_activated = 1, 
                                               status = 'Active' 
                                               WHERE username = '$username'");
                
                if ($update) {
                    header("Location: login.php?success=Registration successful! Welcome " . $user['full_name']);
                    exit();
                }
            }
        } else {
            $error = "Matrix Number not found in PPST master list. Please contact Admin.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - PPST Sports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center bg-light" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 400px; border-radius: 15px;">
        <h4 class="text-center fw-bold mb-4">Register Account</h4>
        
        <?php if(isset($error)) echo "<div class='alert alert-danger small'>$error</div>"; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="small fw-bold">Matrix Number</label>
                <input type="text" name="username" class="form-control" placeholder="e.g., FS25110339" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Create Password</label>
                <input type="password" name="password" class="form-control" required>
                <div class="form-text text-muted" style="font-size: 0.7rem;">
                    Must be at least 8 characters, with 1 uppercase, 1 number, and 1 symbol (@$!%*?).
                </div>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100 fw-bold mt-2">Activate My Account</button>
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none small">Already registered? Login here</a>
            </div>
        </form>
    </div>
</body>
</html>