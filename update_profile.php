<?php
session_start();
include "db_conn.php"; //

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Get the current user ID from the session
    $u_id = $_SESSION['user_id']; 
    
    // 2. Check if a file was actually uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $img_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        
        // Check file extension
        $img_ex = pathinfo($img_name, PATHINFO_EXTENSION);
        $img_ex_lc = strtolower($img_ex);
        $allowed_exs = array("jpg", "jpeg", "png");

        if (in_array($img_ex_lc, $allowed_exs)) {
            // Create a unique name using the Matrix Number to keep it organized
            $new_img_name = "PROFILE-" . $_SESSION['username'] . "-" . time() . "." . $img_ex_lc;
            $img_upload_path = 'uploads/' . $new_img_name;

            // 3. Move the file to your 'uploads' folder
            if (move_uploaded_file($tmp_name, $img_upload_path)) {
                
                // 4. Update the database record for THIS user only
                $sql = "UPDATE users SET profile_pic = '$new_img_name' WHERE id = '$u_id'";
                
                if (mysqli_query($conn, $sql)) {
                    // Success! Redirect back to profile to see the change
                    header("Location: profile.php?success=Profile updated!");
                    exit();
                } else {
                    header("Location: profile.php?error=Database failed to update.");
                    exit();
                }
            } else {
                header("Location: profile.php?error=Could not save file to uploads folder.");
                exit();
            }
        } else {
            header("Location: profile.php?error=Only JPG, JPEG, or PNG allowed.");
            exit();
        }
    } else {
        header("Location: profile.php?error=Please select an image first.");
        exit();
    }
}
?>