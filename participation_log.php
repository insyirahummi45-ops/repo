<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$u_role = $_SESSION['role'];

// 1. LOGIC FOR STUDENTS: Show only their own records
if ($u_role === 'student') {
    $query = "SELECT events.event_name, events.points, registrations.status, registrations.created_at 
              FROM registrations 
              JOIN events ON registrations.event_id = events.id 
              WHERE registrations.user_id = '$u_id' 
              ORDER BY registrations.created_at DESC";
    
    $points_res = mysqli_query($conn, "SELECT SUM(events.points) as total FROM registrations 
                                      JOIN events ON registrations.event_id = events.id 
                                      WHERE registrations.user_id = '$u_id' AND registrations.status = 'Approved'");
    $total_merit = mysqli_fetch_assoc($points_res)['total'] ?? 0;
} 
// 2. LOGIC FOR ADMIN: Show everyone's records so the admin can monitor progress
else {
    $query = "SELECT events.event_name, events.points, registrations.status, users.full_name as student_name 
              FROM registrations 
              JOIN events ON registrations.event_id = events.id 
              JOIN users ON registrations.user_id = users.id 
              ORDER BY registrations.created_at DESC LIMIT 20";
    $total_merit = "Admin View"; 
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Participation History - PPST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar-offset { margin-left: 280px; width: calc(100% - 280px); }
        .history-card { border: none; border-radius: 15px; }
    </style>
</head>
<body class="d-flex bg-light">
    
    <?php include "sidebar.php"; ?>

    <div class="p-5 sidebar-offset">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1"><?= ($u_role === 'admin') ? 'Global Participation Log' : 'My Participation History'; ?></h2>
                <p class="text-muted small">Tracking journey in PPST Sports</p>
            </div>
            <div class="text-end">
                <?php if($u_role === 'student'): ?>
                    <a href="generate_pdf.php" class="btn btn-outline-danger btn-sm mb-2">Download PDF Report</a>
                    <div class="badge bg-primary d-block p-2 fs-6">Total: <?= $total_merit; ?> pts</div>
                <?php else: ?>
                    <div class="badge bg-dark d-block p-2 fs-6">System Overview Mode</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card history-card shadow-sm overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <?php if($u_role === 'admin'): ?><th>Student Name</th><?php endif; ?>
                        <th class="ps-4">Activity Name</th>
                        <th>Points</th>
                        <th>Status</th>
                        <th class="text-center">Date Joined</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <?php if($u_role === 'admin'): ?>
                                <td class="fw-bold"><?= strtoupper($row['student_name']); ?></td>
                            <?php endif; ?>
                            <td class="ps-4"><?= $row['event_name']; ?></td>
                            <td><?= $row['points']; ?> pts</td>
                            <td>
                                <span class="badge rounded-pill <?= ($row['status'] == 'Approved') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                    <?= $row['status']; ?>
                                </span>
                            </td>
                            <td class="text-center text-muted small">
                                <?= isset($row['created_at']) ? date('d M Y', strtotime($row['created_at'])) : 'N/A'; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No participation records found in the system.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>