<?php 
session_start();
include "db_conn.php"; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { 
    header("Location: index.php"); 
    exit(); 
}

if (isset($_POST['add_event'])) {
    $name = mysqli_real_escape_string($conn, $_POST['event_name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $date = mysqli_real_escape_string($conn, $_POST['event_date']);
    $pts  = mysqli_real_escape_string($conn, $_POST['points']);
    $code = mysqli_real_escape_string($conn, $_POST['secret_code']);

    // CRITICAL FIX: We set code_updated_at to NULL initially.
    // The timer will ONLY start when you click "Start Attendance" in manage_events.php.
    $sql = "INSERT INTO events (event_name, location, event_date, points, secret_code, code_updated_at) 
            VALUES ('$name', '$location', '$date', '$pts', '$code', NULL)";
            
    if(mysqli_query($conn, $sql)) {
        header("Location: manage_events.php?msg=Event Created! Remember to click 'Start Attendance' at the venue.");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Activity - PPST Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .main-content { margin-left: 280px; width: calc(100% - 280px); }
    </style>
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; ?>

    <div class="p-5 main-content">
        <h2 class="fw-bold mb-4">Create New Activity</h2>

        <div class="card shadow-sm border-0 p-4" style="max-width: 600px; border-radius: 15px;">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-bold">Event Name</label>
                    <input type="text" name="event_name" class="form-control" placeholder="e.g. Futsal Tournament" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Location</label>
                    <input type="text" name="location" class="form-control" placeholder="e.g. Kompleks Sukan UMS / Padang Kawad" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-primary">Secret Attendance Code</label>
                    <input type="text" name="secret_code" class="form-control border-primary fw-bold" placeholder="e.g. 7788" required>
                    <small class="text-muted"><i>Note: The 5-minute security window will <b>not</b> start until you manually trigger it at the event.</i></small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Merit Points</label>
                        <input type="number" name="points" class="form-control" value="10">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Event Date</label>
                        <input type="date" name="event_date" class="form-control" required>
                    </div>
                </div>
                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" name="add_event" class="btn btn-primary w-100 fw-bold">Publish Event</button>
                    <a href="manage_events.php" class="btn btn-outline-secondary w-50">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>