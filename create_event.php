<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $code = mysqli_real_escape_string($conn, $_POST['code']);
    $pts  = (int)$_POST['points'];

    $sql = "INSERT INTO events (event_name, event_code, points) VALUES ('$name', '$code', '$pts')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Event Created Successfully!'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Activity - PPST Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card p-4 shadow-sm border-0">
            <h4 class="fw-bold">Create New Sports Activity</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">Activity Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Badminton Singles" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Secret Claim Code</label>
                    <input type="text" name="code" class="form-control" placeholder="e.g. SMASH77" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Merit Points</label>
                    <input type="number" name="points" class="form-control" value="10" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-bold">Save Event</button>
            </form>
        </div>
    </div>
</body>
</html>