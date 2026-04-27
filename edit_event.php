<?php
session_start();
include "db_conn.php";

if (!isset($_GET['id'])) { header("Location: manage_events.php"); exit(); }

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM events WHERE id = '$id'");
$event = mysqli_fetch_assoc($query);

if (isset($_POST['update_event'])) {
    $e_name = $_POST['event_name'];
    $e_points = $_POST['points'];
    $e_code = $_POST['secret_code'];

    // This SQL triggers the 'code_updated_at' to reset to NOW
    $sql = "UPDATE events SET event_name='$e_name', points='$e_points', secret_code='$e_code' WHERE id='$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_events.php?msg=Timer Refreshed!");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="card shadow mx-auto p-4" style="max-width: 500px; border-radius: 15px;">
        <h4 class="fw-bold mb-3">Edit Event & Refresh Timer</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Event Name</label>
                <input type="text" name="event_name" class="form-control" value="<?= $event['event_name']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Points</label>
                <input type="number" name="points" class="form-control" value="<?= $event['points']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-primary fw-bold">Secret Verification Code</label>
                <input type="text" name="secret_code" class="form-control fw-bold" value="<?= $event['secret_code']; ?>" required>
            </div>
            <button type="submit" name="update_event" class="btn btn-primary w-100 fw-bold">Update & Start 5-Min Window</button>
            <a href="manage_events.php" class="btn btn-link w-100 mt-2 text-muted">Cancel</a>
        </form>
    </div>
</body>
</html>