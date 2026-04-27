<?php
session_start();
include "db_conn.php"; 

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$success = "";
$error = "";

// 2. Fetch User Info for display
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$u_id'");
$user = mysqli_fetch_assoc($user_query);

// 3. Handle Profile Picture Update
if (isset($_POST['update_photo'])) {
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $file_name = $_FILES['profile_pic']['name'];
        $file_tmp = $_FILES['profile_pic']['tmp_name'];
        
        // Use Matrix Number for the filename to keep it organized
        $ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_name = "profile_" . $user['username'] . "." . $ext;
        $target = "uploads/" . $new_name;

        if (move_uploaded_file($file_tmp, $target)) {
            $update_pic = "UPDATE users SET profile_pic = '$new_name' WHERE id = '$u_id'";
            if (mysqli_query($conn, $update_pic)) {
                $success = "Profile picture updated!";
                // Refresh local data for display
                $user['profile_pic'] = $new_name;
            }
        } else {
            $error = "Failed to upload image. Check folder permissions.";
        }
    }
}

// 4. Handle Password Update
if (isset($_POST['update_password'])) {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if (strlen($new_pass) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($new_pass !== $confirm_pass) {
        $error = "New passwords do not match!";
    } else {
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        $update_sql = "UPDATE users SET password = '$hashed_pass' WHERE id = '$u_id'";
        if (mysqli_query($conn, $update_sql)) {
            $success = "Password updated successfully!";
        } else {
            $error = "Database error. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - PPST Sports Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-card { border: none; border-radius: 15px; }
        .sidebar-offset { margin-left: 280px; width: calc(100% - 280px); }
        .current-pic { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #0d6efd; }
    </style>
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; ?>

    <div class="p-5 sidebar-offset">
        <h2 class="fw-bold mb-4">My Profile</h2>

        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-12 mb-2">
                <div class="card profile-card shadow-sm p-4">
                    <div class="d-flex align-items-center gap-4">
                        <img src="uploads/<?= $user['profile_pic'] ?? 'default.png'; ?>" class="current-pic">
                        <form method="POST" enctype="multipart/form-data" class="flex-grow-1">
                            <h5 class="fw-bold mb-2">Update Profile Picture</h5>
                            <input type="file" name="profile_pic" class="form-control mb-2" required>
                            <button type="submit" name="update_photo" class="btn btn-sm btn-primary px-4">Upload New Photo</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card profile-card shadow-sm p-4 h-100">
                    <h5 class="fw-bold mb-3 text-primary">Account Details</h5>
                    <div class="mb-3">
                        <label class="text-muted small fw-bold">FULL NAME</label>
                        <p class="mb-0 fw-bold fs-5"><?= strtoupper($user['full_name']); ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small fw-bold">MATRIX NUMBER</label>
                        <p class="mb-0 text-primary fw-bold"><?= $user['username']; ?></p>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small fw-bold">ROLE</label>
                        <p class="mb-0"><span class="badge bg-dark"><?= strtoupper($user['role']); ?></span></p>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card profile-card shadow-sm p-4 h-100">
                    <h5 class="fw-bold mb-3 text-danger">Update Password</h5>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">New Password</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Re-type new password" required>
                        </div>
                        <button type="submit" name="update_password" class="btn btn-primary w-100 fw-bold">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>