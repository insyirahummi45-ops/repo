<?php
session_start();
include "db_conn.php";

// 1. Security Check: Only Admins allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. NEW ACTION: Start Attendance Window (The Trigger)
if (isset($_GET['start_attendance'])) {
    $event_id = mysqli_real_escape_string($conn, $_GET['start_attendance']);
    
    // This updates the timestamp to right now, opening the 5-minute window for students
    $update_timer = "UPDATE events SET code_updated_at = NOW() WHERE id = '$event_id'";
    
    if (mysqli_query($conn, $update_timer)) {
        header("Location: manage_events.php?msg=Attendance window is now OPEN for 5 minutes!");
        exit();
    }
}

$result = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 50px; }
        .table-card { border: none; border-radius: 15px; overflow: hidden; }
        .btn-start { background-color: #198754; color: white; transition: 0.3s; }
        .btn-start:hover { background-color: #146c43; color: white; transform: scale(1.05); }
    </style>
</head>
<body class="d-flex bg-light">

    <?php include "sidebar.php"; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0">Event Management Dashboard</h2>
                <p class="text-muted">Control event registration and attendance triggers.</p>
            </div>
            <a href="add_event.php" class="btn btn-primary fw-bold">
    + Add New Event
</a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_GET['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card table-card shadow-sm">
            <table class="table align-middle mb-0 table-hover">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Event & Location</th>
                        <th>Points</th>
                        <th>Secret Code</th>
                        <th class="text-center">Attendance Control</th>
                        <th class="text-center">Settings</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-uppercase"><?= $row['event_name']; ?></div>
                            <div class="small text-danger">
                                <i class="bi bi-geo-alt-fill"></i> <?= $row['location'] ?? 'Location not set'; ?>
                            </div>
                        </td>
                        <td><span class="badge bg-info text-dark"><?= $row['points']; ?> pts</span></td>
                        <td class="text-primary fw-bold font-monospace"><?= $row['secret_code']; ?></td>
                        
                        <td class="text-center">
                            <a href="manage_events.php?start_attendance=<?= $row['id']; ?>" 
                               class="btn btn-sm btn-start fw-bold px-3"
                               onclick="return confirm('Open attendance for 5 minutes now?')">
                                <i class="bi bi-play-circle-fill me-1"></i> Start Attendance
                            </a>
                        </td>

                        <td class="text-center">
                            <a href="edit_event.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning fw-bold">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>