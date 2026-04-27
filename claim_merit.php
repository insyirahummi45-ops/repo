<?php
session_start();
include "db_conn.php"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Error: No event selected.");
}

$event_id = mysqli_real_escape_string($conn, $_GET['id']);
$u_id = $_SESSION['user_id'];

// Pull the secret_code and the update timestamp
$query = mysqli_query($conn, "SELECT event_name, secret_code, code_updated_at FROM events WHERE id = '$event_id'");
$event = mysqli_fetch_assoc($query);

if (!$event) {
    die("Error: Event not found.");
}

$db_code = $event['secret_code'];
$db_time = $event['code_updated_at'];

// Logic Variables
$is_expired = false;
$not_started = ($db_time === NULL); // Check if Admin has clicked 'Start'

if (!$not_started) {
    $current_time = time(); 
    $code_time = strtotime($db_time);
    $time_diff = ($current_time - $code_time) / 60; 

    if ($time_diff > 5) {
        $is_expired = true;
    }
}

if (isset($_POST['submit_claim'])) {
    $input_code = $_POST['secret_code'];

    if ($not_started) {
        $error = "Attendance has not started yet. Please wait for the lecturer.";
    } elseif ($is_expired) {
        $error = "Verification window closed! You must claim within 5 minutes of the start.";
    } elseif ($input_code !== $db_code) {
        $error = "Incorrect Verification Code.";
    } else {
        // SUCCESS: Update existing 'Registered' status to 'Approved'
        $update_sql = "UPDATE registrations 
                       SET status = 'Approved' 
                       WHERE user_id = '$u_id' AND event_id = '$event_id'";
        
        if (mysqli_query($conn, $update_sql)) {
            header("Location: events.php?success=Merit Verified! Your points have been added.");
            exit();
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
    <title>Claim Merit - PPST Sports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">

<div class="container">
    <div class="card shadow-lg mx-auto p-4 border-0" style="max-width: 450px; border-radius: 20px;">
        <div class="text-center mb-4">
            <i class="bi bi-shield-lock-fill text-primary" style="font-size: 3rem;"></i>
            <h3 class="fw-bold mt-2">Verify Attendance</h3>
            <p class="text-muted small"><?= htmlspecialchars($event['event_name']); ?></p>
        </div>

        <div class="text-center mb-4">
            <?php if ($not_started): ?>
                <span class="badge bg-secondary p-2 px-3"><i class="bi bi-pause-circle"></i> Waiting for Admin</span>
            <?php elseif ($is_expired): ?>
                <span class="badge bg-danger p-2 px-3"><i class="bi bi-exclamation-octagon"></i> Code Expired</span>
            <?php else: ?>
                <?php 
                    $rem = 5 - ((time() - strtotime($db_time)) / 60);
                    $sec = round(($rem - floor($rem)) * 60);
                ?>
                <div class="alert alert-warning py-2 mb-0 border-0">
                    <small class="fw-bold d-block">TIME REMAINING</small>
                    <span class="fs-4 fw-bold text-dark">
                        <?= floor($rem) ?>m <?= sprintf("%02d", $sec) ?>s
                    </span>
                </div>
            <?php endif; ?>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger small text-center"><?= $error ?></div>
        <?php endif; ?>

        <?php if (!$is_expired && !$not_started): ?>
            <form method="POST">
                <div class="mb-3 text-center">
                    <label class="form-label fw-bold small text-uppercase">Enter Secret Code</label>
                    <input type="text" name="secret_code" 
                           class="form-control form-control-lg text-center fw-bold border-primary" 
                           placeholder="0000" maxlength="10" required autofocus>
                </div>
                <button type="submit" name="submit_claim" class="btn btn-primary w-100 btn-lg fw-bold shadow-sm">
                    Confirm Merit Claim
                </button>
            </form>
        <?php elseif ($not_started): ?>
            <div class="alert alert-light text-center border">
                The session has not been opened. Please stay on this page; the lecturer will provide the code shortly.
            </div>
        <?php else: ?>
            <a href="events.php" class="btn btn-outline-secondary w-100">Back to Events</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>